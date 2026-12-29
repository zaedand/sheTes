<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    AlertTriangle,
    CheckCircle2,
    ChevronRight,
    Clock,
    FileText,
    Flame,
    GraduationCap,
    Palette,
    ShieldCheck,
    UserRound,
    Users,
} from '@lucide/vue';
import type { Component } from 'vue';
import { computed } from 'vue';
import ComponentCard from '@/components/common/ComponentCard.vue';
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue';
import FindingsTrendChart from '@/components/dashboard/FindingsTrendChart.vue';
import FireEquipmentChart from '@/components/dashboard/FireEquipmentChart.vue';
import IbprRiskChart from '@/components/dashboard/IbprRiskChart.vue';
import KytParticipationChart from '@/components/dashboard/KytParticipationChart.vue';
import StatCard from '@/components/dashboard/StatCard.vue';
import { DASHBOARD_DUMMY_STATS } from '@/data/dashboardDummy';
import { getRoleLabel } from '@/lib/roles';
import { dashboard } from '@/routes';
import { edit as editAppearance } from '@/routes/appearance';
import { edit as editProfile } from '@/routes/profile';
import { edit as editSecurity } from '@/routes/security';
import { index as usersIndex } from '@/routes/users';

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
const can = computed(() => page.props.auth.can);
const isEmailVerified = computed(() => Boolean(user.value?.email_verified_at));

const statIconMap: Record<string, Component> = {
    ibpr: FileText,
    finding: AlertTriangle,
    kyt: GraduationCap,
    fire: Flame,
};

const visibleStats = computed(() =>
    DASHBOARD_DUMMY_STATS.filter((stat) => {
        if (stat.module === 'kyt') {
            return Boolean(can.value?.viewKyt);
        }
        if (stat.module === 'fire') {
            return Boolean(can.value?.viewFire);
        }
        return true;
    }),
);

const statGridClass = computed(() =>
    visibleStats.value.length >= 4
        ? 'grid-cols-1 sm:grid-cols-2 xl:grid-cols-4'
        : 'grid-cols-1 sm:grid-cols-2',
);

const quickLinks = computed(() => {
    const items = [];

    if (can.value?.manageUsers) {
        items.push({
            title: 'Manajemen Pengguna',
            description: 'Tambah, ubah, dan kelola akun pengguna.',
            href: usersIndex(),
            icon: Users,
        });
    }

    items.push(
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
    );

    return items;
});
</script>

<template>
    <Head title="Dasbor" />

    <div class="space-y-4 md:space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <PageBreadcrumb
                page-title="Dasbor"
                :show-home="false"
                class="mb-0"
            />
            <span
                class="inline-flex items-center rounded-md border border-warning-100 bg-warning-50 px-3 py-1.5 text-xs font-medium text-warning-700 dark:border-warning-500/20 dark:bg-warning-500/10 dark:text-warning-500"
            >
                Angka &amp; grafik menggunakan data simulasi
            </span>
        </div>

        <!-- Ringkasan metrik -->
        <div :class="['grid gap-4 md:gap-6', statGridClass]">
            <StatCard
                v-for="stat in visibleStats"
                :key="stat.id"
                :label="stat.label"
                :value="stat.value"
                :caption="stat.caption"
                :tone="stat.tone"
                :icon="statIconMap[stat.module ?? 'ibpr']"
            />
        </div>

        <!-- Grafik utama -->
        <div class="grid grid-cols-12 gap-4 md:gap-6">
            <div class="col-span-12 xl:col-span-7">
                <FindingsTrendChart />
            </div>

            <div class="col-span-12 xl:col-span-5">
                <IbprRiskChart />
            </div>

            <div v-if="can?.viewKyt" class="col-span-12 xl:col-span-8">
                <KytParticipationChart />
            </div>

            <div v-if="can?.viewFire" class="col-span-12 xl:col-span-4">
                <FireEquipmentChart />
            </div>
        </div>

        <!-- Ringkasan akun & akses cepat -->
        <div class="grid grid-cols-12 gap-4 md:gap-6">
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

                    <div class="space-y-1">
                        <dt
                            class="text-xs font-medium text-gray-500 uppercase dark:text-gray-400"
                        >
                            Peran
                        </dt>
                        <dd>
                            <span
                                class="inline-flex items-center rounded-md bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-700 dark:bg-brand-500/15 dark:text-brand-300"
                            >
                                {{ getRoleLabel(user.role?.name) }}
                            </span>
                        </dd>
                    </div>

                    <div class="space-y-1">
                        <dt
                            class="text-xs font-medium text-gray-500 uppercase dark:text-gray-400"
                        >
                            Divisi
                        </dt>
                        <dd
                            class="text-sm font-medium text-gray-800 dark:text-white/90"
                        >
                            {{ user.division?.name ?? 'Semua divisi' }}
                        </dd>
                    </div>
                </dl>
            </ComponentCard>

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
        </div>
    </div>
</template>
