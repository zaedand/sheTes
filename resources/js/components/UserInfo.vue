<script setup lang="ts">
import { computed } from 'vue';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { useInitials } from '@/composables/useInitials';
import { getRoleLabel } from '@/lib/roles';
import type { User } from '@/types';

type Props = {
    user: User;
    showEmail?: boolean;
    showRole?: boolean;
};

const props = withDefaults(defineProps<Props>(), {
    showEmail: false,
    showRole: false,
});

const { getInitials } = useInitials();

const showAvatar = computed(() =>
    Boolean(props.user.avatar && props.user.avatar !== ''),
);
</script>

<template>
    <Avatar
        class="size-10 overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700"
    >
        <AvatarImage v-if="showAvatar" :src="user.avatar!" :alt="user.name" />
        <AvatarFallback
            class="rounded-lg bg-brand-50 text-xs font-semibold text-brand-700 dark:bg-brand-500/20 dark:text-brand-300"
        >
            {{ getInitials(user.name) }}
        </AvatarFallback>
    </Avatar>

    <div class="grid flex-1 text-left leading-tight">
        <span
            class="truncate text-sm font-medium text-gray-800 dark:text-white/90"
        >
            {{ user.name }}
        </span>
        <span
            v-if="showEmail"
            class="mt-0.5 truncate text-xs text-gray-500 dark:text-gray-400"
        >
            {{ user.email }}
        </span>
        <span
            v-if="showRole && user.role?.name"
            class="mt-1 inline-flex w-fit items-center rounded-md bg-brand-50 px-2 py-0.5 text-[11px] font-medium text-brand-700 dark:bg-brand-500/15 dark:text-brand-300"
        >
            {{ getRoleLabel(user.role.name, { short: true }) }}
        </span>
    </div>
</template>
