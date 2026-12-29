<script setup lang="ts">
import { Form, Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { toast } from 'vue-sonner';
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
import ComponentCard from '@/components/common/ComponentCard.vue';
import DeleteUser from '@/components/DeleteUser.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { edit } from '@/routes/profile';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Pengaturan profil',
                href: edit(),
            },
        ],
    },
});

const page = usePage();
const user = computed(() => page.props.auth.user);

const handleSuccess = () => {
    toast.success('Profil berhasil diperbarui.');
};

const handleError = () => {
    toast.error('Gagal memperbarui profil. Periksa kembali data Anda.');
};
</script>

<template>
    <Head title="Pengaturan profil" />

    <ComponentCard
        title="Informasi profil"
        description="Perbarui nama dan alamat email akun Anda."
    >
        <Form
            v-bind="ProfileController.update.form()"
            class="max-w-xl space-y-5"
            @success="handleSuccess"
            @error="handleError"
            v-slot="{ errors, processing }"
        >
            <div class="grid gap-2">
                <Label for="name" class="text-gray-700 dark:text-gray-300">
                    Nama
                </Label>
                <Input
                    id="name"
                    class="block w-full"
                    name="name"
                    :default-value="user.name"
                    required
                    autocomplete="name"
                    placeholder="Nama Anda"
                />
                <InputError :message="errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="email" class="text-gray-700 dark:text-gray-300">
                    Alamat email
                </Label>
                <Input
                    id="email"
                    type="email"
                    class="block w-full"
                    name="email"
                    :default-value="user.email"
                    required
                    autocomplete="username"
                    placeholder="email@example.com"
                />
                <InputError :message="errors.email" />
            </div>

            <div v-if="page.props.mustVerifyEmail && !user.email_verified_at">
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Alamat email Anda belum diverifikasi.
                    <Link
                        href="/email/verification-notification"
                        method="post"
                        as="button"
                        class="font-medium text-brand-600 underline underline-offset-4 hover:text-brand-700 dark:text-brand-400"
                    >
                        Kirim ulang email verifikasi.
                    </Link>
                </p>

                <div
                    v-if="page.props.status === 'verification-link-sent'"
                    role="status"
                    class="mt-3 rounded-lg border border-success-100 bg-success-50 px-3.5 py-2.5 text-sm font-medium text-success-700 dark:border-success-500/20 dark:bg-success-500/10 dark:text-success-500"
                >
                    Tautan verifikasi baru telah dikirim ke alamat email Anda.
                </div>
            </div>

            <div class="flex items-center gap-4 pt-1">
                <Button
                    :disabled="processing"
                    data-test="update-profile-button"
                >
                    Simpan perubahan
                </Button>
            </div>
        </Form>
    </ComponentCard>

    <DeleteUser />
</template>
