<script setup lang="ts">
import type { ApexOptions } from 'apexcharts';
import { computed, onMounted, ref } from 'vue';
import VueApexCharts from 'vue3-apexcharts';
import ComponentCard from '@/components/common/ComponentCard.vue';
import { useAppearance } from '@/composables/useAppearance';
import { KYT_PARTICIPATION_TREND } from '@/data/dashboardDummy';

const { resolvedAppearance } = useAppearance();
const isDark = computed(() => resolvedAppearance.value === 'dark');
const isMounted = ref(false);

onMounted(() => {
    isMounted.value = true;
});

const series = KYT_PARTICIPATION_TREND.series;

const chartOptions = computed<ApexOptions>(() => ({
    chart: {
        type: 'area',
        toolbar: { show: false },
        background: 'transparent',
        fontFamily: 'Outfit, sans-serif',
    },
    colors: ['#465fff'],
    dataLabels: { enabled: false },
    stroke: {
        curve: 'smooth',
        width: 2.5,
    },
    fill: {
        type: 'gradient',
        gradient: {
            shadeIntensity: 1,
            opacityFrom: isDark.value ? 0.3 : 0.2,
            opacityTo: 0,
            stops: [0, 100],
        },
    },
    markers: {
        size: 4,
        strokeWidth: 2,
        strokeColors: isDark.value ? '#1a2231' : '#ffffff',
        hover: { size: 6 },
    },
    xaxis: {
        categories: KYT_PARTICIPATION_TREND.categories,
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
        min: 0,
        max: 100,
        tickAmount: 5,
        labels: {
            formatter: (val: number) => `${val}%`,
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
    tooltip: {
        theme: isDark.value ? 'dark' : 'light',
        y: {
            formatter: (val: number) => `${val}% karyawan`,
        },
    },
    theme: {
        mode: isDark.value ? 'dark' : 'light',
    },
}));
</script>

<template>
    <ComponentCard
        title="Partisipasi Pelatihan KYT"
        description="Persentase karyawan yang mengirim formulir KYT per bulan (data simulasi)."
    >
        <div class="min-h-72 w-full overflow-x-auto">
            <VueApexCharts
                v-if="isMounted"
                type="area"
                height="288"
                :options="chartOptions"
                :series="series"
            />
        </div>
    </ComponentCard>
</template>
