<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppearanceTabs from '@/components/AppearanceTabs.vue';
import { edit } from '@/routes/appearance';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Appearance settings',
                href: edit(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Appearance settings" />

    <h1 class="sr-only">Appearance settings</h1>

    <section
        class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]"
    >
        <div class="border-b border-gray-100 px-6 py-5 dark:border-gray-800">
            <h2 class="text-base font-semibold text-gray-900 dark:text-white">
                Theme preference
            </h2>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Choose how the interface appears across light, dark, or system
                themes.
            </p>
        </div>

        <div class="p-6">
            <AppearanceTabs />
        </div>
    </section>
</template>
