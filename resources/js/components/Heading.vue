<script setup lang="ts">
type Props = {
    title: string;
    description?: string;
    variant?: 'default' | 'small';
};

withDefaults(defineProps<Props>(), {
    variant: 'default',
});
</script>

<template>
    <header :class="variant === 'small' ? '' : 'mb-6 space-y-1'">
        <h2
            :class="
                variant === 'small'
                    ? 'text-base font-semibold text-gray-900 dark:text-white'
                    : 'text-xl font-semibold tracking-tight text-gray-900 dark:text-white'
            "
        >
            {{ title }}
        </h2>
        <p
            v-if="description"
            class="mt-1 text-sm text-gray-600 dark:text-gray-400"
        >
            {{ description }}
        </p>
    </header>
</template>
