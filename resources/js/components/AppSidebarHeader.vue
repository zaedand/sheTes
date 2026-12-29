<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { ChevronDown, Moon, Sun } from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import Breadcrumbs from '@/components/Breadcrumbs.vue';
import NotificationDropdown from '@/components/NotificationDropdown.vue';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { SidebarTrigger } from '@/components/ui/sidebar';
import UserMenuContent from '@/components/UserMenuContent.vue';
import { useAppearance } from '@/composables/useAppearance';
import { useInitials } from '@/composables/useInitials';
import { dashboard } from '@/routes';
import type { BreadcrumbItem } from '@/types';

withDefaults(
    defineProps<{
        breadcrumbs?: BreadcrumbItem[];
    }>(),
    {
        breadcrumbs: () => [],
    },
);

const page = usePage();
const user = computed(() => page.props.auth.user);
const { getInitials } = useInitials();
const { resolvedAppearance, updateAppearance } = useAppearance();

const isDark = computed(() => resolvedAppearance.value === 'dark');

const toggleTheme = () => {
    updateAppearance(isDark.value ? 'light' : 'dark');
};

const showAvatar = computed(() => Boolean(user.value?.avatar));
</script>

<template>
    <header
        class="sticky top-0 z-30 flex h-18 w-full shrink-0 items-center justify-between gap-3 border-b border-gray-200 bg-white px-4 md:px-6 dark:border-gray-800 dark:bg-gray-900"
    >
        <div class="flex min-w-0 items-center gap-3">
            <SidebarTrigger class="size-11 shrink-0 md:size-10" />

            <Link
                :href="dashboard()"
                class="flex items-center gap-2.5 md:hidden"
            >
                <AppLogo />
            </Link>

            <div
                v-if="breadcrumbs && breadcrumbs.length > 0"
                class="hidden min-w-0 md:block"
            >
                <Breadcrumbs :breadcrumbs="breadcrumbs" />
            </div>
        </div>

        <div class="flex shrink-0 items-center gap-2 sm:gap-3">
            <Button
                variant="outline"
                size="icon"
                class="size-11 rounded-full border-gray-200 text-gray-600 hover:bg-gray-100 hover:text-gray-900 md:size-10 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white"
                :aria-label="
                    isDark ? 'Ganti ke mode terang' : 'Ganti ke mode gelap'
                "
                @click="toggleTheme"
            >
                <Sun v-if="isDark" class="size-5" aria-hidden="true" />
                <Moon v-else class="size-5" aria-hidden="true" />
            </Button>

            <NotificationDropdown />

            <DropdownMenu v-if="user">
                <DropdownMenuTrigger
                    class="flex min-h-11 items-center gap-2.5 rounded-lg px-2 py-1 text-left text-gray-700 transition-colors outline-none hover:bg-gray-100 focus-visible:ring-3 focus-visible:ring-brand-500/25 md:min-h-10 dark:text-gray-200 dark:hover:bg-white/5"
                    data-test="header-user-menu-button"
                >
                    <Avatar
                        class="size-10 overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700"
                    >
                        <AvatarImage
                            v-if="showAvatar"
                            :src="user.avatar!"
                            :alt="user.name"
                        />
                        <AvatarFallback
                            class="rounded-lg bg-brand-50 text-xs font-semibold text-brand-700 dark:bg-brand-500/20 dark:text-brand-300"
                        >
                            {{ getInitials(user.name) }}
                        </AvatarFallback>
                    </Avatar>
                    <span
                        class="hidden max-w-36 truncate text-sm font-medium sm:block"
                    >
                        {{ user.name }}
                    </span>
                    <ChevronDown
                        class="hidden size-4 text-gray-500 sm:block dark:text-gray-400"
                        aria-hidden="true"
                    />
                </DropdownMenuTrigger>
                <DropdownMenuContent
                    align="end"
                    :side-offset="10"
                    class="w-65 p-3"
                >
                    <UserMenuContent :user="user" />
                </DropdownMenuContent>
            </DropdownMenu>
        </div>
    </header>
</template>
