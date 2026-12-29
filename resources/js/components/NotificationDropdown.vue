<script setup lang="ts">
import { Bell, X } from '@lucide/vue';
import { ref } from 'vue';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';

export type NotificationItem = {
    id: string | number;
    title: string;
    description?: string;
    time?: string;
    href?: string;
};

withDefaults(
    defineProps<{
        items?: NotificationItem[];
    }>(),
    {
        items: () => [],
    },
);

const isOpen = ref(false);
</script>

<template>
    <DropdownMenu :open="isOpen" @update:open="isOpen = $event">
        <DropdownMenuTrigger as-child>
            <Button
                variant="outline"
                size="icon"
                class="relative size-11 rounded-full border-gray-200 text-gray-600 hover:bg-gray-100 hover:text-gray-900 md:size-10 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white"
                aria-label="Notifikasi"
                data-test="notification-button"
            >
                <span
                    v-if="items.length > 0"
                    class="absolute top-1.5 right-1.5 size-2 rounded-full bg-brand-500"
                    aria-hidden="true"
                />
                <Bell class="size-5" aria-hidden="true" />
            </Button>
        </DropdownMenuTrigger>

        <DropdownMenuContent
            align="end"
            :side-offset="10"
            class="w-80 overflow-hidden p-3 sm:w-90"
        >
            <div class="flex items-center justify-between pb-3">
                <h2
                    class="text-base font-semibold text-gray-800 dark:text-gray-100"
                >
                    Notifikasi
                </h2>
                <Button
                    variant="ghost"
                    size="icon-sm"
                    class="size-8 text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-white"
                    aria-label="Tutup notifikasi"
                    @click="isOpen = false"
                >
                    <X class="size-4" aria-hidden="true" />
                </Button>
            </div>

            <DropdownMenuSeparator class="my-0 bg-gray-100 dark:bg-gray-800" />

            <div
                v-if="items.length === 0"
                class="flex flex-col items-center justify-center px-4 py-10 text-center"
            >
                <div
                    class="mb-3 flex size-11 items-center justify-center rounded-xl bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-400"
                >
                    <Bell class="size-5" aria-hidden="true" />
                </div>
                <p class="text-sm font-medium text-gray-800 dark:text-gray-200">
                    Belum ada notifikasi
                </p>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    Item yang menunggu verifikasi peran Anda akan muncul di
                    sini.
                </p>
            </div>

            <ul
                v-else
                class="custom-scrollbar max-h-80 divide-y divide-gray-100 overflow-y-auto pt-1 dark:divide-gray-800"
            >
                <li
                    v-for="item in items"
                    :key="item.id"
                    class="px-2 py-3 text-sm"
                >
                    <p class="font-medium text-gray-800 dark:text-white/90">
                        {{ item.title }}
                    </p>
                    <p
                        v-if="item.description"
                        class="mt-0.5 text-xs text-gray-500 dark:text-gray-400"
                    >
                        {{ item.description }}
                    </p>
                    <p
                        v-if="item.time"
                        class="mt-1 text-xs text-gray-400 dark:text-gray-500"
                    >
                        {{ item.time }}
                    </p>
                </li>
            </ul>
        </DropdownMenuContent>
    </DropdownMenu>
</template>
