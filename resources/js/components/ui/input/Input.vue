<script setup lang="ts">
import type { HTMLAttributes } from "vue"
import { useVModel } from "@vueuse/core"
import { cn } from "@/lib/utils"

const props = defineProps<{
  defaultValue?: string | number
  modelValue?: string | number
  class?: HTMLAttributes["class"]
}>()

const emits = defineEmits<{
  (e: "update:modelValue", payload: string | number): void
}>()

const modelValue = useVModel(props, "modelValue", emits, {
  passive: true,
  defaultValue: props.defaultValue,
})
</script>

<template>
  <input
    v-model="modelValue"
    data-slot="input"
    :class="cn(
      'border-gray-300 bg-white text-gray-900 placeholder:text-gray-400 selection:bg-brand-500 selection:text-white dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500 h-11 w-full min-w-0 rounded-lg border px-4 py-2.5 text-sm shadow-theme-xs transition-[color,box-shadow,border-color] outline-none file:inline-flex file:h-7 file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-gray-700 dark:file:text-gray-200 disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50',
      'focus-visible:border-brand-400 focus-visible:ring-3 focus-visible:ring-brand-500/15 dark:focus-visible:border-brand-500',
      'aria-invalid:border-error-500 aria-invalid:ring-3 aria-invalid:ring-error-500/20 dark:aria-invalid:border-error-500',
      props.class,
    )"
  >
</template>
