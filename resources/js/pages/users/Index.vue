<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { Pencil, Plus, RotateCcw, Search, Trash2, Users, X } from '@lucide/vue';
import { computed, ref } from 'vue';
import { toast } from 'vue-sonner';
import ComponentCard from '@/components/common/ComponentCard.vue';
import ConfirmModal from '@/components/common/ConfirmModal.vue';
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { getRoleLabel as formatRoleLabel } from '@/lib/roles';
import UserFormModal from '@/pages/users/UserFormModal.vue';
import type { DivisionSummary, RoleSummary, User } from '@/types';

type PaginationLink = {
    url: string | null;
    label: string;
    active: boolean;
};

type PaginatedUsers = {
    data: User[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    links: PaginationLink[];
};

type Filters = {
    search: string;
    role_id: string;
    division_id: string;
    is_active: string;
    with_trashed: boolean;
};

const props = defineProps<{
    users: PaginatedUsers;
    filters: Filters;
    roles: RoleSummary[];
    divisions: DivisionSummary[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Manajemen Pengguna',
                href: '/users',
            },
        ],
    },
});

const page = usePage();
const currentUserId = computed(() => page.props.auth.user?.id);

const search = ref(props.filters.search);
const roleFilter = ref(props.filters.role_id);
const divisionFilter = ref(props.filters.division_id);
const statusFilter = ref(props.filters.is_active);
const withTrashed = ref(props.filters.with_trashed);

const isFormOpen = ref(false);
const editingUser = ref<User | null>(null);

const isDeleteOpen = ref(false);
const deletingUser = ref<User | null>(null);
const isDeleting = ref(false);
const restoringId = ref<number | null>(null);

const getRoleLabel = (name?: string | null) =>
    formatRoleLabel(name, { short: true });

const hasActiveFilters = computed(() =>
    Boolean(
        search.value.trim() ||
        roleFilter.value ||
        divisionFilter.value ||
        statusFilter.value !== '' ||
        withTrashed.value,
    ),
);

const applyFilters = () => {
    router.get(
        '/users',
        {
            search: search.value.trim() || undefined,
            role_id: roleFilter.value || undefined,
            division_id: divisionFilter.value || undefined,
            is_active:
                statusFilter.value !== '' ? statusFilter.value : undefined,
            with_trashed: withTrashed.value ? '1' : undefined,
        },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        },
    );
};

const resetFilters = () => {
    search.value = '';
    roleFilter.value = '';
    divisionFilter.value = '';
    statusFilter.value = '';
    withTrashed.value = false;
    applyFilters();
};

const openCreate = () => {
    editingUser.value = null;
    isFormOpen.value = true;
};

const openEdit = (user: User) => {
    editingUser.value = user;
    isFormOpen.value = true;
};

const openDelete = (user: User) => {
    deletingUser.value = user;
    isDeleteOpen.value = true;
};

