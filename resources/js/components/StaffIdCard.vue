<script setup lang="ts">
import type { StaffRow } from '@/lib/admin-types';
import { Check, Copy, X } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const props = defineProps<{
    show?: boolean;
    staff?: StaffRow | null;
}>();

defineEmits<{
    close: [];
}>();

const copied = ref(false);

const fullId = computed(() =>
    props.staff ? `STF-${props.staff.id.toString().padStart(6, '0')}` : '',
);

const copyId = async () => {
    if (!props.staff) {
        return;
    }

    await navigator.clipboard.writeText(fullId.value);
    copied.value = true;
    setTimeout(() => (copied.value = false), 2000);
};

const initials = computed(() => {
    if (!props.staff?.name) {
        return 'SL';
    }

    return props.staff.name
        .split(' ')
        .map((part) => part[0])
        .join('')
        .toUpperCase()
        .substring(0, 2);
});

const roleLabel = computed(() => {
    switch (props.staff?.role) {
        case 'super_admin':
            return 'Super Admin';
        case 'warehouse':
            return 'Gudang';
        case 'marketing':
            return 'Pemasaran';
        default:
            return 'Staf';
    }
});
</script>

<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition ease-in duration-150"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="show && staff"
                class="fixed inset-0 z-[9999] flex items-center justify-center overflow-y-auto p-4 sm:p-6"
                role="dialog"
                aria-modal="true"
                aria-labelledby="staff-card-name"
            >
                <div
                    class="fixed inset-0 bg-gray-900/60"
                    @click="$emit('close')"
                ></div>

                <div
                    class="relative w-full max-w-sm rounded-2xl border border-line bg-surface p-6 shadow-xl"
                >
                    <button
                        type="button"
                        class="absolute top-3 right-3 rounded-lg p-2 text-ink-soft transition-colors hover:bg-surface-warm hover:text-ink"
                        aria-label="Tutup kartu staf"
                        @click="$emit('close')"
                    >
                        <X class="h-5 w-5" />
                    </button>

                    <div class="flex items-center gap-2 text-brand-700">
                        <span class="text-sm font-semibold"
                            >SkinLab Beauty</span
                        >
                    </div>

                    <div class="mt-6 flex items-center gap-4">
                        <div class="relative shrink-0">
                            <div
                                class="flex h-16 w-16 items-center justify-center rounded-full bg-brand-50 text-xl font-semibold text-brand-700"
                            >
                                {{ initials }}
                            </div>
                            <span
                                v-if="staff.is_active"
                                class="absolute right-0.5 bottom-0.5 h-3.5 w-3.5 rounded-full border-2 border-surface bg-emerald-500"
                                aria-label="Aktif"
                            ></span>
                        </div>

                        <div class="min-w-0">
                            <h2
                                id="staff-card-name"
                                class="truncate text-lg font-semibold text-ink"
                            >
                                {{ staff.name }}
                            </h2>
                            <p class="truncate text-sm text-ink-soft">
                                {{ staff.email }}
                            </p>
                            <span
                                class="mt-2 inline-flex rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-semibold text-brand-700"
                            >
                                {{ roleLabel }}
                            </span>
                        </div>
                    </div>

                    <dl class="mt-6 space-y-3 border-t border-line pt-5">
                        <div class="flex items-center justify-between gap-3">
                            <dt
                                class="text-xs font-semibold tracking-wide text-ink-soft uppercase"
                            >
                                ID staf
                            </dt>
                            <dd class="font-mono text-sm text-ink tabular-nums">
                                {{ fullId }}
                            </dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt
                                class="text-xs font-semibold tracking-wide text-ink-soft uppercase"
                            >
                                Status
                            </dt>
                            <dd
                                class="text-sm font-medium"
                                :class="
                                    staff.is_active
                                        ? 'text-emerald-700'
                                        : 'text-ink-soft'
                                "
                            >
                                {{ staff.is_active ? 'Aktif' : 'Nonaktif' }}
                            </dd>
                        </div>
                    </dl>

                    <button
                        type="button"
                        class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-line px-4 py-2.5 text-sm font-semibold text-ink transition-colors hover:bg-surface-warm"
                        @click="copyId"
                    >
                        <component
                            :is="copied ? Check : Copy"
                            class="h-4 w-4"
                            aria-hidden="true"
                        />
                        {{ copied ? 'ID disalin' : 'Salin ID staf' }}
                    </button>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
