<script setup lang="ts">
import { usePasskeyRegister } from '@laravel/passkeys/vue';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

const emit = defineEmits<{
    success: [];
}>();

const getDefaultPasskeyName = () => {
    const ua = navigator.userAgent;

    const browser = [
        { pattern: /Edg|Edge/, name: 'Edge' },
        { pattern: /OPR|Opera|OPiOS/, name: 'Opera' },
        { pattern: /Firefox|FxiOS/, name: 'Firefox' },
        { pattern: /Chrome|CriOS/, name: 'Chrome' },
        { pattern: /Safari/, name: 'Safari' },
    ].find(({ pattern }) => pattern.test(ua))?.name;

    const os = [
        { pattern: /iPhone/, name: 'iPhone' },
        { pattern: /iPad|Macintosh(?=.*Mobile)/, name: 'iPad' },
        { pattern: /Android/, name: 'Android' },
        { pattern: /Mac/, name: 'Mac' },
        { pattern: /Windows/, name: 'Windows' },
    ].find(({ pattern }) => pattern.test(ua))?.name;

    return [browser, os].filter(Boolean).join(' on ') || '';
};

const name = ref(getDefaultPasskeyName());
const showForm = ref(false);

const { register, isLoading, error, isSupported } = usePasskeyRegister({
    onSuccess: () => {
        name.value = '';
        showForm.value = false;
        emit('success');
    },
});

const handleSubmit = async (event: Event) => {
    event.preventDefault();

    if (!name.value.trim()) {
        return;
    }

    await register(name.value);
};

const handleCancel = () => {
    showForm.value = false;
    name.value = '';
};
</script>

<template>
    <div v-if="!isSupported" class="text-sm text-gray-500 dark:text-gray-400">
        Passkey tidak didukung di peramban ini.
    </div>

    <Button v-else-if="!showForm" variant="outline" @click="showForm = true">
        Tambah passkey
    </Button>

    <form
        v-else
        @submit="handleSubmit"
        class="space-y-4 rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-gray-800 dark:bg-gray-900/50"
    >
        <div class="grid gap-2">
            <Label for="passkey-name" class="text-gray-700 dark:text-gray-300">
                Nama passkey
            </Label>
            <Input
                id="passkey-name"
                type="text"
                v-model="name"
                placeholder="Contoh: Ponsel kerja, Laptop"
                class="block w-full"
                v-focus
            />
            <p class="text-xs text-gray-500 dark:text-gray-400">
                Nama membantu Anda mengenali passkey ini nantinya.
            </p>
        </div>

        <InputError v-if="error" :message="error" />

        <div class="flex flex-wrap gap-2">
            <Button type="submit" :disabled="isLoading || !name.trim()">
                {{ isLoading ? 'Mendaftarkan...' : 'Daftarkan passkey' }}
            </Button>
            <Button type="button" variant="ghost" @click="handleCancel">
                Batal
            </Button>
        </div>
    </form>
</template>
