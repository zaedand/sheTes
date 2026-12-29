<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ref, useTemplateRef } from 'vue';
import { toast } from 'vue-sonner';
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
import ComponentCard from '@/components/common/ComponentCard.vue';
import ConfirmModal from '@/components/common/ConfirmModal.vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';

const isOpen = ref(false);
const passwordInput = useTemplateRef('passwordInput');

const form = useForm({
    password: '',
});

const handleOpen = () => {
    form.clearErrors();
    form.reset();
    isOpen.value = true;
};

const handleConfirmDelete = () => {
    form.submit(ProfileController.destroy(), {
        preserveScroll: true,
        onSuccess: () => {
            isOpen.value = false;
            toast.success('Akun berhasil dihapus.');
        },
        onError: () => {
            passwordInput.value?.focus();
            toast.error('Gagal menghapus akun. Periksa kata sandi Anda.');
        },
    });
};

const handleCancel = () => {
    form.clearErrors();
    form.reset();
};
</script>

<template>
    <ComponentCard
        title="Hapus akun"
        description="Hapus akun beserta data terkait dari aplikasi ini."
        class="border-error-200 dark:border-error-500/25"
    >
        <div
            class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
        >
            <div class="space-y-1">
                <p
                    class="dark:text-error-400 text-sm font-medium text-error-700"
                >
                    Peringatan
                </p>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Tindakan ini memerlukan konfirmasi kata sandi dan tidak
                    dapat dibatalkan dari sisi pengguna.
                </p>
            </div>

            <Button
                variant="destructive"
                class="shrink-0"
                data-test="delete-user-button"
                @click="handleOpen"
            >
                Hapus akun
            </Button>
        </div>

        <ConfirmModal
            v-model:open="isOpen"
            title="Hapus akun Anda?"
            description="Masukkan kata sandi Anda untuk mengonfirmasi penghapusan akun. Tombol konfirmasi akan aktif setelah 3 detik."
            confirm-label="Hapus akun"
            cancel-label="Batal"
            variant="destructive"
            :delay-seconds="3"
            :loading="form.processing"
            @confirm="handleConfirmDelete"
            @cancel="handleCancel"
        >
            <div class="grid gap-2 pt-2">
                <Label
                    for="delete_account_password"
                    class="text-gray-700 dark:text-gray-300"
                >
                    Kata sandi
                </Label>
                <PasswordInput
                    id="delete_account_password"
                    ref="passwordInput"
                    v-model="form.password"
                    name="password"
                    placeholder="Masukkan kata sandi"
                    autocomplete="current-password"
                />
                <InputError :message="form.errors.password" />
            </div>
        </ConfirmModal>
    </ComponentCard>
</template>
