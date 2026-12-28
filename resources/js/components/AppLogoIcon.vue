<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

defineOptions({
    inheritAttrs: false,
});

type Props = {
    className?: HTMLAttributes['class'];
    alt?: string;
};

withDefaults(defineProps<Props>(), {
    alt: '',
});
</script>

<template>
    <img
        src="/images/app-logo.png"
        :alt="alt"
        width="200"
        height="200"
        decoding="async"
        :class="['object-contain select-none', className]"
        v-bind="$attrs"
    />
</template>
