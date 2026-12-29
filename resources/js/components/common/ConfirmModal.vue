<script setup lang="ts">
import { computed, onBeforeUnmount, watch } from 'vue';
import { ref } from 'vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';

const props = withDefaults(
    defineProps<{
        open: boolean;
        title: string;
        description: string;
        confirmLabel?: string;
        cancelLabel?: string;
        variant?: 'destructive' | 'default';
        delaySeconds?: number;
        loading?: boolean;
    }>(),
    {
        confirmLabel: 'Konfirmasi',
        cancelLabel: 'Batal',
        variant: 'destructive',
        delaySeconds: 3,
        loading: false,
    },
);

const emit = defineEmits<{
    'update:open': [value: boolean];
    confirm: [];
    cancel: [];
}>();

const remainingSeconds = ref(0);
let timerId: ReturnType<typeof setInterval> | null = null;

const clearTimer = () => {
    if (timerId !== null) {
        clearInterval(timerId);
        timerId = null;
    }
};

const startCountdown = () => {
    clearTimer();
    const wait = props.variant === 'destructive' ? props.delaySeconds : 0;
    remainingSeconds.value = wait;

    if (wait <= 0) {
        return;
    }

    timerId = setInterval(() => {
        if (remainingSeconds.value <= 1) {
            remainingSeconds.value = 0;
            clearTimer();
        } else {
            remainingSeconds.value -= 1;
        }
    }, 1000);
};

watch(
    () => props.open,
    (isOpen) => {
        if (isOpen) {
            startCountdown();
        } else {
            clearTimer();
            remainingSeconds.value = 0;
        }
    },
    { immediate: true },
);

onBeforeUnmount(clearTimer);

const isConfirmDisabled = computed(
    () => props.loading || remainingSeconds.value > 0,
);

const buttonText = computed(() => {
    if (props.loading) {
        return 'Memproses...';
    }
    if (remainingSeconds.value > 0) {
        return `${props.confirmLabel} (${remainingSeconds.value})`;
    }
    return props.confirmLabel;
});

const handleOpenChange = (value: boolean) => {
    emit('update:open', value);
    if (!value) {
        emit('cancel');
    }
};

const handleCancel = () => {
    emit('update:open', false);
    emit('cancel');
};
</script>

<template>
    <Dialog :open="open" @update:open="handleOpenChange">
        <DialogContent>
            <DialogHeader class="space-y-2">
                <DialogTitle>{{ title }}</DialogTitle>
                <DialogDescription>{{ description }}</DialogDescription>
            </DialogHeader>

            <slot />

            <DialogFooter class="gap-2 pt-2">
                <Button
                    type="button"
                    variant="outline"
                    :disabled="loading"
                    @click="handleCancel"
                >
                    {{ cancelLabel }}
                </Button>
                <Button
                    type="button"
                    :variant="variant"
                    :disabled="isConfirmDisabled"
                    @click="emit('confirm')"
                >
                    {{ buttonText }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
