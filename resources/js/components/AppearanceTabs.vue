<script setup lang="ts">
import { Monitor, Moon, Sun } from '@lucide/vue';
import { toast } from 'vue-sonner';
import type { Appearance } from '@/composables/useAppearance';
import { useAppearance } from '@/composables/useAppearance';

const { appearance, updateAppearance } = useAppearance();

const tabs = [
    { value: 'light', Icon: Sun, label: 'Terang' },
    { value: 'dark', Icon: Moon, label: 'Gelap' },
    { value: 'system', Icon: Monitor, label: 'Sistem' },
] as const;

const selectTheme = (value: Appearance, label: string) => {
    updateAppearance(value);
    toast.success(`Tema diubah ke mode ${label.toLowerCase()}.`);
};
</script>

<template>
    <div
        role="radiogroup"
        aria-label="Tema tampilan"
        class="inline-flex flex-wrap gap-1 rounded-xl border border-gray-200 bg-gray-100 p-1 dark:border-gray-800 dark:bg-gray-900"
    >
        <button
            v-for="{ value, Icon, label } in tabs"
            :key="value"
            type="button"
            role="radio"
            :aria-checked="appearance === value"
            @click="selectTheme(value, label)"
            :class="[
                'flex min-h-10 items-center gap-2 rounded-lg px-4 py-2 text-sm font-medium transition-colors outline-none focus-visible:ring-3 focus-visible:ring-brand-500/25',
                appearance === value
                    ? 'bg-white text-brand-600 shadow-theme-xs dark:bg-gray-800 dark:text-brand-300'
                    : 'text-gray-600 hover:bg-white/60 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-white',
            ]"
        >
            <component :is="Icon" class="size-4" aria-hidden="true" />
            <span>{{ label }}</span>
        </button>
    </div>
</template>
