<script setup lang="ts">
import type { ApexOptions } from 'apexcharts';
import { computed, onMounted, ref } from 'vue';
import VueApexCharts from 'vue3-apexcharts';
import ComponentCard from '@/components/common/ComponentCard.vue';
import { useAppearance } from '@/composables/useAppearance';
import { FINDINGS_MONTHLY_TREND } from '@/data/dashboardDummy';

const { resolvedAppearance } = useAppearance();
const isDark = computed(() => resolvedAppearance.value === 'dark');
const isMounted = ref(false);

onMounted(() => {
    isMounted.value = true;
});

const series = FINDINGS_MONTHLY_TREND.series;

const chartOptions = computed<ApexOptions>(() => ({
    chart: {
        type: 'bar',
        toolbar: { show: false },
        background: 'transparent',
        fontFamily: 'Outfit, sans-serif',
    },
    colors: ['#12b76a', '#465fff', '#f79009', '#f04438'],
    plotOptions: {
        bar: {
            horizontal: false,
            columnWidth: '62%',
            borderRadius: 4,
            borderRadiusApplication: 'end',
        },
    },
    dataLabels: { enabled: false },
    stroke: { show: true, width: 2, colors: ['transparent'] },
    xaxis: {
        categories: FINDINGS_MONTHLY_TREND.categories,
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
            formatter: (val: number) => `${val} temuan`,
        },
    },
    theme: {
        mode: isDark.value ? 'dark' : 'light',
    },
}));
</script>

<template>
    <ComponentCard
        title="Tren Status Temuan SHE/KY"
        description="Jumlah temuan patrol berdasarkan status penyelesaian 6 bulan terakhir (data simulasi)."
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
