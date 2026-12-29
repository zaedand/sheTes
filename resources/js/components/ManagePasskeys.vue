<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { KeyRound } from '@lucide/vue';
import { toast } from 'vue-sonner';
import { destroy } from '@/actions/Laravel/Passkeys/Http/Controllers/PasskeyRegistrationController';
import ComponentCard from '@/components/common/ComponentCard.vue';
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

const handleDelete = (id: number, onDone: () => void) => {
    router.delete(destroy.url(id), {
        preserveScroll: true,
        onSuccess: () => {
            toast.success('Passkey berhasil dihapus.');
            onDone();
        },
        onError: () => {
            toast.error('Gagal menghapus passkey.');
            onDone();
        },
    });
};

const handleRegisterSuccess = () => {
    toast.success('Passkey berhasil didaftarkan.');
    router.reload();
};
</script>

<template>
    <ComponentCard
        v-if="canManagePasskeys"
        title="Passkey"
        description="Kelola passkey yang terdaftar untuk masuk tanpa kata sandi."
    >
        <div class="space-y-5">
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
                        Belum ada passkey terdaftar
                    </p>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Tambahkan passkey di bawah ini untuk masuk tanpa
                        mengetik kata sandi.
                    </p>
                </div>
            </div>

            <PasskeyRegister @success="handleRegisterSuccess" />
        </div>
    </ComponentCard>
</template>
