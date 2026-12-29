<script setup lang="ts">
import type { Component } from 'vue';
import type { DashboardStat } from '@/data/dashboardDummy';

const props = defineProps<{
    label: string;
    value: string;
    caption: string;
    icon: Component;
    tone?: DashboardStat['tone'];
}>();

const toneClasses: Record<NonNullable<DashboardStat['tone']>, string> = {
    brand: 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-300',
    warning:
        'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500',
    success:
        'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500',
    neutral: 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300',
};
</script>

<template>
    <article
        class="flex flex-col justify-between rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 dark:border-gray-800 dark:bg-white/[0.03]"
    >
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                    {{ props.label }}
                </p>
                <p
                    class="mt-2 text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl dark:text-white/95"
                >
                    {{ props.value }}
                </p>
            </div>
            <div
                :class="[
                    'flex size-11 shrink-0 items-center justify-center rounded-xl',
                    toneClasses[props.tone ?? 'brand'],
                ]"
            >
                <component :is="props.icon" class="size-5" aria-hidden="true" />
            </div>
        </div>

        <p class="mt-4 text-xs text-gray-500 dark:text-gray-400">
            {{ props.caption }}
        </p>
    </article>
</template>
