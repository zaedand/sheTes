<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { ShieldCheck } from '@lucide/vue';
import { onUnmounted, ref } from 'vue';
import { toast } from 'vue-sonner';
import ComponentCard from '@/components/common/ComponentCard.vue';
import TwoFactorRecoveryCodes from '@/components/TwoFactorRecoveryCodes.vue';
import TwoFactorSetupModal from '@/components/TwoFactorSetupModal.vue';
import { Button } from '@/components/ui/button';
import { useTwoFactorAuth } from '@/composables/useTwoFactorAuth';
import { disable, enable } from '@/routes/two-factor';

export type Props = {
    canManageTwoFactor?: boolean;
    requiresConfirmation?: boolean;
    twoFactorEnabled?: boolean;
};

withDefaults(defineProps<Props>(), {
    canManageTwoFactor: false,
    requiresConfirmation: false,
    twoFactorEnabled: false,
});

const { hasSetupData, clearTwoFactorAuthData } = useTwoFactorAuth();
const showSetupModal = ref<boolean>(false);

const handleDisabled = () => {
    toast.success('Autentikasi dua faktor dinonaktifkan.');
};

onUnmounted(() => clearTwoFactorAuthData());
</script>

<template>
    <ComponentCard
        v-if="canManageTwoFactor"
        title="Autentikasi dua faktor"
        description="Tambahkan langkah verifikasi tambahan saat masuk ke akun."
    >
        <template #actions>
            <span
                :class="[
                    'inline-flex items-center rounded-md px-2.5 py-1 text-xs font-medium',
                    twoFactorEnabled
                        ? 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500'
                        : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
                ]"
            >
                {{ twoFactorEnabled ? 'Aktif' : 'Nonaktif' }}
            </span>
        </template>

        <div
            v-if="!twoFactorEnabled"
            class="flex flex-col items-start justify-start gap-4"
        >
            <p class="max-w-xl text-sm text-gray-600 dark:text-gray-400">
                Saat diaktifkan, Anda akan diminta memasukkan kode pin dari
                aplikasi autentikator di ponsel saat proses masuk.
            </p>

            <div>
                <Button v-if="hasSetupData" @click="showSetupModal = true">
                    <ShieldCheck aria-hidden="true" />
                    Lanjutkan penyiapan
                </Button>
                <Form
                    v-else
                    v-bind="enable.form()"
                    @success="showSetupModal = true"
                    #default="{ processing }"
                >
                    <Button type="submit" :disabled="processing">
                        Aktifkan 2FA
                    </Button>
                </Form>
            </div>
        </div>

        <div v-else class="flex flex-col items-start justify-start gap-4">
            <p class="max-w-xl text-sm text-gray-600 dark:text-gray-400">
                Anda akan diminta memasukkan kode pin dari aplikasi autentikator
                saat proses masuk.
            </p>

            <Form
                v-bind="disable.form()"
                @success="handleDisabled"
                #default="{ processing }"
            >
                <Button
                    variant="destructive"
                    type="submit"
                    :disabled="processing"
                >
                    Nonaktifkan 2FA
                </Button>
            </Form>

            <TwoFactorRecoveryCodes />
        </div>

        <TwoFactorSetupModal
            v-model:isOpen="showSetupModal"
            :requiresConfirmation="requiresConfirmation"
            :twoFactorEnabled="twoFactorEnabled"
        />
    </ComponentCard>
</template>
