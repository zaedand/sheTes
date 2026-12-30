<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { ChevronLeft, Moon, Sun } from '@lucide/vue';
import { computed } from 'vue';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { Toaster } from '@/components/ui/sonner';
import { useAppearance } from '@/composables/useAppearance';
import { home } from '@/routes';

defineProps<{
    title?: string;
    description?: string;
}>();

const page = usePage();
const appName = computed(() => page.props.name || 'Anzen Information System');
const { resolvedAppearance, updateAppearance } = useAppearance();
const isDark = computed(() => resolvedAppearance.value === 'dark');

const toggleTheme = () => {
    updateAppearance(isDark.value ? 'light' : 'dark');
};
</script>

<template>
    <div class="relative z-1 min-h-svh bg-white dark:bg-gray-900">
        <div
            class="relative flex min-h-svh w-full flex-col justify-center lg:flex-row dark:bg-gray-900"
        >
            <!-- Kolom kiri: Form autentikasi -->
            <div
                class="flex w-full flex-1 flex-col px-6 py-8 sm:px-10 lg:w-1/2"
            >
                <div class="mx-auto w-full max-w-md sm:pt-4">
                    <Link
                        :href="home()"
                        class="inline-flex min-h-10 items-center gap-1.5 text-sm font-medium text-gray-500 transition-colors hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-200"
                    >
                        <ChevronLeft class="size-4" aria-hidden="true" />
                        <span>Kembali ke beranda</span>
                    </Link>
                </div>

                <div
                    class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center py-8"
                >
                    <!-- Logo mobile -->
                    <Link
                        :href="home()"
                        class="mb-8 inline-flex items-center gap-3 self-start lg:hidden"
                    >
                        <span
                            class="flex size-9 items-center justify-center rounded-lg bg-brand-500 text-white"
                        >
                            <AppLogoIcon
                                class="size-5 fill-current"
                                aria-hidden="true"
                            />
                        </span>
                        <span
                            class="text-lg font-semibold tracking-tight text-gray-800 dark:text-white/90"
                        >
                            {{ appName }}
                        </span>
                    </Link>

                    <div v-if="title || description" class="mb-6 sm:mb-8">
                        <h1
                            v-if="title"
                            class="mb-2 text-2xl font-semibold tracking-tight text-gray-800 sm:text-3xl dark:text-white/90"
                        >
                            {{ title }}
                        </h1>
                        <p
                            v-if="description"
                            class="text-sm text-gray-500 dark:text-gray-400"
                        >
                            {{ description }}
                        </p>
                    </div>

                    <slot />
                </div>
            </div>

            <!-- Panel brand -->
            <div
                class="relative hidden min-h-svh w-full items-center justify-center bg-brand-950 p-12 lg:flex lg:w-1/2 dark:border-l dark:border-gray-800 dark:bg-white/5"
            >
                <div class="flex max-w-xs flex-col items-center text-center">
                    <Link
                        :href="home()"
                        class="mb-5 flex items-center gap-3.5 rounded-xl focus-visible:ring-3 focus-visible:ring-brand-400/50 focus-visible:outline-none"
                    >
                        <span
                            class="flex size-12 items-center justify-center rounded-xl bg-brand-500 text-white shadow-theme-md"
                        >
                            <AppLogoIcon
                                class="size-7 fill-current"
                                aria-hidden="true"
                            />
                        </span>
                        <span
                            class="text-2xl font-semibold tracking-tight text-white"
                        >
                            {{ appName }}
                        </span>
                    </Link>
                    <p
                        class="text-sm leading-relaxed text-gray-300 dark:text-white/60"
                    >
                        Sistem informasi keselamatan kerja Departemen SHE, PT
                        Fuji Seat Indonesia, Plant Suryacipta 2.
                    </p>
                </div>
            </div>

            <!-- Tombol tema mengambang -->
            <button
                type="button"
                @click="toggleTheme"
                :aria-label="
                    isDark ? 'Ganti ke mode terang' : 'Ganti ke mode gelap'
                "
                class="fixed right-5 bottom-5 z-40 flex size-12 items-center justify-center rounded-full bg-brand-500 text-white shadow-theme-lg transition-colors hover:bg-brand-600 focus-visible:ring-3 focus-visible:ring-brand-400/50 focus-visible:outline-none sm:right-6 sm:bottom-6 sm:size-13"
            >
                <Sun v-if="isDark" class="size-5" aria-hidden="true" />
                <Moon v-else class="size-5" aria-hidden="true" />
            </button>
        </div>

        <Toaster position="top-right" rich-colors />
    </div>
</template>
