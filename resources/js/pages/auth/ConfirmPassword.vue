<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import {
    index as confirmOptions,
    store as confirmStore,
} from '@/actions/Laravel/Passkeys/Http/Controllers/PasskeyConfirmationController';
import InputError from '@/components/InputError.vue';
import PasskeyVerify from '@/components/PasskeyVerify.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { store } from '@/routes/password/confirm';

defineOptions({
    layout: {
        title: 'Konfirmasi kata sandi',
        description:
            'Ini adalah area aman aplikasi. Konfirmasi kata sandi Anda sebelum melanjutkan.',
    },
});
</script>

<template>
    <Head title="Konfirmasi kata sandi" />

    <PasskeyVerify
        :routes="{
            options: confirmOptions(),
            submit: confirmStore(),
        }"
        label="Konfirmasi dengan passkey"
        loading-label="Mengonfirmasi..."
        separator="Atau konfirmasi dengan kata sandi"
    />

    <Form
        v-bind="store.form()"
        reset-on-success
        v-slot="{ errors, processing }"
    >
        <div class="space-y-5">
            <div class="grid gap-2">
                <Label
                    htmlFor="password"
                    class="text-gray-700 dark:text-gray-300"
                >
                    Kata sandi
                </Label>
                <PasswordInput
                    id="password"
                    name="password"
                    class="block w-full"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan kata sandi"
                    autofocus
                />
                <InputError :message="errors.password" />
            </div>

            <div class="flex items-center">
                <Button
                    size="lg"
                    class="w-full"
                    :disabled="processing"
                    data-test="confirm-password-button"
                >
                    <Spinner v-if="processing" />
                    Konfirmasi kata sandi
                </Button>
            </div>
        </div>
    </Form>
</template>
