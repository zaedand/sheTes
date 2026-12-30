<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { computed, watch } from 'vue';
import { toast } from 'vue-sonner';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { getRoleLabel as formatRoleLabel } from '@/lib/roles';
import type { DivisionSummary, RoleSummary, User } from '@/types';

const props = defineProps<{
    open: boolean;
    user: User | null;
    roles: RoleSummary[];
    divisions: DivisionSummary[];
}>();

const emit = defineEmits<{
    'update:open': [value: boolean];
}>();

const isEditing = computed(() => props.user !== null);

const getRoleLabel = (role: RoleSummary) => formatRoleLabel(role.name);

const form = useForm({
    username: '',
    name: '',
    email: '',
    phone: '',
    role_id: '',
    division_id: '',
    password: '',
    password_confirmation: '',
    is_active: true,
});

const resetFormFromProps = () => {
    form.clearErrors();

    if (props.user) {
        form.username = props.user.username ?? '';
        form.name = props.user.name;
        form.email = props.user.email;
        form.phone = props.user.phone ?? '';
        form.role_id = props.user.role_id ? String(props.user.role_id) : '';
        form.division_id = props.user.division_id
            ? String(props.user.division_id)
            : '';
        form.password = '';
        form.password_confirmation = '';
        form.is_active = props.user.is_active ?? true;
    } else {
        form.reset();
        form.is_active = true;
    }
};

watch(
    () => [props.open, props.user] as const,
    ([isOpen]) => {
        if (isOpen) {
            resetFormFromProps();
        }
    },
);

const handlePhoneInput = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const raw = target.value;
    const sanitized = raw.replace(/[^0-9+\-() ]+/g, '');

    if (raw !== sanitized) {
        target.value = sanitized;
        form.phone = sanitized;
        form.setError(
            'phone',
            'Nomor telepon hanya boleh berisi angka dan simbol +, -, (, ).',
        );
    } else {
        form.phone = sanitized;
        form.clearErrors('phone');
    }
};

