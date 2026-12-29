<script setup lang="ts">
import type { ApexOptions } from 'apexcharts';
import { computed, onMounted, ref } from 'vue';
import VueApexCharts from 'vue3-apexcharts';
import ComponentCard from '@/components/common/ComponentCard.vue';
import { useAppearance } from '@/composables/useAppearance';
import { FIRE_EQUIPMENT_STATUS } from '@/data/dashboardDummy';

const { resolvedAppearance } = useAppearance();
const isDark = computed(() => resolvedAppearance.value === 'dark');
const isMounted = ref(false);

onMounted(() => {
    isMounted.value = true;
});

const series = FIRE_EQUIPMENT_STATUS.series;

const chartOptions = computed<ApexOptions>(() => ({
    chart: {
        type: 'donut',
        background: 'transparent',
        fontFamily: 'Outfit, sans-serif',
    },
    labels: FIRE_EQUIPMENT_STATUS.labels,
    colors: ['#12b76a', '#f79009', '#f04438'],
    stroke: {
        show: true,
        width: 2,
        colors: [isDark.value ? '#1a2231' : '#ffffff'],
    },
    dataLabels: { enabled: false },
    plotOptions: {
        pie: {
            donut: {
                size: '68%',
                labels: {
                    show: true,
                    total: {
                        show: true,
                        label: 'Total unit',
                        color: isDark.value ? '#98a2b3' : '#475467',
                        formatter: () =>
                            String(
                                FIRE_EQUIPMENT_STATUS.series.reduce(
                                    (sum, val) => sum + val,
                                    0,
                                ),
                            ),
                    },
                    value: {
                        color: isDark.value ? '#f2f4f7' : '#101828',
                        fontSize: '24px',
                        fontWeight: 600,
                    },
                },
            },
        },
    },
    legend: {
        position: 'bottom',
        fontSize: '12px',
        labels: { colors: isDark.value ? '#d0d5dd' : '#344054' },
        markers: { shape: 'circle' },
    },
    tooltip: {
        theme: isDark.value ? 'dark' : 'light',
        y: {
            formatter: (val: number) => `${val} unit`,
        },
    },
    theme: {
        mode: isDark.value ? 'dark' : 'light',
    },
}));
</script>

<template>
    <ComponentCard
        title="Kondisi Peralatan Fire"
        description="Ringkasan kesiapan APAR, Hydrant, dan Alarm System (data simulasi)."
    >
        <div class="flex min-h-72 w-full items-center justify-center">
            <VueApexCharts
                v-if="isMounted"
                type="donut"
                height="288"
                width="100%"
                :options="chartOptions"
                :series="series"
            />
        </div>
    </ComponentCard>
</template>
