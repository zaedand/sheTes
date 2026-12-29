<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppearanceTabs from '@/components/AppearanceTabs.vue';
import ComponentCard from '@/components/common/ComponentCard.vue';
import { edit } from '@/routes/appearance';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Pengaturan tampilan',
                href: edit(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Pengaturan tampilan" />

    <ComponentCard
        title="Preferensi tampilan"
        description="Pilih tema antarmuka antara terang, gelap, atau mengikuti sistem."
    >
        <AppearanceTabs />
    </ComponentCard>
</template>
