export type DashboardStat = {
    id: string;
    label: string;
    value: string;
    caption: string;
    tone: 'brand' | 'warning' | 'success' | 'neutral';
    module?: 'ibpr' | 'finding' | 'kyt' | 'fire';
};

export const DASHBOARD_DUMMY_STATS: DashboardStat[] = [
    {
        id: 'ibpr-total',
        label: 'Dokumen IBPR',
        value: '16',
        caption: '12 disetujui, 4 ditinjau (simulasi)',
        tone: 'brand',
        module: 'ibpr',
    },
    {
        id: 'findings-open',
        label: 'Temuan Belum Selesai',
        value: '19',
        caption: '7 tertunda, 9 proses, 3 terlambat (simulasi)',
        tone: 'warning',
        module: 'finding',
    },
    {
        id: 'kyt-participation',
        label: 'Partisipasi KYT',
        value: '84%',
        caption: 'Periode bulan berjalan (simulasi)',
        tone: 'success',
        module: 'kyt',
    },
    {
        id: 'fire-ready',
        label: 'Peralatan Fire Siap Pakai',
        value: '92%',
        caption: '115 dari 125 unit aktif (simulasi)',
        tone: 'neutral',
        module: 'fire',
    },
];

// IBPR hazard factor counts by risk level (4M+1E only, never mix with STOP 6)
export const IBPR_RISK_BY_LEVEL = {
    categories: ['Level I', 'Level II', 'Level III', 'Level IV'],
    series: [
        { name: 'Man', data: [6, 9, 4, 1] },
        { name: 'Machine', data: [4, 7, 6, 3] },
        { name: 'Method', data: [5, 5, 3, 1] },
        { name: 'Material', data: [3, 4, 2, 0] },
        { name: 'Environment', data: [4, 6, 2, 1] },
    ],
};

// Monthly patrol findings status trend (closing_status values in Indonesian UI labels)
export const FINDINGS_MONTHLY_TREND = {
    categories: ['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
    series: [
        { name: 'Selesai', data: [14, 18, 16, 21, 19, 15] },
        { name: 'Proses', data: [5, 4, 6, 5, 7, 9] },
        { name: 'Menunggu', data: [3, 4, 2, 3, 4, 7] },
        { name: 'Terlambat', data: [2, 1, 3, 2, 1, 3] },
    ],
};

// KYT monthly participation percentage (deduplicated per NIK)
export const KYT_PARTICIPATION_TREND = {
    categories: ['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
    series: [
        {
            name: 'Partisipasi (%)',
            data: [72, 76, 81, 79, 86, 84],
        },
    ],
};

// Fire equipment readiness breakdown (APAR, Hydrant Box, Hydrant Pump, Alarm System)
export const FIRE_EQUIPMENT_STATUS = {
    labels: ['Siap pakai', 'Perlu isi ulang', 'Perawatan'],
    series: [115, 7, 3],
};
