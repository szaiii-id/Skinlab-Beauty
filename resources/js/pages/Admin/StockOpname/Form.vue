<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { StockOpnameItemRow, StockOpnameRow } from '@/lib/admin-types';
import { Link, useForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { computed, ref } from 'vue';

const props = defineProps<{
    opname: StockOpnameRow;
}>();

const searchQuery = ref('');

// --- PERBAIKAN STRUKTUR DATA (OBJECT MAP) ---
// Kita ubah array menjadi Object: { id_item: qty }
// Ini mencegah error "find" yang membuat data selain baris pertama gagal tersimpan
const initialData: Record<number, number | null> = {};
props.opname?.items?.forEach((item: StockOpnameItemRow) => {
    initialData[item.id] = item.physical_qty ?? null;
});

const form = useForm<{
    items: Record<number, number | string | null>;
}>({
    items: initialData,
});

// Logic Pencarian (Hanya untuk filter tampilan)
const filteredItems = computed(() => {
    return (props.opname?.items ?? []).filter((item: StockOpnameItemRow) => {
        const text = searchQuery.value.toLowerCase();
        return (
            item.variant?.product?.name?.toLowerCase().includes(text) ||
            item.variant?.sku?.toLowerCase().includes(text)
        );
    });
});

// Helper: Ambil nilai fisik langsung dari Form Object (Cepat & Akurat)
const getPhysicalVal = (itemId: number) => {
    return form.items[itemId];
};

const getDiff = (system: number, physical?: number | string | null) => {
    if (physical === null || physical === undefined || physical === '')
        return 0;
    return Number(physical) - system;
};

// Helper visual untuk Completed View
const getFinalPhysical = (item: StockOpnameItemRow) => {
    return item.physical_qty ?? item.system_qty;
};

const Toast = Swal.mixin({
    toast: true,
    position: 'top',
    showConfirmButton: false,
    timer: 2000,
    background: '#ffffff',
    color: '#334155',
    customClass: { popup: 'shadow-xl rounded-xl border border-slate-100' },
});

const saveDraft = () => {
    form.put(route('admin.stock-opname.update', props.opname?.id ?? 0), {
        preserveScroll: true,
        onSuccess: () =>
            Toast.fire({ icon: 'success', title: 'Progress Saved' }),
    });
};

const finishOpname = () => {
    Swal.fire({
        title: 'Finalize & Update?',
        text: 'This will permanently update your master stock data.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Yes, Update Stock',
        cancelButtonText: 'Cancel',
        customClass: {
            popup: 'rounded-3xl font-sans',
            confirmButton: 'rounded-full px-6 shadow-lg',
            cancelButton: 'rounded-full px-6',
        },
    }).then((result) => {
        if (result.isConfirmed) {
            form.post(
                route('admin.stock-opname.finish', props.opname?.id ?? 0),
            );
        }
    });
};
</script>

<template>
    <AdminLayout title="Input Stock Opname">
        <div
            class="flex h-[calc(100vh-6rem)] flex-col bg-slate-50/50 font-sans"
        >
            <div
                class="sticky top-0 z-20 flex flex-col items-center justify-between gap-4 border-b border-slate-200 bg-white/90 px-6 py-4 backdrop-blur-md transition-all md:flex-row"
            >
                <div class="flex w-full items-center gap-4 md:w-auto">
                    <Link
                        :href="route('admin.stock-opname.index')"
                        class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-slate-500 shadow-sm transition hover:bg-slate-200 hover:text-slate-800"
                    >
                        <svg
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18"
                            />
                        </svg>
                    </Link>
                    <div>
                        <h1 class="text-xl font-bold text-slate-800">
                            {{ props.opname.opname_number }}
                        </h1>
                        <p class="text-sm text-slate-500">
                            {{ props.opname.items?.length ?? 0 }} Items &bull;
                            {{
                                new Date(
                                    props.opname.opname_date ?? '',
                                ).toLocaleDateString()
                            }}
                        </p>
                    </div>
                </div>

                <div
                    class="flex w-full flex-col items-center gap-3 sm:flex-row md:w-auto"
                >
                    <div class="relative w-full sm:w-64">
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Search product..."
                            class="w-full rounded-full border-none bg-slate-100 py-2.5 pr-4 pl-4 text-sm font-medium text-slate-700 placeholder-slate-400 transition-all focus:bg-white focus:ring-2 focus:ring-brand-100"
                        />
                    </div>

                    <template v-if="props.opname.status !== 'completed'">
                        <button
                            @click="saveDraft"
                            :disabled="form.processing"
                            class="w-full rounded-full border border-slate-200 bg-white px-6 py-2.5 text-sm font-bold text-slate-600 shadow-sm transition hover:bg-slate-50 sm:w-auto"
                        >
                            Save Draft
                        </button>
                        <button
                            @click="finishOpname"
                            :disabled="form.processing"
                            class="w-full rounded-full bg-brand-600 px-6 py-2.5 text-sm font-bold text-white shadow-lg shadow-brand-100 transition hover:bg-brand-600 sm:w-auto"
                        >
                            Finish Audit
                        </button>
                    </template>
                </div>
            </div>

            <div class="flex-1 overflow-auto p-4 sm:p-6">
                <div
                    class="overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-sm"
                >
                    <table
                        class="responsive-table responsive-table-form w-full text-left"
                    >
                        <thead
                            class="sticky top-0 z-10 border-b border-slate-100 bg-slate-50/50 backdrop-blur-sm"
                        >
                            <tr>
                                <th
                                    class="px-8 py-5 text-xs font-bold tracking-wider text-slate-400 uppercase"
                                >
                                    Product
                                </th>
                                <th
                                    class="px-6 py-5 text-center text-xs font-bold tracking-wider text-slate-400 uppercase"
                                >
                                    System
                                </th>
                                <th
                                    class="w-40 px-6 py-5 text-center text-xs font-bold tracking-wider text-slate-400 uppercase"
                                >
                                    Physical
                                </th>
                                <th
                                    class="px-6 py-5 text-center text-xs font-bold tracking-wider text-slate-400 uppercase"
                                >
                                    Variance
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <tr
                                v-for="item in filteredItems"
                                :key="item.id"
                                class="group transition-colors hover:bg-brand-50/30"
                            >
                                <td class="px-8 py-4">
                                    <div class="flex items-center gap-4">
                                        <div
                                            class="h-14 w-14 flex-shrink-0 overflow-hidden rounded-xl border border-slate-100 bg-slate-100"
                                        >
                                            <img
                                                v-if="item.variant?.image_url"
                                                :src="item.variant?.image_url"
                                                class="h-full w-full object-cover"
                                            />
                                            <div
                                                v-else
                                                class="flex h-full w-full items-center justify-center text-xs font-bold text-slate-400 uppercase"
                                            >
                                                No Img
                                            </div>
                                        </div>
                                        <div>
                                            <div
                                                class="text-sm font-bold text-slate-800"
                                            >
                                                {{
                                                    item.variant?.product?.name
                                                }}
                                            </div>
                                            <div
                                                class="mt-1 flex items-center gap-2"
                                            >
                                                <span
                                                    class="rounded bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-600"
                                                    >{{
                                                        item.variant?.volume
                                                    }}</span
                                                >
                                                <span
                                                    class="font-mono text-xs text-slate-400 uppercase"
                                                    >{{
                                                        item.variant?.sku
                                                    }}</span
                                                >
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td
                                    data-label="System"
                                    class="px-6 py-4 text-center"
                                >
                                    <span
                                        class="rounded-lg border border-slate-100 bg-slate-100/80 px-4 py-1.5 text-sm font-bold text-slate-500"
                                    >
                                        {{ item.system_qty }}
                                    </span>
                                </td>

                                <td data-label="Physical" class="px-6 py-4">
                                    <input
                                        v-if="
                                            props.opname.status !== 'completed'
                                        "
                                        type="number"
                                        v-model="form.items[item.id]"
                                        class="w-full rounded-xl border-transparent bg-slate-100 py-2 text-center text-lg font-bold text-slate-800 placeholder-slate-300 transition-all focus:border-brand-600 focus:bg-white focus:ring-4 focus:ring-brand-100"
                                        placeholder="-"
                                    />
                                    <span
                                        v-else
                                        class="block text-center text-lg font-bold text-slate-800"
                                    >
                                        {{ getFinalPhysical(item) }}
                                    </span>
                                </td>

                                <td
                                    data-label="Variance"
                                    class="px-6 py-4 text-center"
                                >
                                    <template
                                        v-if="
                                            props.opname.status !== 'completed'
                                        "
                                    >
                                        <div
                                            v-if="
                                                getPhysicalVal(item.id) ===
                                                    null ||
                                                getPhysicalVal(item.id) === ''
                                            "
                                            class="text-xs font-medium text-slate-300 italic"
                                        >
                                            Waiting Input...
                                        </div>
                                        <div v-else>
                                            <div
                                                v-if="
                                                    getDiff(
                                                        item.system_qty,
                                                        getPhysicalVal(item.id),
                                                    ) === 0
                                                "
                                                class="inline-flex items-center rounded-full border border-emerald-100 bg-emerald-50 px-4 py-1.5 text-xs font-bold text-emerald-600"
                                            >
                                                Match
                                            </div>
                                            <div
                                                v-else-if="
                                                    getDiff(
                                                        item.system_qty,
                                                        getPhysicalVal(item.id),
                                                    ) < 0
                                                "
                                                class="inline-flex items-center rounded-full border border-brand-100 bg-brand-50 px-4 py-1.5 text-xs font-bold text-brand-700"
                                            >
                                                Loss
                                                {{
                                                    getDiff(
                                                        item.system_qty,
                                                        getPhysicalVal(item.id),
                                                    )
                                                }}
                                            </div>
                                            <div
                                                v-else
                                                class="inline-flex items-center rounded-full border border-blue-100 bg-blue-50 px-4 py-1.5 text-xs font-bold text-blue-600"
                                            >
                                                Surplus +{{
                                                    getDiff(
                                                        item.system_qty,
                                                        getPhysicalVal(item.id),
                                                    )
                                                }}
                                            </div>
                                        </div>
                                    </template>

                                    <template v-else>
                                        <div
                                            v-if="
                                                getFinalPhysical(item) -
                                                    item.system_qty ===
                                                0
                                            "
                                            class="text-xl font-bold text-slate-300"
                                        >
                                            -
                                        </div>
                                        <div v-else>
                                            <div
                                                v-if="
                                                    getFinalPhysical(item) -
                                                        item.system_qty <
                                                    0
                                                "
                                                class="inline-flex items-center rounded-full border border-brand-100 bg-brand-50 px-4 py-1.5 text-xs font-bold text-brand-700"
                                            >
                                                Loss
                                                {{
                                                    getFinalPhysical(item) -
                                                    item.system_qty
                                                }}
                                            </div>
                                            <div
                                                v-else
                                                class="inline-flex items-center rounded-full border border-blue-100 bg-blue-50 px-4 py-1.5 text-xs font-bold text-blue-600"
                                            >
                                                Surplus +{{
                                                    getFinalPhysical(item) -
                                                    item.system_qty
                                                }}
                                            </div>
                                        </div>
                                    </template>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
