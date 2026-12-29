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
import ComponentCard from '@/components/common/ComponentCard.vue';
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue';
import { Button } from '@/components/ui/button';
import { dashboard } from '@/routes';
import { edit as editAppearance } from '@/routes/appearance';
import { edit as editProfile } from '@/routes/profile';
import { edit as editSecurity } from '@/routes/security';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dasbor',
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
        title: 'Pengaturan profil',
        description: 'Perbarui nama dan alamat email Anda.',
        href: editProfile(),
        icon: UserRound,
    },
    {
        title: 'Keamanan',
        description: 'Ubah kata sandi, 2FA, dan passkey.',
        href: editSecurity(),
        icon: ShieldCheck,
    },
    {
        title: 'Tampilan',
        description: 'Pilih tema terang, gelap, atau sistem.',
        href: editAppearance(),
        icon: Palette,
    },
];
</script>

<template>
    <Head title="Dasbor" />

    <div>
        <PageBreadcrumb page-title="Dasbor" :show-home="false" />

        <div class="grid grid-cols-12 gap-4 md:gap-6">
            <!-- Ringkasan akun -->
            <ComponentCard
                title="Ringkasan akun"
                description="Informasi akun yang sedang aktif pada sesi ini."
                class="col-span-12 xl:col-span-8"
            >
                <template #actions>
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
                            isEmailVerified
                                ? 'Email terverifikasi'
                                : 'Belum diverifikasi'
                        }}</span>
                    </span>
                </template>

                <dl v-if="user" class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div class="space-y-1">
                        <dt
                            class="text-xs font-medium text-gray-500 uppercase dark:text-gray-400"
                        >
                            Nama
                        </dt>
                        <dd
                            class="text-sm font-medium text-gray-800 dark:text-white/90"
                        >
                            {{ user.name }}
                        </dd>
                    </div>

                    <div class="space-y-1">
                        <dt
                            class="text-xs font-medium text-gray-500 uppercase dark:text-gray-400"
                        >
                            Alamat email
                        </dt>
                        <dd
                            class="text-sm font-medium break-all text-gray-800 dark:text-white/90"
                        >
                            {{ user.email }}
                        </dd>
                    </div>
                </dl>
            </ComponentCard>

            <!-- Akses cepat -->
            <ComponentCard
                title="Akses cepat"
                class="col-span-12 xl:col-span-4"
                body-class="p-0 sm:p-0"
            >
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
                                    class="text-sm font-medium text-gray-800 dark:text-white/90"
                                >
                                    {{ item.title }}
                                </p>
                                <p
                                    class="truncate text-xs text-gray-500 dark:text-gray-400"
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
            </ComponentCard>

            <!-- Empty state modul -->
            <ComponentCard
                title="Modul Anzen Information System"
                description="Status modul aplikasi pada ruang kerja ini."
                class="col-span-12"
            >
                <div
                    class="flex flex-col items-center justify-center px-4 py-10 text-center"
                >
                    <div
                        class="mb-4 flex size-12 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-300"
                    >
                        <LayoutGrid class="size-6" aria-hidden="true" />
                    </div>
                    <h3
                        class="text-base font-medium text-gray-800 dark:text-white/90"
                    >
                        Belum ada modul operasional yang aktif
                    </h3>
                    <p
                        class="mt-1.5 max-w-lg text-sm text-gray-500 dark:text-gray-400"
                    >
                        Saat ini tersedia autentikasi dan pengaturan akun. Modul
                        IBPR, Temuan SHE/KY, Fire Equipment, dan KYT akan tampil
                        di sini setelah skema dan route selesai dibangun.
                    </p>
                    <div class="mt-6 flex flex-wrap justify-center gap-3">
                        <Button as-child>
                            <Link :href="editSecurity()">Tinjau keamanan</Link>
                        </Button>
                        <Button as-child variant="outline">
                            <Link :href="editAppearance()">Atur tampilan</Link>
                        </Button>
                    </div>
                </div>
            </ComponentCard>
        </div>
    </div>
</template>
