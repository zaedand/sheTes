<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ChevronRight } from '@lucide/vue';
import { dashboard } from '@/routes';

withDefaults(
    defineProps<{
        pageTitle: string;
        showHome?: boolean;
    }>(),
    {
        showHome: true,
    },
);
</script>

<template>
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1
            class="text-xl font-semibold tracking-tight text-gray-800 dark:text-white/90"
        >
            {{ pageTitle }}
        </h1>

        <nav v-if="showHome" aria-label="Breadcrumb">
            <ol class="flex items-center gap-1.5 text-sm">
                <li>
                    <Link
                        :href="dashboard()"
                        class="inline-flex items-center gap-1.5 text-gray-500 transition-colors hover:text-gray-800 dark:text-gray-400 dark:hover:text-white"
                    >
                        <span>Beranda</span>
                        <ChevronRight
                            class="size-4 text-gray-400 dark:text-gray-500"
                            aria-hidden="true"
                        />
                    </Link>
                </li>
                <li
                    aria-current="page"
                    class="font-medium text-gray-800 dark:text-white/90"
                >
                    {{ pageTitle }}
                </li>
            </ol>
        </nav>
    </div>
</template>
