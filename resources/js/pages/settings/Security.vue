<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';
import SecurityController from '@/actions/App/Http/Controllers/Settings/SecurityController';
import ComponentCard from '@/components/common/ComponentCard.vue';
import InputError from '@/components/InputError.vue';
import type { Props as ManagePasskeysProps } from '@/components/ManagePasskeys.vue';
import ManagePasskeys from '@/components/ManagePasskeys.vue';
import type { Props as ManageTwoFactorProps } from '@/components/ManageTwoFactor.vue';
import ManageTwoFactor from '@/components/ManageTwoFactor.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { edit } from '@/routes/security';

// oxfmt-ignore
type Props = {
    passwordRules: string;
} & ManagePasskeysProps &
    ManageTwoFactorProps;

const props = defineProps<Props>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Pengaturan keamanan',
                href: edit(),
            },
        ],
    },
});

const handlePasswordSuccess = () => {
    toast.success('Kata sandi berhasil diperbarui.');
};

const handlePasswordError = () => {
    toast.error('Gagal memperbarui kata sandi. Periksa kembali isian Anda.');
};
</script>

<template>
    <Head title="Pengaturan keamanan" />

    <ComponentCard
        title="Ubah kata sandi"
        description="Gunakan kata sandi yang panjang dan unik untuk menjaga keamanan akun Anda."
    >
        <Form
            v-bind="SecurityController.update.form()"
            :options="{
                preserveScroll: true,
            }"
            reset-on-success
            :reset-on-error="[
                'password',
                'password_confirmation',
                'current_password',
            ]"
            class="max-w-xl space-y-5"
            @success="handlePasswordSuccess"
            @error="handlePasswordError"
            v-slot="{ errors, processing }"
        >
            <div class="grid gap-2">
                <Label
                    for="current_password"
                    class="text-gray-700 dark:text-gray-300"
                >
                    Kata sandi saat ini
                </Label>
                <PasswordInput
                    id="current_password"
                    name="current_password"
                    class="block w-full"
                    autocomplete="current-password"
                    placeholder="Kata sandi saat ini"
                />
                <InputError :message="errors.current_password" />
            </div>

            <div class="grid gap-2">
                <Label for="password" class="text-gray-700 dark:text-gray-300">
                    Kata sandi baru
                </Label>
                <PasswordInput
                    id="password"
                    name="password"
                    class="block w-full"
                    autocomplete="new-password"
                    placeholder="Kata sandi baru"
                    :passwordrules="props.passwordRules"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="grid gap-2">
                <Label
                    for="password_confirmation"
                    class="text-gray-700 dark:text-gray-300"
                >
                    Konfirmasi kata sandi
                </Label>
                <PasswordInput
                    id="password_confirmation"
                    name="password_confirmation"
                    class="block w-full"
                    autocomplete="new-password"
                    placeholder="Ulangi kata sandi baru"
                    :passwordrules="props.passwordRules"
                />
                <InputError :message="errors.password_confirmation" />
            </div>

            <div class="flex items-center gap-4 pt-1">
                <Button
                    :disabled="processing"
                    data-test="update-password-button"
                >
                    Simpan kata sandi
                </Button>
            </div>
        </Form>
    </ComponentCard>

    <ManageTwoFactor
        :canManageTwoFactor="canManageTwoFactor"
        :requiresConfirmation="requiresConfirmation"
        :twoFactorEnabled="twoFactorEnabled"
    />

    <ManagePasskeys
        :canManagePasskeys="canManagePasskeys"
        :passkeys="passkeys"
    />
</template>
