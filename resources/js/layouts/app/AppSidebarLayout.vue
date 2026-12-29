<script setup lang="ts">
import AppContent from '@/components/AppContent.vue';
import AppShell from '@/components/AppShell.vue';
import AppSidebar from '@/components/AppSidebar.vue';
import AppSidebarHeader from '@/components/AppSidebarHeader.vue';
import { Toaster } from '@/components/ui/sonner';
import type { BreadcrumbItem } from '@/types';

type Props = {
    breadcrumbs?: BreadcrumbItem[];
};

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});
</script>

<template>
    <AppShell variant="sidebar">
        <AppSidebar />
        <AppContent
            variant="sidebar"
            class="min-w-0 overflow-x-clip bg-gray-50 dark:bg-gray-950"
        >
            <AppSidebarHeader :breadcrumbs="breadcrumbs" />
            <div class="mx-auto w-full max-w-[1536px] flex-1 p-4 md:p-6">
                <slot />
            </div>
        </AppContent>
        <Toaster position="top-right" rich-colors />
    </AppShell>
</template>
