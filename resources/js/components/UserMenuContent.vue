<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { LogOut, Palette, ShieldCheck, UserRound } from '@lucide/vue';
import {
    DropdownMenuGroup,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
} from '@/components/ui/dropdown-menu';
import UserInfo from '@/components/UserInfo.vue';
import { logout } from '@/routes';
import { edit as editAppearance } from '@/routes/appearance';
import { edit as editProfile } from '@/routes/profile';
import { edit as editSecurity } from '@/routes/security';
import type { User } from '@/types';

type Props = {
    user: User;
};

const handleLogout = () => {
    router.flushAll();
};

defineProps<Props>();
</script>

<template>
    <DropdownMenuLabel class="px-2 py-2 font-normal">
        <div class="flex items-center gap-3 text-left text-sm">
            <UserInfo :user="user" :show-email="true" :show-role="true" />
        </div>
    </DropdownMenuLabel>
    <DropdownMenuSeparator class="my-1.5 bg-gray-100 dark:bg-gray-800" />
    <DropdownMenuGroup class="space-y-0.5">
        <DropdownMenuItem :as-child="true">
            <Link
                class="flex w-full items-center gap-2.5 rounded-lg px-2.5 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-200 dark:hover:bg-white/5 dark:hover:text-white"
                :href="editProfile()"
                prefetch
            >
                <UserRound
                    class="size-4 text-gray-500 dark:text-gray-400"
                    aria-hidden="true"
                />
                Pengaturan profil
            </Link>
        </DropdownMenuItem>
        <DropdownMenuItem :as-child="true">
            <Link
                class="flex w-full items-center gap-2.5 rounded-lg px-2.5 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-200 dark:hover:bg-white/5 dark:hover:text-white"
                :href="editSecurity()"
                prefetch
            >
                <ShieldCheck
                    class="size-4 text-gray-500 dark:text-gray-400"
                    aria-hidden="true"
                />
                Keamanan
            </Link>
        </DropdownMenuItem>
        <DropdownMenuItem :as-child="true">
            <Link
                class="flex w-full items-center gap-2.5 rounded-lg px-2.5 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-200 dark:hover:bg-white/5 dark:hover:text-white"
                :href="editAppearance()"
                prefetch
            >
                <Palette
                    class="size-4 text-gray-500 dark:text-gray-400"
                    aria-hidden="true"
                />
                Tampilan
            </Link>
        </DropdownMenuItem>
    </DropdownMenuGroup>
    <DropdownMenuSeparator class="my-1.5 bg-gray-100 dark:bg-gray-800" />
    <DropdownMenuItem :as-child="true">
        <Link
            class="dark:text-error-400 flex w-full items-center gap-2.5 rounded-lg px-2.5 py-2 text-sm text-error-600 hover:bg-error-50 hover:text-error-700 dark:hover:bg-error-500/10"
            :href="logout()"
            @click="handleLogout"
            as="button"
            data-test="logout-button"
        >
            <LogOut class="size-4" aria-hidden="true" />
            Keluar
        </Link>
    </DropdownMenuItem>
</template>
