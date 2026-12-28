<script setup lang="ts">
import type { LinkComponentBaseProps, Method } from '@inertiajs/core';
import { Link } from '@inertiajs/vue3';

type Props = {
    href: LinkComponentBaseProps['href'];
    tabindex?: number;
    method?: Method;
    as?: string;
};

defineProps<Props>();
</script>

<template>
    <Link
        :href="href"
        :tabindex="tabindex"
        :method="method"
        :as="as"
        class="font-medium text-brand-600 transition-colors hover:text-brand-700 hover:underline hover:underline-offset-4 dark:text-brand-400 dark:hover:text-brand-300"
    >
        <slot />
    </Link>
</template>
