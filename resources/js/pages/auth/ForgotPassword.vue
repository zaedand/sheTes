<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { login } from '@/routes';
import { email } from '@/routes/password';

defineOptions({
    layout: {
        title: 'Lupa kata sandi',
        description:
            'Masukkan email Anda untuk menerima tautan reset kata sandi.',
    },
});

defineProps<{
    status?: string;
}>();
</script>

<template>
    <Head title="Lupa kata sandi" />

    <div
        v-if="status"
        role="status"
        class="mb-5 rounded-lg border border-success-100 bg-success-50 px-4 py-3 text-sm font-medium text-success-700 dark:border-success-500/20 dark:bg-success-500/10 dark:text-success-500"
    >
        {{ status }}
    </div>

    <div class="space-y-6">
        <Form v-bind="email.form()" v-slot="{ errors, processing }">
            <div class="grid gap-2">
                <Label for="email" class="text-gray-700 dark:text-gray-300">
                    Alamat email
                </Label>
                <Input
                    id="email"
                    type="email"
                    name="email"
                    autocomplete="off"
                    v-focus
                    placeholder="email@example.com"
                />
                <InputError :message="errors.email" />
            </div>

            <div class="mt-6 flex items-center justify-start">
                <Button
                    size="lg"
                    class="w-full"
                    :disabled="processing"
                    data-test="email-password-reset-link-button"
                >
                    <Spinner v-if="processing" />
                    Kirim tautan reset kata sandi
                </Button>
            </div>
        </Form>

        <p
            class="text-center text-sm text-gray-600 sm:text-left dark:text-gray-400"
        >
            Ingat kata sandi Anda?
            <TextLink :href="login()">Masuk</TextLink>
        </p>
    </div>
</template>
