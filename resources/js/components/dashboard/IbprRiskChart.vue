<script setup lang="ts">
import type { ApexOptions } from 'apexcharts';
import { computed, onMounted, ref } from 'vue';
import VueApexCharts from 'vue3-apexcharts';
import ComponentCard from '@/components/common/ComponentCard.vue';
import { useAppearance } from '@/composables/useAppearance';
import { IBPR_RISK_BY_LEVEL } from '@/data/dashboardDummy';

const { resolvedAppearance } = useAppearance();
const isDark = computed(() => resolvedAppearance.value === 'dark');
const isMounted = ref(false);

onMounted(() => {
    isMounted.value = true;
});

const series = IBPR_RISK_BY_LEVEL.series;

const chartOptions = computed<ApexOptions>(() => ({
    chart: {
        type: 'bar',
        stacked: true,
        toolbar: { show: false },
        background: 'transparent',
        fontFamily: 'Outfit, sans-serif',
    },
    colors: ['#465fff', '#0ba5ec', '#12b76a', '#f79009', '#7a5af8'],
    plotOptions: {
        bar: {
            horizontal: false,
            columnWidth: '48%',
            borderRadius: 4,
            borderRadiusApplication: 'end',
        },
    },
    dataLabels: { enabled: false },
    stroke: {
        show: true,
        width: 1,
        colors: [isDark.value ? '#1a2231' : '#ffffff'],
    },
    xaxis: {
        categories: IBPR_RISK_BY_LEVEL.categories,
        axisBorder: { show: false },
        axisTicks: { show: false },
        labels: {
            style: {
                colors: isDark.value ? '#98a2b3' : '#475467',
                fontSize: '12px',
            },
        },
    },
    yaxis: {
        labels: {
            style: {
                colors: isDark.value ? '#98a2b3' : '#475467',
                fontSize: '12px',
            },
        },
    },
    grid: {
        borderColor: isDark.value ? '#1d2939' : '#f2f4f7',
        strokeDashArray: 4,
    },
    legend: {
        position: 'top',
        horizontalAlign: 'left',
        fontSize: '12px',
        labels: { colors: isDark.value ? '#d0d5dd' : '#344054' },
        markers: { shape: 'circle' },
    },
    tooltip: {
        shared: true,
        intersect: false,
        theme: isDark.value ? 'dark' : 'light',
        y: {
            formatter: (val: number) => `${val} bahaya`,
        },
    },
    theme: {
        mode: isDark.value ? 'dark' : 'light',
    },
}));
</script>

<template>
    <ComponentCard
        title="Sebaran Bahaya IBPR per Level Risiko"
        description="Klasifikasi faktor 4M+1E pada Level I sampai IV (data simulasi)."
    >
        <div class="min-h-72 w-full overflow-x-auto">
            <VueApexCharts
                v-if="isMounted"
                type="bar"
                height="288"
                :options="chartOptions"
                :series="series"
            />
        </div>
    </ComponentCard>
</template>
