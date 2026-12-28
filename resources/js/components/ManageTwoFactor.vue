<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { ShieldCheck } from '@lucide/vue';
import { onUnmounted, ref } from 'vue';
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

onUnmounted(() => clearTwoFactorAuthData());
</script>

<template>
    <section
        v-if="canManageTwoFactor"
        class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]"
    >
        <div
            class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 px-6 py-5 dark:border-gray-800"
        >
            <div>
                <h2
                    class="text-base font-semibold text-gray-900 dark:text-white"
                >
                    Two-factor authentication
                </h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    Add an extra verification step when signing in.
                </p>
            </div>
            <span
                :class="[
                    'inline-flex items-center rounded-md px-2.5 py-1 text-xs font-medium',
                    twoFactorEnabled
                        ? 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500'
                        : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
                ]"
            >
                {{ twoFactorEnabled ? 'Enabled' : 'Disabled' }}
            </span>
        </div>

        <div class="p-6">
            <div
                v-if="!twoFactorEnabled"
                class="flex flex-col items-start justify-start gap-4"
            >
                <p class="max-w-xl text-sm text-gray-600 dark:text-gray-400">
                    When enabled, you will be prompted for a pin from a
                    TOTP-compatible authenticator app on your phone during sign
                    in.
                </p>

                <div>
                    <Button v-if="hasSetupData" @click="showSetupModal = true">
                        <ShieldCheck aria-hidden="true" />
                        Continue setup
                    </Button>
                    <Form
                        v-else
                        v-bind="enable.form()"
                        @success="showSetupModal = true"
                        #default="{ processing }"
                    >
                        <Button type="submit" :disabled="processing">
                            Enable 2FA
                        </Button>
                    </Form>
                </div>
            </div>

            <div v-else class="flex flex-col items-start justify-start gap-4">
                <p class="max-w-xl text-sm text-gray-600 dark:text-gray-400">
                    You will be prompted for a pin from your authenticator app
                    during sign in.
                </p>

                <Form v-bind="disable.form()" #default="{ processing }">
                    <Button
                        variant="destructive"
                        type="submit"
                        :disabled="processing"
                    >
                        Disable 2FA
                    </Button>
                </Form>

                <TwoFactorRecoveryCodes />
            </div>
        </div>

        <TwoFactorSetupModal
            v-model:isOpen="showSetupModal"
            :requiresConfirmation="requiresConfirmation"
            :twoFactorEnabled="twoFactorEnabled"
        />
    </section>
</template>