const handleSubmit = () => {
    const payload = {
        ...form.data(),
        username: form.username.trim() || null,
        phone: form.phone.trim() || null,
        role_id: form.role_id ? Number(form.role_id) : null,
        division_id: form.division_id ? Number(form.division_id) : null,
    };

    if (isEditing.value && props.user) {
        form.transform(() => payload).put(`/users/${props.user.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                emit('update:open', false);
            },
            onError: (errors) => {
                const firstError =
                    Object.values(errors)[0] ||
                    'Gagal memperbarui pengguna. Periksa kembali isian formulir.';
                toast.error(firstError);
            },
        });
    } else {
        form.transform(() => payload).post('/users', {
            preserveScroll: true,
            onSuccess: () => {
                emit('update:open', false);
            },
            onError: (errors) => {
                const firstError =
                    Object.values(errors)[0] ||
                    'Gagal menambahkan pengguna. Periksa kembali isian formulir.';
                toast.error(firstError);
            },
        });
    }
};

const handleOpenChange = (value: boolean) => {
    if (!form.processing) {
        emit('update:open', value);
    }
};
</script>

<template>
    <Dialog :open="open" @update:open="handleOpenChange">
        <DialogContent class="max-h-[90svh] overflow-y-auto sm:max-w-xl">
            <DialogHeader class="space-y-1.5">
                <DialogTitle>
                    {{ isEditing ? 'Ubah pengguna' : 'Tambah pengguna' }}
                </DialogTitle>
                <DialogDescription>
                    {{
                        isEditing
                            ? 'Perbarui data akun. Kosongkan kata sandi jika tidak ingin mengubahnya.'
                            : 'Lengkapi data di bawah ini untuk membuat akun pengguna baru.'
                    }}
                </DialogDescription>
            </DialogHeader>

            <form class="space-y-4 pt-2" @submit.prevent="handleSubmit">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="grid gap-2">
                        <Label
                            for="user-name"
                            class="text-gray-700 dark:text-gray-300"
                        >
                            Nama lengkap
                        </Label>
                        <Input
                            id="user-name"
                            v-model="form.name"
                            type="text"
                            required
                            placeholder="Nama pengguna"
                        />
                        <InputError :message="form.errors.name" />
                    </div>

                    <div class="grid gap-2">
                        <Label
                            for="user-username"
                            class="text-gray-700 dark:text-gray-300"
                        >
                            Username (opsional)
                        </Label>
                        <Input
                            id="user-username"
                            v-model="form.username"
                            type="text"
                            placeholder="mis. budi_santoso"
                        />
                        <InputError :message="form.errors.username" />
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="grid gap-2">
                        <Label
                            for="user-email"
                            class="text-gray-700 dark:text-gray-300"
                        >
                            Alamat email
                        </Label>
                        <Input
                            id="user-email"
                            v-model="form.email"
                            type="email"
                            required
                            placeholder="email@example.com"
                        />
                        <InputError :message="form.errors.email" />
                    </div>

                    <div class="grid gap-2">
                        <Label
                            for="user-phone"
                            class="text-gray-700 dark:text-gray-300"
                        >
                            No. telepon (opsional)
                        </Label>
                        <Input
                            id="user-phone"
                            :model-value="form.phone"
                            type="tel"
                            inputmode="tel"
                            maxlength="20"
                            pattern="[0-9+\-() ]*"
                            placeholder="08xxxxxxxxxx"
                            @input="handlePhoneInput"
                        />
                        <InputError :message="form.errors.phone" />
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="grid gap-2">
                        <Label
                            for="user-role"
                            class="text-gray-700 dark:text-gray-300"
                        >
                            Peran
                        </Label>
                        <select
                            id="user-role"
                            v-model="form.role_id"
                            required
                            class="h-11 w-full rounded-lg border border-gray-300 bg-white px-3.5 text-sm text-gray-900 shadow-theme-xs transition-[color,box-shadow,border-color] outline-none focus-visible:border-brand-400 focus-visible:ring-3 focus-visible:ring-brand-500/15 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        >
                            <option value="" disabled>Pilih peran</option>
                            <option
                                v-for="role in roles"
                                :key="role.id"
                                :value="String(role.id)"
                            >
                                {{ getRoleLabel(role) }}
                            </option>
                        </select>
                        <InputError :message="form.errors.role_id" />
                    </div>

                    <div class="grid gap-2">
                        <Label
                            for="user-division"
                            class="text-gray-700 dark:text-gray-300"
                        >
                            Divisi (opsional)
                        </Label>
                        <select
                            id="user-division"
                            v-model="form.division_id"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-white px-3.5 text-sm text-gray-900 shadow-theme-xs transition-[color,box-shadow,border-color] outline-none focus-visible:border-brand-400 focus-visible:ring-3 focus-visible:ring-brand-500/15 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        >
                            <option value="">Tidak terikat divisi</option>
                            <option
                                v-for="division in divisions"
                                :key="division.id"
                                :value="String(division.id)"
                            >
                                {{ division.name }}
                            </option>
                        </select>
                        <InputError :message="form.errors.division_id" />
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="grid gap-2">
                        <Label
                            for="user-password"
                            class="text-gray-700 dark:text-gray-300"
                        >
                            {{
                                isEditing
                                    ? 'Kata sandi baru (opsional)'
                                    : 'Kata sandi'
                            }}
                        </Label>
                        <PasswordInput
                            id="user-password"
                            v-model="form.password"
                            :required="!isEditing"
                            autocomplete="new-password"
                            placeholder="Minimal 8 karakter"
                        />
                        <InputError :message="form.errors.password" />
                    </div>

                    <div class="grid gap-2">
                        <Label
                            for="user-password-confirmation"
                            class="text-gray-700 dark:text-gray-300"
                        >
                            Konfirmasi kata sandi
                        </Label>
                        <PasswordInput
                            id="user-password-confirmation"
                            v-model="form.password_confirmation"
                            :required="!isEditing || form.password.length > 0"
                            autocomplete="new-password"
                            placeholder="Ulangi kata sandi"
                        />
                        <InputError
                            :message="form.errors.password_confirmation"
                        />
                    </div>
                </div>

                <div class="pt-1">
                    <Label
                        for="user-active"
                        class="flex items-center gap-2.5 text-sm font-normal text-gray-700 dark:text-gray-300"
                    >
                        <Checkbox
                            id="user-active"
                            :model-value="form.is_active"
                            @update:model-value="
                                (val) => (form.is_active = Boolean(val))
                            "
                        />
                        <span>Akun aktif (dapat masuk ke sistem)</span>
                    </Label>
                    <InputError :message="form.errors.is_active" />
                </div>

                <DialogFooter class="gap-2 pt-3">
                    <Button
                        type="button"
                        variant="outline"
                        :disabled="form.processing"
                        @click="emit('update:open', false)"
                    >
                        Batal
                    </Button>
                    <Button type="submit" :disabled="form.processing">
                        <Spinner v-if="form.processing" />
                        {{ isEditing ? 'Simpan perubahan' : 'Simpan pengguna' }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