const confirmDelete = () => {
    if (!deletingUser.value) {
        return;
    }

    isDeleting.value = true;
    router.delete(`/users/${deletingUser.value.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            isDeleteOpen.value = false;
            deletingUser.value = null;
            toast.success('Pengguna berhasil dihapus.');
        },
        onError: () => {
            toast.error('Gagal menghapus pengguna.');
        },
        onFinish: () => {
            isDeleting.value = false;
        },
    });
};

const handleRestore = (user: User) => {
    restoringId.value = user.id;
    router.post(
        `/users/${user.id}/restore`,
        {},
        {
            preserveScroll: true,
            onSuccess: () => {
                toast.success('Pengguna berhasil dipulihkan.');
            },
            onError: () => {
                toast.error('Gagal memulihkan pengguna.');
            },
            onFinish: () => {
                restoringId.value = null;
            },
        },
    );
};
</script>

<template>
    <Head title="Manajemen Pengguna" />

    <div>
        <PageBreadcrumb page-title="Manajemen Pengguna" />

        <ComponentCard
            title="Daftar Pengguna"
            description="Kelola akun, peran, divisi, dan status aktif pengguna sistem."
            body-class="p-0 sm:p-0"
        >
            <template #actions>
                <Button @click="openCreate" data-test="add-user-button">
                    <Plus class="size-4" aria-hidden="true" />
                    <span>Tambah pengguna</span>
                </Button>
            </template>

            <!-- Baris filter -->
            <form
                class="space-y-4 border-b border-gray-100 p-4 sm:p-6 dark:border-gray-800"
                @submit.prevent="applyFilters"
            >
                <div
                    class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-12"
                >
                    <div class="relative xl:col-span-4">
                        <label for="filter-search" class="sr-only">
                            Cari pengguna
                        </label>
                        <Search
                            class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-gray-400"
                            aria-hidden="true"
                        />
                        <Input
                            id="filter-search"
                            v-model="search"
                            type="search"
                            placeholder="Cari nama, email, atau username..."
                            class="pl-10"
                        />
                    </div>

                    <div class="xl:col-span-2">
                        <label for="filter-role" class="sr-only">
                            Filter peran
                        </label>
                        <select
                            id="filter-role"
                            v-model="roleFilter"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-900 shadow-theme-xs outline-none focus-visible:border-brand-400 focus-visible:ring-3 focus-visible:ring-brand-500/15 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                            @change="applyFilters"
                        >
                            <option value="">Semua peran</option>
                            <option
                                v-for="role in roles"
                                :key="role.id"
                                :value="String(role.id)"
                            >
                                {{ getRoleLabel(role.name) }}
                            </option>
                        </select>
                    </div>

                    <div class="xl:col-span-2">
                        <label for="filter-division" class="sr-only">
                            Filter divisi
                        </label>
                        <select
                            id="filter-division"
                            v-model="divisionFilter"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-900 shadow-theme-xs outline-none focus-visible:border-brand-400 focus-visible:ring-3 focus-visible:ring-brand-500/15 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                            @change="applyFilters"
                        >
                            <option value="">Semua divisi</option>
                            <option
                                v-for="division in divisions"
                                :key="division.id"
                                :value="String(division.id)"
                            >
                                {{ division.name }}
                            </option>
                        </select>
                    </div>

                    <div class="xl:col-span-2">
                        <label for="filter-status" class="sr-only">
                            Filter status
                        </label>
                        <select
                            id="filter-status"
                            v-model="statusFilter"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-900 shadow-theme-xs outline-none focus-visible:border-brand-400 focus-visible:ring-3 focus-visible:ring-brand-500/15 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                            @change="applyFilters"
                        >
                            <option value="">Semua status</option>
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2 xl:col-span-2">
                        <Button type="submit" variant="outline" class="flex-1">
                            Cari
                        </Button>
                        <Button
                            v-if="hasActiveFilters"
                            type="button"
                            variant="ghost"
                            size="icon"
                            aria-label="Reset filter"
                            @click="resetFilters"
                        >
                            <X class="size-4" aria-hidden="true" />
                        </Button>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2">
                    <Label
                        for="filter-trashed"
                        class="flex items-center gap-2 text-xs font-normal text-gray-600 dark:text-gray-400"
                    >
                        <Checkbox
                            id="filter-trashed"
                            :model-value="withTrashed"
                            @update:model-value="
                                (val) => {
                                    withTrashed = Boolean(val);
                                    applyFilters();
                                }
                            "
                        />
                        <span>Tampilkan pengguna terhapus</span>
                    </Label>

                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        Total: {{ users.total }} pengguna
                    </p>
                </div>
            </form>

            <!-- Tabel data -->
            <div v-if="users.data.length > 0" class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead
                        class="border-b border-gray-100 bg-gray-50 text-xs font-medium text-gray-500 uppercase dark:border-gray-800 dark:bg-gray-900/60 dark:text-gray-400"
                    >
                        <tr>
                            <th scope="col" class="px-6 py-3.5">Pengguna</th>
                            <th scope="col" class="px-4 py-3.5">Email</th>
                            <th scope="col" class="px-4 py-3.5">Peran</th>
                            <th scope="col" class="px-4 py-3.5">Divisi</th>
                            <th scope="col" class="px-4 py-3.5">Status</th>
                            <th scope="col" class="px-6 py-3.5 text-right">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody
                        class="divide-y divide-gray-100 dark:divide-gray-800"
                    >
                        <tr
                            v-for="item in users.data"
                            :key="item.id"
                            class="transition-colors hover:bg-gray-50/70 dark:hover:bg-white/[0.02]"
                        >
                            <td class="px-6 py-4">
                                <p
                                    class="font-medium text-gray-800 dark:text-white/90"
                                >
                                    {{ item.name }}
                                </p>
                                <p
                                    v-if="item.username"
                                    class="mt-0.5 text-xs text-gray-500 dark:text-gray-400"
                                >
                                    @{{ item.username }}
                                </p>
                            </td>
                            <td
                                class="px-4 py-4 text-gray-600 dark:text-gray-300"
                            >
                                {{ item.email }}
                            </td>
                            <td class="px-4 py-4">
                                <span
                                    class="inline-flex items-center rounded-md bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-700 dark:bg-brand-500/15 dark:text-brand-300"
                                >
                                    {{ getRoleLabel(item.role?.name) }}
                                </span>
                            </td>
                            <td
                                class="px-4 py-4 text-gray-600 dark:text-gray-300"
                            >
                                {{ item.division?.name ?? '-' }}
                            </td>
                            <td class="px-4 py-4">
                                <span
                                    v-if="item.deleted_at"
                                    class="dark:text-error-400 inline-flex items-center rounded-md bg-error-50 px-2.5 py-1 text-xs font-medium text-error-700 dark:bg-error-500/15"
                                >
                                    Terhapus
                                </span>
                                <span
                                    v-else-if="item.is_active"
                                    class="inline-flex items-center rounded-md bg-success-50 px-2.5 py-1 text-xs font-medium text-success-700 dark:bg-success-500/15 dark:text-success-500"
                                >
                                    Aktif
                                </span>
                                <span
                                    v-else
                                    class="inline-flex items-center rounded-md bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300"
                                >
                                    Nonaktif
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div
                                    class="inline-flex items-center justify-end gap-1.5"
                                >
                                    <Button
                                        v-if="item.deleted_at"
                                        variant="outline"
                                        size="sm"
                                        :disabled="restoringId === item.id"
                                        @click="handleRestore(item)"
                                    >
                                        <RotateCcw
                                            class="size-3.5"
                                            aria-hidden="true"
                                        />
                                        <span>Pulihkan</span>
                                    </Button>
                                    <template v-else>
                                        <Button
                                            variant="outline"
                                            size="icon-sm"
                                            :aria-label="`Ubah pengguna ${item.name}`"
                                            @click="openEdit(item)"
                                        >
                                            <Pencil
                                                class="size-4"
                                                aria-hidden="true"
                                            />
                                        </Button>
                                        <Button
                                            variant="ghost"
                                            size="icon-sm"
                                            :disabled="
                                                item.id === currentUserId
                                            "
                                            class="dark:text-error-400 text-error-600 hover:bg-error-50 hover:text-error-700 dark:hover:bg-error-500/10"
                                            :aria-label="`Hapus pengguna ${item.name}`"
                                            @click="openDelete(item)"
                                        >
                                            <Trash2
                                                class="size-4"
                                                aria-hidden="true"
                                            />
                                        </Button>
                                    </template>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Empty state -->
            <div
                v-else
                class="flex flex-col items-center justify-center px-6 py-14 text-center"
            >
                <div
                    class="mb-4 flex size-12 items-center justify-center rounded-xl bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-400"
                >
                    <Users class="size-6" aria-hidden="true" />
                </div>
                <h3
                    class="text-base font-medium text-gray-800 dark:text-white/90"
                >
                    {{
                        hasActiveFilters
                            ? 'Tidak ada pengguna yang sesuai filter'
                            : 'Belum ada pengguna'
                    }}
                </h3>
                <p
                    class="mt-1.5 max-w-md text-sm text-gray-500 dark:text-gray-400"
                >
                    {{
                        hasActiveFilters
                            ? 'Coba ubah kata kunci pencarian atau reset filter untuk melihat seluruh data.'
                            : 'Tambahkan akun pengguna pertama melalui tombol di atas.'
                    }}
                </p>
                <Button
                    v-if="hasActiveFilters"
                    variant="outline"
                    class="mt-5"
                    @click="resetFilters"
                >
                    Reset filter
                </Button>
            </div>

            <!-- Pagination -->
            <div
                v-if="users.last_page > 1"
                class="flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 px-6 py-4 dark:border-gray-800"
            >
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Menampilkan {{ users.from ?? 0 }} sampai
                    {{ users.to ?? 0 }} dari {{ users.total }} pengguna
                </p>

                <nav
                    aria-label="Navigasi halaman pengguna"
                    class="flex flex-wrap items-center gap-1"
                >
                    <template v-for="(link, idx) in users.links" :key="idx">
                        <Link
                            v-if="link.url"
                            :href="link.url"
                            preserve-scroll
                            preserve-state
                            :aria-current="link.active ? 'page' : undefined"
                            :class="[
                                'inline-flex min-h-9 min-w-9 items-center justify-center rounded-lg px-3 text-xs font-medium transition-colors',
                                link.active
                                    ? 'bg-brand-500 text-white'
                                    : 'border border-gray-200 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-gray-800',
                            ]"
                        >
                            {{
                                link.label
                                    .replace('&laquo; Previous', 'Sebelumnya')
                                    .replace('Next &raquo;', 'Berikutnya')
                            }}
                        </Link>
                        <span
                            v-else
                            class="inline-flex min-h-9 min-w-9 items-center justify-center rounded-lg px-3 text-xs text-gray-400 dark:text-gray-600"
                        >
                            {{
                                link.label
                                    .replace('&laquo; Previous', 'Sebelumnya')
                                    .replace('Next &raquo;', 'Berikutnya')
                            }}
                        </span>
                    </template>
                </nav>
            </div>
        </ComponentCard>

        <UserFormModal
            v-model:open="isFormOpen"
            :user="editingUser"
            :roles="roles"
            :divisions="divisions"
        />

        <ConfirmModal
            v-model:open="isDeleteOpen"
            title="Hapus pengguna?"
            :description="
                deletingUser
                    ? `Akun '${deletingUser.name}' akan dinonaktifkan dan dipindahkan ke daftar terhapus. Tombol konfirmasi aktif setelah 3 detik.`
                    : ''
            "
            confirm-label="Hapus pengguna"
            cancel-label="Batal"
            variant="destructive"
            :delay-seconds="3"
            :loading="isDeleting"
            @confirm="confirmDelete"
        />
    </div>
</template>
