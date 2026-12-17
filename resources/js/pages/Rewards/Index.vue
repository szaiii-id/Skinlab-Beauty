<script setup lang="ts">
import DashboardLayout from '@/layouts/DashboardLayout.vue'; // Pastikan path layout sesuai project Anda
import type {
    PointHistoryRow,
    RewardRow,
    UserVoucherRow,
} from '@/lib/reward-types';
import { Head, router } from '@inertiajs/vue3';
import { Gift, History, Ticket } from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { ref } from 'vue';

// Import Modular Components
import PointHistory from '@/components/PointHistory.vue';
import RewardCatalog from '@/components/rewards/RewardCatalog.vue';
import RewardHeader from '@/components/rewards/RewardHeader.vue';
import UserVouchers from '@/components/rewards/UserVouchers.vue';

defineOptions({ layout: DashboardLayout });

// Props dari Controller
defineProps<{
    points: number;
    tier: string;
    rewards: RewardRow[];
    my_vouchers: UserVoucherRow[];
    history: PointHistoryRow[];
}>();

// State untuk Tab Aktif
const activeTab = ref('catalog'); // Default tab

// Action: Handle Redeem dengan Konfirmasi SweetAlert
const handleRedeem = (reward: RewardRow) => {
    Swal.fire({
        title: '<span class="text-gray-900 font-bold">Tukar reward?</span>',
        text: `Tukar ${reward.points_required} poin dengan "${reward.name}"?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, tukar',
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
            router.post(
                route('rewards.redeem', reward.id),
                {},
                {
                    preserveScroll: true,
                    onSuccess: () => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: 'Voucher ditambahkan ke dompetmu.',
                            timer: 2000,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end',
                        });
                        activeTab.value = 'my_vouchers'; // Otomatis pindah ke tab voucher
                    },
                    onError: () => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal menukar',
                            text: 'Terjadi kesalahan. Coba lagi sebentar.',
                            confirmButtonText: 'Mengerti',
                        });
                    },
                },
            );
        }
    });
};
</script>

<template>
    <Head title="Reward Loyalitas" />

    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6">
        <RewardHeader :points="points" :tier-name="tier" />

        <div
            class="no-scrollbar mb-8 flex gap-8 overflow-x-auto border-b border-gray-100"
        >
            <button
                @click="activeTab = 'catalog'"
                class="flex items-center gap-2 border-b-[3px] px-1 pb-3 text-sm font-bold whitespace-nowrap transition-all"
                :class="
                    activeTab === 'catalog'
                        ? 'border-amber-500 text-amber-600'
                        : 'border-transparent text-gray-400 hover:text-gray-600'
                "
            >
                <Gift class="h-4 w-4" /> Katalog Reward
            </button>

            <button
                @click="activeTab = 'my_vouchers'"
                class="flex items-center gap-2 border-b-[3px] px-1 pb-3 text-sm font-bold whitespace-nowrap transition-all"
                :class="
                    activeTab === 'my_vouchers'
                        ? 'border-amber-500 text-amber-600'
                        : 'border-transparent text-gray-400 hover:text-gray-600'
                "
            >
                <Ticket class="h-4 w-4" /> Voucher Saya
                <span
                    v-if="my_vouchers.length > 0"
                    class="ml-1 rounded-full bg-amber-100 px-2 py-0.5 text-xs font-bold text-amber-700"
                    >{{ my_vouchers.length }}</span
                >
            </button>

            <button
                @click="activeTab = 'history'"
                class="flex items-center gap-2 border-b-[3px] px-1 pb-3 text-sm font-bold whitespace-nowrap transition-all"
                :class="
                    activeTab === 'history'
                        ? 'border-amber-500 text-amber-600'
                        : 'border-transparent text-gray-400 hover:text-gray-600'
                "
            >
                <History class="h-4 w-4" /> History
            </button>
        </div>

        <div class="min-h-[400px]">
            <Transition name="fade" mode="out-in">
                <div v-if="activeTab === 'catalog'" key="catalog">
                    <RewardCatalog
                        :rewards="rewards"
                        :user-points="points"
                        @redeem="handleRedeem"
                    />
                </div>

                <div v-else-if="activeTab === 'my_vouchers'" key="vouchers">
                    <UserVouchers
                        :vouchers="my_vouchers"
                        @switch-tab="activeTab = $event"
                    />
                </div>

                <div v-else-if="activeTab === 'history'" key="history">
                    <PointHistory :history="history" />
                </div>
            </Transition>
        </div>
    </div>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.2s ease;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
.no-scrollbar::-webkit-scrollbar {
    display: none;
}
.no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>
