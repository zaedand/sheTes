<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { AlertCircle } from '@lucide/vue';
import { toast } from 'vue-sonner';
import InputError from '@/components/InputError.vue';
import PasskeyVerify from '@/components/PasskeyVerify.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { store } from '@/routes/login';
import { request } from '@/routes/password';

defineOptions({
    layout: {
        title: 'Masuk ke akun Anda',
        description: 'Masukkan email dan kata sandi Anda untuk melanjutkan.',
    },
});

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();

const handleLoginError = (errors: Record<string, string>) => {
    const firstMessage =
        errors.email ||
        errors.password ||
        Object.values(errors)[0] ||
        'Gagal masuk. Periksa kembali email dan kata sandi Anda.';

    toast.error(firstMessage);
};
</script>

<template>
    <Head title="Masuk" />

    <div
        v-if="status"
        role="status"
        class="mb-5 rounded-lg border border-success-100 bg-success-50 px-4 py-3 text-sm font-medium text-success-700 dark:border-success-500/20 dark:bg-success-500/10 dark:text-success-500"
    >
        {{ status }}
    </div>

    <PasskeyVerify
        label="Masuk dengan passkey"
        loading-label="Memverifikasi..."
        separator="Atau masuk dengan email"
    />

    <Form
        v-bind="store.form()"
        :reset-on-success="['password']"
        @error="handleLoginError"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-5"
    >
        <div
            v-if="errors.email || errors.password"
            role="alert"
            class="border-error-200 dark:text-error-400 flex items-start gap-2.5 rounded-lg border bg-error-50 px-4 py-3 text-sm text-error-700 dark:border-error-500/30 dark:bg-error-500/10"
        >
            <AlertCircle class="mt-0.5 size-4 shrink-0" aria-hidden="true" />
            <span>{{ errors.email || errors.password }}</span>
        </div>

        <div class="grid gap-5">
            <div class="grid gap-2">
                <Label for="email" class="text-gray-700 dark:text-gray-300">
                    Alamat email
                </Label>
                <Input
                    id="email"
                    type="email"
                    name="email"
                    required
                    v-focus
                    :tabindex="1"
                    autocomplete="email"
                    placeholder="email@example.com"
                />
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-2">
                <div class="flex items-center justify-between gap-2">
                    <Label
                        for="password"
                        class="text-gray-700 dark:text-gray-300"
                    >
                        Kata sandi
                    </Label>
                    <TextLink
                        v-if="canResetPassword"
                        :href="request()"
                        class="text-sm"
                        :tabindex="5"
                    >
                        Lupa kata sandi?
                    </TextLink>
                </div>
                <PasswordInput
                    id="password"
                    name="password"
                    required
                    :tabindex="2"
                    autocomplete="current-password"
                    placeholder="Masukkan kata sandi"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="flex items-center justify-between">
                <Label
                    for="remember"
                    class="flex items-center gap-2.5 text-sm font-normal text-gray-700 dark:text-gray-300"
                >
                    <Checkbox id="remember" name="remember" :tabindex="3" />
                    <span>Ingat saya</span>
                </Label>
            </div>

            <Button
                type="submit"
                size="lg"
                class="mt-2 w-full"
                :tabindex="4"
                :disabled="processing"
                data-test="login-button"
            >
                <Spinner v-if="processing" />
                Masuk
            </Button>
        </div>

        <p
            class="text-center text-sm text-gray-500 sm:text-left dark:text-gray-400"
        >
            Belum punya akun? Hubungi Super Admin untuk pembuatan akun baru.
        </p>
    </Form>
</template>
