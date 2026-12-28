<script setup lang="ts">
import type { HTMLAttributes } from "vue"
import { cn } from "@/lib/utils"

const props = defineProps<{
  class?: HTMLAttributes["class"]
}>()
</script>

<template>
  <div
    data-slot="card"
    :class="
      cn(
        'bg-white text-gray-900 dark:bg-white/[0.03] dark:text-white/90 flex flex-col gap-6 rounded-2xl border border-gray-200 dark:border-gray-800 py-6',
        props.class,
      )
    "
  >
    <slot />
  </div>
</template>
