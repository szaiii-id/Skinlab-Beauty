<script setup lang="ts">
import PaginationLinks from '@/components/Admin/PaginationLinks.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { ContactMessageRow } from '@/lib/admin-types';
import type { Paginator } from '@/lib/catalog-types';
import { formatDateTime } from '@/lib/format';
import { Head, Link, router } from '@inertiajs/vue3';
import { Mail, Search } from 'lucide-vue-next';
import { ref } from 'vue';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    messages: Paginator<ContactMessageRow>;
    filters: { status: string; search: string };
    counts: { new: number; read: number; replied: number };
}>();

const search = ref(props.filters.search);

const tabs = [
    { id: 'all', label: 'Semua' },
    { id: 'new', label: 'Baru', count: props.counts.new },
    { id: 'read', label: 'Sudah dibaca', count: props.counts.read },
    { id: 'replied', label: 'Sudah dibalas', count: props.counts.replied },
];

const STATUS_LABELS: Record<string, string> = {
    new: 'Baru',
    read: 'Sudah dibaca',
    replied: 'Sudah dibalas',
};

const STATUS_CLASSES: Record<string, string> = {
    new: 'bg-amber-100 text-amber-800 border-amber-200',
    read: 'bg-brand-100 text-brand-800 border-brand-200',
    replied: 'bg-emerald-100 text-emerald-800 border-emerald-200',
};

function visit(status: string, query: string) {
    router.get(
        route('admin.messages.index'),
        { status, search: query || undefined },
        { preserveState: true, preserveScroll: true },
    );
}

function submitSearch() {
    visit(props.filters.status, search.value);
}
</script>

<template>
    <Head title="Kotak Masuk — SkinLab Beauty" />

    <div class="space-y-6">
        <div>
            <h2 class="text-2xl font-semibold tracking-tight text-ink">
                Kotak Masuk
            </h2>
            <p class="mt-1 text-sm text-ink-soft">
                Pesan dari halaman Hubungi Kami. Balas lewat email pengirim,
                lalu tandai sudah dibalas.
            </p>
        </div>

        <div
            class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between"
        >
            <div
                class="-mx-4 overflow-x-auto px-4 pb-1 lg:mx-0 lg:px-0"
                role="tablist"
                aria-label="Filter status pesan"
            >
                <div
                    class="flex w-max min-w-full gap-1 rounded-xl border border-line bg-surface p-1 lg:min-w-0"
                >
                    <button
                        v-for="tab in tabs"
                        :key="tab.id"
                        type="button"
                        role="tab"
                        :aria-selected="props.filters.status === tab.id"
                        class="inline-flex shrink-0 items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium whitespace-nowrap transition-colors"
                        :class="
                            props.filters.status === tab.id
                                ? 'bg-brand-600 text-white'
                                : 'text-ink-soft hover:bg-brand-50 hover:text-brand-700'
                        "
                        @click="visit(tab.id, search)"
                    >
                        {{ tab.label }}
                        <span
                            v-if="tab.count !== undefined && tab.count > 0"
                            class="ml-0.5 flex h-5 min-w-5 items-center justify-center rounded-full px-1.5 text-xs font-semibold tabular-nums"
                            :class="
                                props.filters.status === tab.id
                                    ? 'bg-white/25 text-white'
                                    : 'bg-brand-100 text-brand-700'
                            "
                        >
                            {{ tab.count }}
                        </span>
                    </button>
                </div>
            </div>

            <form
                class="relative w-full lg:max-w-xs"
                role="search"
                @submit.prevent="submitSearch"
            >
                <Search
                    class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-ink-soft"
                    aria-hidden="true"
                />
                <label for="message-search" class="sr-only"> Cari pesan </label>
                <input
                    id="message-search"
                    v-model="search"
                    type="search"
                    placeholder="Cari nama, email, atau isi pesan…"
                    class="w-full rounded-xl border border-line bg-surface py-2.5 pr-3 pl-10 text-sm text-ink placeholder:text-ink-soft focus:border-brand-600 focus:ring-2 focus:ring-brand-600/30 focus:outline-none"
                />
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl border border-line bg-surface">
            <table class="responsive-table min-w-full divide-y divide-line">
                <thead class="bg-surface-warm">
                    <tr>
                        <th
                            scope="col"
                            class="px-4 py-3 text-left text-xs font-semibold tracking-wide text-ink-soft uppercase"
                        >
                            Pengirim
                        </th>
                        <th
                            scope="col"
                            class="px-4 py-3 text-left text-xs font-semibold tracking-wide text-ink-soft uppercase"
                        >
                            Subjek
                        </th>
                        <th
                            scope="col"
                            class="px-4 py-3 text-left text-xs font-semibold tracking-wide text-ink-soft uppercase"
                        >
                            Diterima
                        </th>
                        <th
                            scope="col"
                            class="px-4 py-3 text-left text-xs font-semibold tracking-wide text-ink-soft uppercase"
                        >
                            Status
                        </th>
                        <th
                            scope="col"
                            class="px-4 py-3 text-right text-xs font-semibold tracking-wide text-ink-soft uppercase"
                        >
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    <tr
                        v-for="message in messages.data"
                        :key="message.id"
                        class="transition-colors hover:bg-brand-50/40"
                    >
                        <td
                            data-label="Pengirim"
                            class="responsive-table-stack px-4 py-3"
                        >
                            <p class="font-semibold text-ink">
                                {{ message.name }}
                            </p>
                            <p class="truncate text-xs text-ink-soft">
                                {{ message.email }}
                            </p>
                            <p class="truncate text-xs text-ink-soft/80">
                                {{ message.subject || 'Tanpa subjek' }}
                            </p>
                        </td>
                        <td data-label="Isi" class="px-4 py-3">
                            <p
                                class="line-clamp-2 max-w-md text-sm text-ink-soft"
                            >
                                {{ message.message }}
                            </p>
                        </td>
                        <td
                            data-label="Diterima"
                            class="px-4 py-3 text-sm whitespace-nowrap text-ink-soft"
                        >
                            {{ formatDateTime(message.created_at) }}
                        </td>
                        <td data-label="Status" class="px-4 py-3">
                            <span
                                class="inline-flex rounded-full border px-2.5 py-1 text-xs font-semibold whitespace-nowrap"
                                :class="STATUS_CLASSES[message.status]"
                            >
                                {{
                                    STATUS_LABELS[message.status] ??
                                    message.status
                                }}
                            </span>
                        </td>
                        <td data-label="Aksi" class="px-4 py-3 lg:text-right">
                            <Link
                                :href="route('admin.messages.show', message.id)"
                                class="inline-flex items-center rounded-lg bg-brand-600 px-3 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-brand-700"
                            >
                                Buka
                            </Link>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div v-if="messages.data.length === 0" class="py-12 text-center">
                <div
                    class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-brand-50"
                >
                    <Mail class="h-7 w-7 text-brand-600" aria-hidden="true" />
                </div>
                <h3 class="mb-1 text-base font-semibold text-ink">
                    Belum ada pesan
                </h3>
                <p class="mx-auto max-w-sm text-sm text-ink-soft">
                    Pesan dari halaman Hubungi Kami akan muncul di sini.
                </p>
            </div>

            <div
                v-if="messages.links && messages.links.length > 3"
                class="border-t border-line bg-surface-warm px-4 py-3"
            >
                <div class="flex justify-center overflow-x-auto sm:justify-end">
                    <PaginationLinks :links="messages.links" />
                </div>
            </div>
        </div>
    </div>
</template>
