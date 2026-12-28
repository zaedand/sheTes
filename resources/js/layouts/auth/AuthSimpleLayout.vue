<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { ChevronLeft, Moon, Sun } from '@lucide/vue';
import { computed } from 'vue';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { useAppearance } from '@/composables/useAppearance';
import { home } from '@/routes';

defineProps<{
    title?: string;
    description?: string;
}>();

const page = usePage();
const appName = computed(() => page.props.name || 'App');
const { resolvedAppearance, updateAppearance } = useAppearance();
const isDark = computed(() => resolvedAppearance.value === 'dark');

const toggleTheme = () => {
    updateAppearance(isDark.value ? 'light' : 'dark');
};
</script>

<template>
    <div class="relative min-h-svh bg-white dark:bg-gray-900">
        <div
            class="relative flex min-h-svh w-full flex-col justify-center lg:flex-row"
        >
            <!-- Left column: Form -->
            <div
                class="flex w-full flex-1 flex-col px-6 py-8 sm:px-10 lg:w-1/2"
            >
                <div class="mx-auto w-full max-w-md">
                    <Link
                        :href="home()"
                        class="inline-flex min-h-10 items-center gap-1.5 text-sm font-medium text-gray-600 transition-colors hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
                    >
                        <ChevronLeft class="size-4" aria-hidden="true" />
                        <span>Back to home</span>
                    </Link>
                </div>

                <div
                    class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center py-8"
                >
                    <!-- Mobile logo -->
                    <Link
                        :href="home()"
                        class="mb-8 inline-flex items-center gap-3 self-start lg:hidden"
                    >
                        <span
                            class="flex size-9 items-center justify-center rounded-lg bg-brand-500 text-white"
                        >
                            <AppLogoIcon
                                class="size-7 invert"
                                aria-hidden="true"
                            />
                        </span>
                        <span
                            class="text-lg font-semibold tracking-tight text-gray-900 dark:text-white"
                        >
                            {{ appName }}
                        </span>
                    </Link>

                    <div v-if="title || description" class="mb-7 space-y-2">
                        <h1
                            v-if="title"
                            class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl dark:text-white"
                        >
                            {{ title }}
                        </h1>
                        <p
                            v-if="description"
                            class="text-sm leading-relaxed text-gray-600 dark:text-gray-400"
                        >
                            {{ description }}
                        </p>
                    </div>

                    <slot />
                </div>
            </div>

            <!-- Right column: TailAdmin brand panel -->
            <div
                class="relative hidden min-h-svh w-full items-center justify-center overflow-hidden bg-brand-950 p-12 lg:flex lg:w-1/2 dark:border-l dark:border-gray-800 dark:bg-gray-950"
            >
                <div
                    class="relative z-10 flex max-w-sm flex-col items-center text-center"
                >
                    <Link
                        :href="home()"
                        class="mb-6 flex items-center gap-3.5 rounded-xl focus-visible:ring-3 focus-visible:ring-brand-400/50 focus-visible:outline-none"
                    >
                        <span
                            class="flex size-12 items-center justify-center rounded-xl bg-brand-500 text-white shadow-theme-md"
                        >
                            <AppLogoIcon
                                class="size-9 invert"
                                aria-hidden="true"
                            />
                        </span>
                        <span
                            class="text-3xl font-semibold tracking-tight text-white"
                        >
                            {{ appName }}
                        </span>
                    </Link>
                    <p
                        class="text-sm leading-relaxed text-brand-100/80 dark:text-gray-400"
                    >
                        Manage your account, security preferences, and workspace
                        in one place.
                    </p>
                </div>
            </div>

            <!-- Floating theme switcher -->
            <button
                type="button"
                @click="toggleTheme"
                :aria-label="
                    isDark ? 'Switch to light mode' : 'Switch to dark mode'
                "
                class="fixed right-5 bottom-5 z-40 flex size-12 items-center justify-center rounded-full bg-brand-500 text-white shadow-theme-lg transition-colors hover:bg-brand-600 focus-visible:ring-3 focus-visible:ring-brand-400/50 focus-visible:outline-none sm:right-6 sm:bottom-6"
            >
                <Sun v-if="isDark" class="size-5" aria-hidden="true" />
                <Moon v-else class="size-5" aria-hidden="true" />
            </button>
        </div>
    </div>
</template>
