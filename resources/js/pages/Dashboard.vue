<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    CheckCircle2,
    ChevronRight,
    Clock,
    LayoutGrid,
    Palette,
    ShieldCheck,
    UserRound,
} from '@lucide/vue';
import { computed } from 'vue';
import { Button } from '@/components/ui/button';
import { dashboard } from '@/routes';
import { edit as editAppearance } from '@/routes/appearance';
import { edit as editProfile } from '@/routes/profile';
import { edit as editSecurity } from '@/routes/security';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});

const page = usePage();
const user = computed(() => page.props.auth.user);
const isEmailVerified = computed(() => Boolean(user.value?.email_verified_at));

const quickLinks = [
    {
        title: 'Profile settings',
        description: 'Update your display name and email address.',
        href: editProfile(),
        icon: UserRound,
    },
    {
        title: 'Security',
        description: 'Change password, 2FA, and passkeys.',
        href: editSecurity(),
        icon: ShieldCheck,
    },
    {
        title: 'Appearance',
        description: 'Switch between light, dark, or system theme.',
        href: editAppearance(),
        icon: Palette,
    },
];
</script>

<template>
    <Head title="Dashboard" />

    <div class="space-y-6">
        <!-- Page heading -->
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1
                    class="text-2xl font-semibold tracking-tight text-gray-900 dark:text-white"
                >
                    Dashboard
                </h1>
                <p
                    v-if="user"
                    class="mt-1 text-sm text-gray-600 dark:text-gray-400"
                >
                    Signed in as {{ user.name }}
                </p>
            </div>

            <Button as-child variant="outline">
                <Link :href="editProfile()">Manage profile</Link>
            </Button>
        </div>

        <!-- Asymmetric 12-col TailAdmin grid -->
        <div class="grid grid-cols-1 gap-4 md:gap-6 lg:grid-cols-12">
            <!-- Account overview card -->
            <section
                class="rounded-2xl border border-gray-200 bg-white lg:col-span-8 dark:border-gray-800 dark:bg-white/[0.03]"
            >
                <div
                    class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 px-6 py-5 dark:border-gray-800"
                >
                    <div>
                        <h2
                            class="text-base font-semibold text-gray-900 dark:text-white"
                        >
                            Account overview
                        </h2>
                        <p
                            class="mt-1 text-sm text-gray-600 dark:text-gray-400"
                        >
                            Details for the currently authenticated session.
                        </p>
                    </div>
                    <span
                        v-if="user"
                        :class="[
                            'inline-flex items-center gap-1.5 rounded-md px-2.5 py-1 text-xs font-medium',
                            isEmailVerified
                                ? 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500'
                                : 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500',
                        ]"
                    >
                        <CheckCircle2
                            v-if="isEmailVerified"
                            class="size-3.5"
                            aria-hidden="true"
                        />
                        <Clock v-else class="size-3.5" aria-hidden="true" />
                        <span>{{
                            isEmailVerified ? 'Email verified' : 'Unverified'
                        }}</span>
                    </span>
                </div>

                <dl
                    v-if="user"
                    class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2"
                >
                    <div class="space-y-1">
                        <dt
                            class="text-xs font-medium text-gray-500 uppercase dark:text-gray-400"
                        >
                            Name
                        </dt>
                        <dd
                            class="text-sm font-medium text-gray-900 dark:text-white"
                        >
                            {{ user.name }}
                        </dd>
                    </div>

                    <div class="space-y-1">
                        <dt
                            class="text-xs font-medium text-gray-500 uppercase dark:text-gray-400"
                        >
                            Email address
                        </dt>
                        <dd
                            class="text-sm font-medium break-all text-gray-900 dark:text-white"
                        >
                            {{ user.email }}
                        </dd>
                    </div>
                </dl>
            </section>

            <!-- Quick access card -->
            <section
                class="rounded-2xl border border-gray-200 bg-white lg:col-span-4 dark:border-gray-800 dark:bg-white/[0.03]"
            >
                <div
                    class="border-b border-gray-100 px-6 py-5 dark:border-gray-800"
                >
                    <h2
                        class="text-base font-semibold text-gray-900 dark:text-white"
                    >
                        Quick access
                    </h2>
                </div>

                <ul class="divide-y divide-gray-100 dark:divide-gray-800">
                    <li v-for="item in quickLinks" :key="item.title">
                        <Link
                            :href="item.href"
                            class="flex min-h-11 items-center gap-3.5 px-6 py-4 transition-colors hover:bg-gray-50 focus-visible:ring-3 focus-visible:ring-brand-500/25 focus-visible:outline-none focus-visible:ring-inset dark:hover:bg-white/5"
                        >
                            <component
                                :is="item.icon"
                                class="size-5 shrink-0 text-brand-600 dark:text-brand-400"
                                aria-hidden="true"
                            />
                            <div class="min-w-0 flex-1">
                                <p
                                    class="text-sm font-medium text-gray-900 dark:text-white"
                                >
                                    {{ item.title }}
                                </p>
                                <p
                                    class="truncate text-xs text-gray-600 dark:text-gray-400"
                                >
                                    {{ item.description }}
                                </p>
                            </div>
                            <ChevronRight
                                class="size-4 shrink-0 text-gray-400 dark:text-gray-500"
                                aria-hidden="true"
                            />
                        </Link>
                    </li>
                </ul>
            </section>
        </div>

        <!-- Honest empty workspace state -->
        <section
            class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]"
        >
            <div
                class="border-b border-gray-100 px-6 py-5 dark:border-gray-800"
            >
                <h2
                    class="text-base font-semibold text-gray-900 dark:text-white"
                >
                    Workspace modules
                </h2>
            </div>

            <div
                class="flex flex-col items-center justify-center px-6 py-14 text-center"
            >
                <div
                    class="mb-4 flex size-12 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-300"
                >
                    <LayoutGrid class="size-6" aria-hidden="true" />
                </div>
                <h3 class="text-base font-medium text-gray-900 dark:text-white">
                    No modules added yet
                </h3>
                <p
                    class="mt-1.5 max-w-md text-sm text-gray-600 dark:text-gray-400"
                >
                    This starter workspace currently includes authentication and
                    account settings. Add new routes and Vue pages under
                    <code
                        class="rounded bg-gray-100 px-1.5 py-0.5 text-xs text-gray-800 dark:bg-gray-800 dark:text-gray-200"
                    >
                        resources/js/pages
                    </code>
                    to populate this view with real data.
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <Button as-child>
                        <Link :href="editSecurity()">Review security</Link>
                    </Button>
                    <Button as-child variant="outline">
                        <Link :href="editAppearance()">Adjust theme</Link>
                    </Button>
                </div>
            </div>
        </section>
    </div>
</template>
