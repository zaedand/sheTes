<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Palette, ShieldCheck, UserRound } from '@lucide/vue';
import Heading from '@/components/Heading.vue';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { toUrl } from '@/lib/utils';
import { edit as editAppearance } from '@/routes/appearance';
import { edit as editProfile } from '@/routes/profile';
import { edit as editSecurity } from '@/routes/security';
import type { NavItem } from '@/types';

const sidebarNavItems: NavItem[] = [
    {
        title: 'Profile',
        href: editProfile(),
        icon: UserRound,
    },
    {
        title: 'Security',
        href: editSecurity(),
        icon: ShieldCheck,
    },
    {
        title: 'Appearance',
        href: editAppearance(),
        icon: Palette,
    },
];

const { isCurrentOrParentUrl } = useCurrentUrl();
</script>

<template>
    <div class="space-y-6">
        <Heading
            title="Settings"
            description="Manage your profile, security preferences, and theme appearance."
        />

        <div class="flex flex-col gap-6 lg:flex-row lg:items-start">
            <aside class="w-full lg:w-60 lg:shrink-0">
                <nav
                    class="flex flex-row flex-wrap gap-1 rounded-2xl border border-gray-200 bg-white p-2 lg:flex-col dark:border-gray-800 dark:bg-white/[0.03]"
                    aria-label="Settings navigation"
                >
                    <Link
                        v-for="item in sidebarNavItems"
                        :key="toUrl(item.href)"
                        :href="item.href"
                        :aria-current="
                            isCurrentOrParentUrl(item.href) ? 'page' : undefined
                        "
                        :class="[
                            'flex min-h-11 items-center gap-3 rounded-lg px-3.5 py-2.5 text-sm font-medium transition-colors outline-none focus-visible:ring-3 focus-visible:ring-brand-500/25 md:min-h-10',
                            isCurrentOrParentUrl(item.href)
                                ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-300'
                                : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-white/5 dark:hover:text-white',
                        ]"
                    >
                        <component
                            :is="item.icon"
                            :class="[
                                'size-4.5 shrink-0',
                                isCurrentOrParentUrl(item.href)
                                    ? 'text-brand-600 dark:text-brand-300'
                                    : 'text-gray-500 dark:text-gray-400',
                            ]"
                            aria-hidden="true"
                        />
                        <span>{{ item.title }}</span>
                    </Link>
                </nav>
            </aside>

            <div class="min-w-0 flex-1 space-y-6">
                <slot />
            </div>
        </div>
    </div>
</template>
