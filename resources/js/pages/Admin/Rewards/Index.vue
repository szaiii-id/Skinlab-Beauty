<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { Paginator } from '@/lib/catalog-types';
import { formatIDR, formatNumber } from '@/lib/format';
import type { RewardRow } from '@/lib/reward-types';
import { Head, router } from '@inertiajs/vue3';
import { Clock, Edit3, Package, Plus, Ticket, Trash2 } from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { ref } from 'vue';

// Components
import RewardFormModal from '@/components/rewards/RewardFormModal.vue';

defineOptions({ layout: AdminLayout });

defineProps<{
    rewards: Paginator<RewardRow>;
}>();

// Helper Lokal

// State
const showModal = ref(false);
const isEditMode = ref(false);
const editingReward = ref<RewardRow | null>(null);

// Actions
const openForm = (reward: RewardRow | null = null) => {
    if (reward) {
        isEditMode.value = true;
        editingReward.value = reward;
    } else {
        isEditMode.value = false;
        editingReward.value = null;
    }
    showModal.value = true;
};

const deleteReward = (reward: RewardRow) => {
    Swal.fire({
        title: 'Hapus reward?',
        text: `Hapus "${reward.name}"? Tindakan ini tidak dapat dibatalkan.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal',
        customClass: {
            popup: 'rounded-2xl',
            confirmButton:
                'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
            cancelButton:
                'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
        },
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(route('admin.rewards.destroy', reward.id), {
                preserveScroll: true,
                onSuccess: () => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Terhapus',
                        text: 'Reward berhasil dihapus.',
                        confirmButtonText: 'Mengerti',
                    });
                },
            });
        }
    });
};

const formatValue = (reward: RewardRow) => {
    if (reward.type === 'percent') return `${reward.value}% OFF`;
    if (reward.type === 'fixed') return `IDR ${formatNumber(reward.value)} OFF`;
    return 'Free Shipping';
};

const getStockStatus = (stock: number) => {
    if (stock <= 0)
        return { text: 'SOLD OUT', color: 'text-red-500', bg: 'bg-red-50' };
    if (stock < 20)
        return {
            text: `LOW (${stock})`,
            color: 'text-amber-500',
            bg: 'bg-amber-50',
        };
    return { text: 'AVAIL', color: 'text-emerald-500', bg: 'bg-emerald-50' };
};
</script>

<template>
    <Head title="Reward Admin" />

    <div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8">
        <div
            class="mb-8 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center"
        >
            <div>
                <h1
                    class="text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl"
                >
                    Voucher Rewards
                </h1>
                <p class="mt-1 text-sm text-gray-600">
                    Kelola biaya poin dan stok.
                </p>
            </div>
            <button
                @click="openForm()"
                class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-bold text-white shadow-md transition-all hover:bg-brand-700 sm:w-auto"
            >
                <Plus class="h-5 w-5" /> Reward Baru
            </button>
        </div>

        <div
            class="hidden overflow-hidden rounded-xl border border-gray-100 bg-white shadow-lg md:block"
        >
            <table class="responsive-table min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th
                            class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                        >
                            Reward
                        </th>
                        <th
                            class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                        >
                            Biaya (Poin)
                        </th>
                        <th
                            class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                        >
                            Nilai
                        </th>
                        <th
                            class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                        >
                            Stok
                        </th>
                        <th
                            class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                        >
                            Status
                        </th>
                        <th
                            class="px-6 py-3 text-right text-xs font-medium tracking-wider text-gray-500 uppercase"
                        >
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    <tr
                        v-for="reward in rewards.data"
                        :key="reward.id"
                        class="transition-colors hover:bg-brand-50/50"
                    >
                        <td
                            data-label="Reward"
                            class="px-6 py-4 text-sm font-medium whitespace-nowrap text-gray-900"
                        >
                            <div class="flex items-center gap-3">
                                <div
                                    class="rounded-lg bg-amber-100 p-2 text-amber-600"
                                >
                                    <Ticket class="h-5 w-5" />
                                </div>
                                <div>
                                    {{ reward.name }}
                                    <p
                                        class="mt-0.5 text-xs font-normal text-gray-500"
                                    >
                                        Belanja Min.:
                                        {{ formatIDR(reward.min_spend) }}
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td
                            data-label="Biaya (Poin)"
                            class="px-6 py-4 text-sm font-bold whitespace-nowrap text-gray-700"
                        >
                            {{ formatNumber(reward.points_required) }}
                        </td>
                        <td
                            data-label="Nilai"
                            class="px-6 py-4 text-sm whitespace-nowrap text-gray-700"
                        >
                            <span
                                :class="
                                    reward.type === 'percent'
                                        ? 'bg-brand-100 text-brand-600'
                                        : 'bg-brand-100 text-brand-700'
                                "
                                class="rounded-full px-2 py-0.5 text-xs font-bold uppercase"
                            >
                                {{ formatValue(reward) }}
                            </span>
                        </td>
                        <td
                            data-label="Stok"
                            class="px-6 py-4 text-sm whitespace-nowrap"
                        >
                            <span
                                :class="[
                                    getStockStatus(reward.stock).bg,
                                    getStockStatus(reward.stock).color,
                                ]"
                                class="rounded-full px-3 py-1 text-xs font-bold uppercase"
                            >
                                {{ getStockStatus(reward.stock).text }}
                            </span>
                        </td>
                        <td
                            data-label="Status"
                            class="px-6 py-4 text-sm whitespace-nowrap"
                        >
                            <span
                                :class="
                                    reward.is_active
                                        ? 'bg-emerald-100 text-emerald-600'
                                        : 'bg-gray-100 text-gray-500'
                                "
                                class="rounded-full px-3 py-1 text-xs font-bold uppercase"
                            >
                                {{ reward.is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                            <p
                                class="mt-1 flex items-center gap-1 text-xs text-gray-400"
                            >
                                <Clock class="h-3 w-3" />
                                {{ reward.validity_days }} days
                            </p>
                        </td>
                        <td
                            class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap"
                        >
                            <div class="flex justify-end gap-2">
                                <button
                                    @click="openForm(reward)"
                                    class="hover:text-brand-900 rounded-full p-2 text-brand-600 transition-colors hover:bg-brand-50"
                                    title="Ubah"
                                >
                                    <Edit3 class="h-4 w-4" />
                                </button>
                                <button
                                    @click="deleteReward(reward)"
                                    class="rounded-full p-2 text-red-600 transition-colors hover:bg-red-50 hover:text-red-900"
                                    title="Hapus"
                                >
                                    <Trash2 class="h-4 w-4" />
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="space-y-4 md:hidden">
            <div
                v-for="reward in rewards.data"
                :key="reward.id"
                class="flex flex-col gap-4 rounded-2xl border border-gray-100 bg-white p-5 shadow-sm"
            >
                <div class="flex items-start justify-between">
                    <div class="flex gap-3">
                        <div
                            class="h-fit rounded-xl border border-amber-100 bg-amber-50 p-2.5 text-amber-500"
                        >
                            <Ticket class="h-6 w-6" />
                        </div>
                        <div>
                            <h3
                                class="text-base leading-snug font-bold text-gray-900"
                            >
                                {{ reward.name }}
                            </h3>
                            <div class="mt-2 flex flex-wrap gap-2">
                                <span
                                    :class="
                                        reward.is_active
                                            ? 'border-emerald-100 bg-emerald-50 text-emerald-600'
                                            : 'border-gray-200 bg-gray-100 text-gray-500'
                                    "
                                    class="rounded-md border px-2 py-0.5 text-xs font-bold tracking-wider uppercase"
                                >
                                    {{
                                        reward.is_active ? 'Active' : 'Disabled'
                                    }}
                                </span>
                                <span
                                    :class="
                                        reward.type === 'percent'
                                            ? 'border-brand-100 bg-brand-50 text-brand-600'
                                            : 'border-brand-100 bg-brand-50 text-brand-700'
                                    "
                                    class="rounded-md border px-2 py-0.5 text-xs font-bold tracking-wider uppercase"
                                >
                                    {{ formatValue(reward) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    class="grid grid-cols-2 gap-3 rounded-xl border border-gray-100 bg-gray-50 p-3"
                >
                    <div class="space-y-1">
                        <p class="text-xs font-bold text-gray-400 uppercase">
                            Biaya Poin
                        </p>
                        <p class="text-sm font-bold text-gray-900">
                            {{ formatNumber(reward.points_required) }} pts
                        </p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-xs font-bold text-gray-400 uppercase">
                            Belanja Minimum
                        </p>
                        <p class="text-sm font-bold text-gray-900">
                            {{ formatIDR(reward.min_spend) }}
                        </p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-xs font-bold text-gray-400 uppercase">
                            Validity
                        </p>
                        <div
                            class="flex items-center gap-1 text-sm font-medium text-gray-700"
                        >
                            <Clock class="h-3.5 w-3.5 text-gray-400" />
                            {{ reward.validity_days }} Days
                        </div>
                    </div>
                    <div class="space-y-1">
                        <p class="text-xs font-bold text-gray-400 uppercase">
                            Stock
                        </p>
                        <span
                            :class="[getStockStatus(reward.stock).color]"
                            class="flex items-center gap-1 text-xs font-bold uppercase"
                        >
                            <Package class="h-3.5 w-3.5" />
                            {{ getStockStatus(reward.stock).text }}
                        </span>
                    </div>
                </div>

                <div class="flex gap-3 border-t border-gray-100 pt-2">
                    <button
                        @click="deleteReward(reward)"
                        class="flex flex-1 items-center justify-center gap-2 rounded-xl border border-gray-200 py-2.5 text-sm font-bold text-red-600 transition-colors hover:bg-red-50"
                    >
                        <Trash2 class="h-4 w-4" /> Delete
                    </button>
                    <button
                        @click="openForm(reward)"
                        class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-gray-900 py-2.5 text-sm font-bold text-white shadow-sm transition-colors hover:bg-gray-800"
                    >
                        <Edit3 class="h-4 w-4" /> Edit
                    </button>
                </div>
            </div>
        </div>
    </div>

    <RewardFormModal
        :show="showModal"
        :is-edit="isEditMode"
        :initial-data="editingReward"
        @close="showModal = false"
    />
</template>
