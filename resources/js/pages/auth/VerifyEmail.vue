<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { logout } from '@/routes';

defineOptions({
    layout: {
        title: 'Email verification',
        description:
            'Please verify your email address by clicking on the link we just emailed to you.',
    },
});

defineProps<{
    status?: string;
}>();
</script>

<template>
    <Head title="Email verification" />

    <div
        v-if="status === 'verification-link-sent'"
        role="status"
        class="mb-5 rounded-lg border border-success-100 bg-success-50 px-4 py-3 text-sm font-medium text-success-700 dark:border-success-500/20 dark:bg-success-500/10 dark:text-success-500"
    >
        A new verification link has been sent to the email address you provided
        during registration.
    </div>

    <Form
        action="/email/verification-notification"
        method="post"
        class="space-y-5"
        v-slot="{ processing }"
    >
        <Button size="lg" class="w-full" :disabled="processing">
            <Spinner v-if="processing" />
            Resend verification email
        </Button>

        <div class="text-center sm:text-left">
            <TextLink :href="logout()" as="button" class="text-sm">
                Log out
            </TextLink>
        </div>
    </Form>
</template>
