<script setup lang="ts">
import { Form, Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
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
                title: 'Profile settings',
                href: edit(),
            },
        ],
    },
});

const page = usePage();
const user = computed(() => page.props.auth.user);
</script>

<template>
    <Head title="Profile settings" />

    <h1 class="sr-only">Profile settings</h1>

    <section
        class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]"
    >
        <div class="border-b border-gray-100 px-6 py-5 dark:border-gray-800">
            <h2 class="text-base font-semibold text-gray-900 dark:text-white">
                Profile information
            </h2>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Update your name and email address.
            </p>
        </div>

        <Form
            v-bind="ProfileController.update.form()"
            class="max-w-xl space-y-5 p-6"
            v-slot="{ errors, processing }"
        >
            <div class="grid gap-2">
                <Label for="name" class="text-gray-700 dark:text-gray-300">
                    Name
                </Label>
                <Input
                    id="name"
                    class="block w-full"
                    name="name"
                    :default-value="user.name"
                    required
                    autocomplete="name"
                    placeholder="Your name"
                />
                <InputError :message="errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="email" class="text-gray-700 dark:text-gray-300">
                    Email address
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
                    Your email address is unverified.
                    <Link
                        href="/email/verification-notification"
                        method="post"
                        as="button"
                        class="font-medium text-brand-600 underline underline-offset-4 hover:text-brand-700 dark:text-brand-400"
                    >
                        Click here to re-send the verification email.
                    </Link>
                </p>

                <div
                    v-if="page.props.status === 'verification-link-sent'"
                    role="status"
                    class="mt-3 rounded-lg border border-success-100 bg-success-50 px-3.5 py-2.5 text-sm font-medium text-success-700 dark:border-success-500/20 dark:bg-success-500/10 dark:text-success-500"
                >
                    A new verification link has been sent to your email address.
                </div>
            </div>

            <div class="flex items-center gap-4 pt-1">
                <Button
                    :disabled="processing"
                    data-test="update-profile-button"
                >
                    Save changes
                </Button>
            </div>
        </Form>
    </section>

    <DeleteUser />
</template>
