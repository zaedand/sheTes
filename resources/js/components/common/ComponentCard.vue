<script setup lang="ts">
import { cn } from '@/lib/utils';

withDefaults(
    defineProps<{
        title: string;
        description?: string;
        class?: string;
        bodyClass?: string;
    }>(),
    {
        description: undefined,
        class: undefined,
        bodyClass: undefined,
    },
);
</script>

<template>
    <section
        :class="
            cn(
                'rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]',
                $props.class,
            )
        "
    >
        <div
            class="flex flex-wrap items-center justify-between gap-3 px-6 py-5"
        >
            <div class="min-w-0">
                <h2
                    class="text-base font-medium text-gray-800 dark:text-white/90"
                >
                    {{ title }}
                </h2>
                <p
                    v-if="description"
                    class="mt-1 text-sm text-gray-500 dark:text-gray-400"
                >
                    {{ description }}
                </p>
            </div>
            <div v-if="$slots.actions" class="flex shrink-0 items-center gap-2">
                <slot name="actions" />
            </div>
        </div>

        <div
            :class="
                cn(
                    'border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800',
                    bodyClass,
                )
            "
        >
            <slot />
        </div>
    </section>
</template>
