<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { ReturnRequestRow } from '@/lib/admin-types';
import type { Paginator } from '@/lib/catalog-types';
import { Head, Link, router } from '@inertiajs/vue3';
import {
    AlertCircle,
    CheckCircle,
    Eye,
    RefreshCw,
    Search,
    XCircle,
} from 'lucide-vue-next';
import { ref, watch } from 'vue';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    returns: Paginator<ReturnRequestRow>;
    filters: { status?: string | null; search?: string | null };
}>();

const search = ref(props.filters.search || '');
const statusFilter = ref(props.filters.status || 'pending');

// Debounce Search
let timeout: ReturnType<typeof setTimeout> | undefined;
watch(search, (newVal) => {
    clearTimeout(timeout);
    timeout = setTimeout(() => {
        router.get(
            route('admin.returns.index'),
            {
                search: newVal,
                status: statusFilter.value,
            },
            { preserveState: true, replace: true },
        );
    }, 300);
});

// Watch Tab Change
watch(statusFilter, (newVal) => {
    router.get(
        route('admin.returns.index'),
        {
            search: search.value,
            status: newVal,
        },
        { preserveState: true },
    );
});

const getStatusColor = (status: string) => {
    switch (status) {
        case 'pending':
            return 'bg-amber-100 text-amber-800 border-amber-200';
        case 'approved':
            return 'bg-emerald-100 text-emerald-800 border-emerald-200';
        case 'rejected':
            return 'bg-red-100 text-red-800 border-red-200';
        default:
            return 'bg-gray-100 text-gray-800';
    }
};

const formatDate = (date: string) =>
    new Date(date).toLocaleDateString('en-GB', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });

const tabs = [
    { id: 'all', label: 'Semua' },
    { id: 'pending', label: 'Menunggu' },
    { id: 'approved', label: 'Disetujui' },
    { id: 'rejected', label: 'Ditolak' },
];
</script>

<template>
    <Head title="Pengembalian" />

    <div class="mx-auto max-w-7xl">
        <div
            class="mb-8 flex flex-col justify-between gap-4 md:flex-row md:items-center"
        >
            <div>
                <h1
                    class="flex items-center gap-2 text-3xl font-extrabold text-gray-900"
                >
                    <RefreshCw class="h-8 w-8 text-amber-600" />
                    Permintaan Pengembalian
                </h1>
                <p class="mt-1 text-gray-500">
                    Kelola permintaan pengembalian dana & penukaran
                </p>
            </div>

            <div class="relative w-full md:w-64">
                <Search
                    class="absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-gray-400"
                />
                <input
                    v-model="search"
                    type="text"
                    placeholder="Cari nomor pesanan…"
                    class="w-full rounded-xl border-gray-200 py-2.5 pr-4 pl-10 text-sm transition-all focus:border-amber-500 focus:ring-amber-500"
                />
            </div>
        </div>

        <div
            class="no-scrollbar mb-6 grid grid-cols-2 gap-2 md:flex md:overflow-x-auto md:pb-2"
        >
            <button
                v-for="tab in tabs"
                :key="tab.id"
                @click="statusFilter = tab.id"
                class="rounded-lg px-4 py-2 text-sm font-bold whitespace-nowrap transition-all"
                :class="
                    statusFilter === tab.id
                        ? 'bg-amber-600 text-white shadow-md shadow-amber-200'
                        : 'bg-white text-gray-600 hover:bg-amber-50'
                "
            >
                {{ tab.label }}
            </button>
        </div>

        <div
            class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-xl shadow-gray-100/50"
        >
            <table class="responsive-table min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50/50">
                    <tr>
                        <th
                            class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase"
                        >
                            Pesanan
                        </th>
                        <th
                            class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase"
                        >
                            Pelanggan
                        </th>
                        <th
                            class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase"
                        >
                            Alasan & Solusi
                        </th>
                        <th
                            class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase"
                        >
                            Status
                        </th>
                        <th
                            class="px-6 py-4 text-right text-xs font-bold text-gray-400 uppercase"
                        >
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr
                        v-for="ret in returns.data"
                        :key="ret.id"
                        class="transition-colors hover:bg-gray-50"
                    >
                        <td
                            data-label="Pesanan"
                            class="responsive-table-stack px-6 py-4"
                        >
                            <span class="font-mono font-bold text-gray-900"
                                >#{{ ret.order?.order_number }}</span
                            >
                            <p class="mt-1 text-xs text-gray-500">
                                {{ formatDate(ret.created_at) }}
                            </p>
                        </td>
                        <td
                            data-label="Pelanggan"
                            class="responsive-table-stack px-6 py-4"
                        >
                            <p class="text-sm font-bold text-gray-900">
                                {{ ret.order?.user?.name }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ ret.order?.user?.email }}
                            </p>
                        </td>
                        <td
                            data-label="Alasan & Solusi"
                            class="responsive-table-stack px-6 py-4"
                        >
                            <div class="flex flex-col gap-1">
                                <span
                                    class="text-sm font-medium text-gray-900"
                                    >{{ ret.reason }}</span
                                >
                                <span
                                    class="w-fit rounded border px-2 py-0.5 text-xs font-bold tracking-wider uppercase"
                                    :class="
                                        ret.solution === 'refund'
                                            ? 'border-red-100 bg-red-50 text-red-600'
                                            : 'border-brand-100 bg-brand-50 text-brand-600'
                                    "
                                >
                                    {{ ret.solution }}
                                </span>
                            </div>
                        </td>
                        <td data-label="Status" class="px-6 py-4">
                            <span
                                class="flex w-fit items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-bold tracking-wide uppercase"
                                :class="getStatusColor(ret.status)"
                            >
                                <AlertCircle
                                    v-if="ret.status === 'pending'"
                                    class="h-3.5 w-3.5"
                                />
                                <CheckCircle
                                    v-else-if="ret.status === 'approved'"
                                    class="h-3.5 w-3.5"
                                />
                                <XCircle v-else class="h-3.5 w-3.5" />
                                {{ ret.status }}
                            </span>
                        </td>
                        <td data-label="Aksi" class="px-6 py-4 text-right">
                            <Link
                                :href="route('admin.returns.show', ret.id)"
                                class="inline-flex items-center gap-1 rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-sm font-bold text-gray-700 transition-all hover:border-amber-200 hover:bg-amber-50 hover:text-amber-600"
                            >
                                <Eye class="h-4 w-4" /> Detail
                            </Link>
                        </td>
                    </tr>

                    <tr v-if="returns.data.length === 0">
                        <td
                            colspan="5"
                            class="px-6 py-12 text-center text-gray-500"
                        >
                            Permintaan pengembalian tidak ditemukan.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<style scoped>
.no-scrollbar::-webkit-scrollbar {
    display: none;
}
.no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>
