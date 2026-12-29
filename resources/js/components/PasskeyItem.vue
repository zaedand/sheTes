<script setup lang="ts">
import { KeyRound, Trash2 } from '@lucide/vue';
import { ref } from 'vue';
import ConfirmModal from '@/components/common/ConfirmModal.vue';
import { Button } from '@/components/ui/button';
import type { Passkey } from '@/types/auth';

const props = defineProps<{
    passkey: Passkey;
}>();

const emit = defineEmits<{
    remove: [id: number, onDone: () => void];
}>();

const isOpen = ref(false);
const isDeleting = ref(false);

const handleDelete = () => {
    isDeleting.value = true;
    emit('remove', props.passkey.id, () => {
        isDeleting.value = false;
        isOpen.value = false;
    });
};
</script>

<template>
    <div
        class="flex items-center justify-between gap-4 py-4 first:pt-0 last:pb-0"
    >
        <div class="flex min-w-0 items-center gap-3.5">
            <div
                class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-400"
            >
                <KeyRound class="size-5" aria-hidden="true" />
            </div>
            <div class="min-w-0 space-y-0.5">
                <div class="flex flex-wrap items-center gap-2">
                    <p
                        class="truncate text-sm font-medium text-gray-800 dark:text-white/90"
                    >
                        {{ passkey.name }}
                    </p>
                    <span
                        v-if="passkey.authenticator"
                        class="inline-flex items-center rounded-md bg-gray-100 px-2 py-0.5 text-[11px] font-medium text-gray-600 uppercase dark:bg-gray-800 dark:text-gray-300"
                    >
                        {{ passkey.authenticator }}
                    </span>
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Ditambahkan {{ passkey.created_at_diff }}
                    <template v-if="passkey.last_used_at_diff">
                        <span class="mx-1.5 text-gray-300 dark:text-gray-600"
                            >/</span
                        >
                        Terakhir dipakai {{ passkey.last_used_at_diff }}
                    </template>
                </p>
            </div>
        </div>

        <Button
            variant="ghost"
            size="icon"
            class="dark:text-error-400 shrink-0 text-error-600 hover:bg-error-50 hover:text-error-700 dark:hover:bg-error-500/10"
            :aria-label="`Hapus passkey ${passkey.name}`"
            @click="isOpen = true"
        >
            <Trash2 class="size-4" aria-hidden="true" />
        </Button>

        <ConfirmModal
            v-model:open="isOpen"
            title="Hapus passkey?"
            :description="`Passkey '${passkey.name}' akan dihapus dan tidak dapat digunakan lagi untuk masuk.`"
            confirm-label="Hapus passkey"
            cancel-label="Batal"
            variant="destructive"
            :delay-seconds="3"
            :loading="isDeleting"
            @confirm="handleDelete"
        />
    </div>
</template>
