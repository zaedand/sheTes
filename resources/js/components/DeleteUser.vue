<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { useTemplateRef } from 'vue';
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Label } from '@/components/ui/label';

const passwordInput = useTemplateRef('passwordInput');
</script>

<template>
    <section
        class="border-error-200 rounded-2xl border bg-white dark:border-error-500/25 dark:bg-white/[0.03]"
    >
        <div
            class="border-b border-error-100 px-6 py-5 dark:border-error-500/20"
        >
            <h2 class="text-base font-semibold text-gray-900 dark:text-white">
                Delete account
            </h2>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Permanently remove your account and all associated data.
            </p>
        </div>

        <div
            class="flex flex-col gap-4 p-6 sm:flex-row sm:items-center sm:justify-between"
        >
            <div class="space-y-1">
                <p
                    class="dark:text-error-400 text-sm font-medium text-error-700"
                >
                    Warning
                </p>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    This action cannot be undone. Please make sure you no longer
                    need this account before continuing.
                </p>
            </div>

            <Dialog>
                <DialogTrigger as-child>
                    <Button
                        variant="destructive"
                        class="shrink-0"
                        data-test="delete-user-button"
                    >
                        Delete account
                    </Button>
                </DialogTrigger>
                <DialogContent>
                    <Form
                        v-bind="ProfileController.destroy.form()"
                        reset-on-success
                        @error="() => passwordInput?.focus()"
                        :options="{
                            preserveScroll: true,
                        }"
                        class="space-y-6"
                        v-slot="{ errors, processing, reset, clearErrors }"
                    >
                        <DialogHeader class="space-y-2">
                            <DialogTitle>
                                Are you sure you want to delete your account?
                            </DialogTitle>
                            <DialogDescription>
                                Once your account is deleted, all of its
                                resources and data will also be permanently
                                deleted. Enter your password to confirm.
                            </DialogDescription>
                        </DialogHeader>

                        <div class="grid gap-2">
                            <Label for="delete_account_password"
                                >Password</Label
                            >
                            <PasswordInput
                                id="delete_account_password"
                                name="password"
                                ref="passwordInput"
                                placeholder="Enter your password"
                            />
                            <InputError :message="errors.password" />
                        </div>

                        <DialogFooter class="gap-2">
                            <DialogClose as-child>
                                <Button
                                    type="button"
                                    variant="outline"
                                    @click="
                                        () => {
                                            clearErrors();
                                            reset();
                                        }
                                    "
                                >
                                    Cancel
                                </Button>
                            </DialogClose>

                            <Button
                                type="submit"
                                variant="destructive"
                                :disabled="processing"
                                data-test="confirm-delete-user-button"
                            >
                                Delete account
                            </Button>
                        </DialogFooter>
                    </Form>
                </DialogContent>
            </Dialog>
        </div>
    </section>
</template>
