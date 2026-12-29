<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    LayoutGrid,
    Palette,
    ShieldCheck,
    UserRound,
    Users,
} from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
} from '@/components/ui/sidebar';
import { getRoleLabel } from '@/lib/roles';
import { dashboard } from '@/routes';
import { edit as editAppearance } from '@/routes/appearance';
import { edit as editProfile } from '@/routes/profile';
import { edit as editSecurity } from '@/routes/security';
import { index as usersIndex } from '@/routes/users';
import type { NavItem } from '@/types';

const page = usePage();
const user = computed(() => page.props.auth.user);
const can = computed(() => page.props.auth.can);

const mainNavItems: NavItem[] = [
    {
        title: 'Dasbor',
        href: dashboard(),
        icon: LayoutGrid,
    },
];

const masterNavItems = computed<NavItem[]>(() => {
    const items: NavItem[] = [];

    if (can.value?.manageUsers) {
        items.push({
            title: 'Manajemen Pengguna',
            href: usersIndex(),
            icon: Users,
        });
    }

    return items;
});

const accountNavItems: NavItem[] = [
    {
        title: 'Profil',
        href: editProfile(),
        icon: UserRound,
    },
    {
        title: 'Keamanan',
        href: editSecurity(),
        icon: ShieldCheck,
    },
    {
        title: 'Tampilan',
        href: editAppearance(),
        icon: Palette,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="sidebar">
        <SidebarHeader
            class="h-18 justify-center border-b border-gray-100 px-5 group-data-[collapsible=icon]:px-0 dark:border-gray-800/80"
        >
            <Link
                :href="dashboard()"
                class="flex items-center gap-3 rounded-lg outline-none group-data-[collapsible=icon]:justify-center focus-visible:ring-3 focus-visible:ring-brand-500/25"
            >
                <AppLogo />
            </Link>
        </SidebarHeader>

        <SidebarContent
            class="custom-scrollbar gap-6 px-5 py-6 group-data-[collapsible=icon]:px-2"
        >
            <NavMain label="Menu" :items="mainNavItems" />
            <NavMain
                v-if="masterNavItems.length > 0"
                label="Master Data"
                :items="masterNavItems"
            />
            <NavMain label="Akun" :items="accountNavItems" />
        </SidebarContent>

        <SidebarFooter
            v-if="user"
            class="border-t border-gray-100 px-5 py-4 group-data-[collapsible=icon]:hidden dark:border-gray-800/80"
        >
            <div class="min-w-0">
                <p
                    class="text-[11px] font-medium text-gray-400 uppercase dark:text-gray-500"
                >
                    Peran aktif
                </p>
                <p
                    class="mt-0.5 truncate text-sm font-medium text-gray-800 dark:text-white/90"
                >
                    {{ getRoleLabel(user.role?.name) }}
                </p>
                <p
                    v-if="user.division?.name"
                    class="truncate text-xs text-gray-500 dark:text-gray-400"
                >
                    Divisi {{ user.division.name }}
                </p>
            </div>
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
