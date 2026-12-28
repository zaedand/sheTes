<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';

const name = usePage().props.name;
</script>

<template>
    <span
        class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-brand-500 text-white shadow-theme-xs"
    >
        <AppLogoIcon class="size-7 invert" aria-hidden="true" />
    </span>
    <span
        class="truncate text-lg font-semibold tracking-tight text-gray-900 group-data-[collapsible=icon]:hidden dark:text-white"
    >
        {{ name }}
    </span>
</template>
