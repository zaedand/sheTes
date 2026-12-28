<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { KeyRound } from '@lucide/vue';
import { destroy } from '@/actions/Laravel/Passkeys/Http/Controllers/PasskeyRegistrationController';
import PasskeyItem from '@/components/PasskeyItem.vue';
import PasskeyRegister from '@/components/PasskeyRegister.vue';
import type { Passkey } from '@/types/auth';

export type Props = {
    canManagePasskeys?: boolean;
    passkeys?: Passkey[];
};

withDefaults(defineProps<Props>(), {
    canManagePasskeys: false,
    passkeys: () => [],
});

const handleDelete = (id: number, onError: () => void) => {
    router.delete(destroy.url(id), {
        preserveScroll: true,
        onError,
    });
};

const handleRegisterSuccess = () => {
    router.reload();
};
</script>

<template>
    <section
        v-if="canManagePasskeys"
        class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]"
    >
        <div class="border-b border-gray-100 px-6 py-5 dark:border-gray-800">
            <h2 class="text-base font-semibold text-gray-900 dark:text-white">
                Passkeys
            </h2>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Manage passkeys registered for passwordless sign-in.
            </p>
        </div>

        <div class="space-y-5 p-6">
            <div class="divide-y divide-gray-100 dark:divide-gray-800">
                <template v-if="passkeys.length">
                    <PasskeyItem
                        v-for="passkey in passkeys"
                        :key="passkey.id"
                        :passkey="passkey"
                        @remove="handleDelete"
                    />
                </template>

                <div v-else class="py-6 text-center">
                    <div
                        class="mx-auto mb-3 flex size-12 items-center justify-center rounded-xl bg-gray-100 dark:bg-gray-800"
                    >
                        <KeyRound
                            class="size-6 text-gray-500 dark:text-gray-400"
                            aria-hidden="true"
                        />
                    </div>
                    <p
                        class="text-sm font-medium text-gray-900 dark:text-white"
                    >
                        No passkeys registered yet
                    </p>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Add a passkey below to sign in without typing your
                        password.
                    </p>
                </div>
            </div>

            <PasskeyRegister @success="handleRegisterSuccess" />
        </div>
    </section>
</template>
