<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { ExternalLink, Menu } from 'lucide-vue-next';
import { computed } from 'vue';

const emit = defineEmits<{ toggleSidebar: [] }>();

const user = computed(
    () =>
        (
            usePage().props.auth as
                | { user?: { name: string; role?: string } | null }
                | undefined
        )?.user ?? { name: '', role: undefined },
);

const roleLabels: Record<string, string> = {
    super_admin: 'Super Admin',
    warehouse: 'Gudang',
    marketing: 'Pemasaran',
};

const roleLabel = computed(() => {
    if (!user.value.role) return '';
    return roleLabels[user.value.role] ?? user.value.role;
});

const greeting = computed(() => {
    const hours = new Date().getHours();
    if (hours < 11) return 'Selamat pagi';
    if (hours < 15) return 'Selamat siang';
    if (hours < 19) return 'Selamat sore';
    return 'Selamat malam';
});

const firstName = computed(() => user.value.name.split(' ')[0] ?? '');
</script>

<template>
    <header
        class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-line bg-surface px-4 sm:px-6 lg:px-8"
    >
        <div class="flex min-w-0 items-center gap-3">
            <button
                type="button"
                class="-ml-1 inline-flex h-11 w-11 items-center justify-center rounded-xl text-ink-soft transition-colors hover:bg-brand-50 hover:text-brand-700 lg:hidden"
                aria-label="Buka menu navigasi"
                @click="emit('toggleSidebar')"
            >
                <Menu class="h-5 w-5" />
            </button>

            <div class="min-w-0">
                <h1
                    class="truncate text-base font-semibold text-ink sm:text-lg"
                >
                    {{ greeting }}, {{ firstName }}
                </h1>
                <p class="hidden truncate text-xs text-ink-soft sm:block">
                    Ringkasan aktivitas toko hari ini.
                </p>
            </div>
        </div>

        <div class="flex shrink-0 items-center gap-3 sm:gap-4">
            <a
                href="/"
                target="_blank"
                rel="noopener"
                class="hidden items-center gap-1.5 text-xs font-medium text-ink-soft transition-colors hover:text-brand-700 md:flex"
            >
                <ExternalLink class="h-4 w-4" />
                Lihat Toko
            </a>

            <div class="hidden h-8 w-px bg-line md:block"></div>

            <div class="flex items-center gap-2.5">
                <div class="hidden text-right sm:block">
                    <p
                        class="max-w-[12rem] truncate text-sm font-semibold text-ink"
                    >
                        {{ user.name }}
                    </p>
                    <p
                        v-if="roleLabel"
                        class="text-xs font-medium text-brand-700"
                    >
                        {{ roleLabel }}
                    </p>
                </div>
                <div
                    class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-600 text-sm font-semibold text-white"
                    aria-hidden="true"
                >
                    {{ user.name.charAt(0) }}
                </div>
            </div>
        </div>
    </header>
</template>
