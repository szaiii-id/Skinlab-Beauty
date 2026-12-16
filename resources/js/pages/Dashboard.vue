<script setup lang="ts">
import type { TrackingData } from '@/components/orders/TrackingModal.vue';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import type { CustomerDashboardStats } from '@/lib/admin-types';
import type { OrderUser, RecentOrderRow } from '@/lib/order-types';
import { Head, router } from '@inertiajs/vue3';
import axios from 'axios';
import Swal from 'sweetalert2';
import { onMounted, onUnmounted, ref } from 'vue';

// Components
import DashboardHero from '@/components/DashboardHero.vue';
import DashboardStats from '@/components/DashboardStats.vue';
import RecentOrders from '@/components/orders/RecentOrders.vue';
import TrackingModal from '@/components/orders/TrackingModal.vue';

defineOptions({ layout: DashboardLayout });

const props = withDefaults(
    defineProps<{
        auth?: { user?: OrderUser | null };
        recentOrders?: RecentOrderRow[];
        stats?: CustomerDashboardStats;
        midtrans_client_key?: string;
        midtrans_snap_url?: string;
    }>(),
    {
        auth: () => ({ user: null }),
        recentOrders: () => [],
        stats: () => ({
            points: 0,
            voucher_count: 0,
            skin_type: null,
            routine_progress: 0,
            routine_count: '0/0',
        }),
        midtrans_client_key: '',
        midtrans_snap_url: '',
    },
);

// --- TRACKING LOGIC ---
const isTrackingModalOpen = ref(false);
const trackingData = ref<TrackingData | { error: string } | null>(null);
const isLoadingTrack = ref(false);

const handleTrackPackage = async (order: RecentOrderRow) => {
    if (!order.shipping_tracking_number) return;

    isTrackingModalOpen.value = true;
    isLoadingTrack.value = true;
    trackingData.value = null;

    try {
        const response = await axios.get<{ data: TrackingData }>(
            `/api/orders/${order.id}/track`,
        );
        trackingData.value = response.data.data;
    } catch {
        trackingData.value = {
            error: 'Gagal melacak paket. Silakan coba lagi nanti.',
        };
    } finally {
        isLoadingTrack.value = false;
    }
};

// --- PAYMENT LOGIC ---
let snapScript: HTMLScriptElement | null = null;

const handlePayNow = (snapToken?: string | null) => {
    if (!snapToken) {
        return;
    }

    if (!window.snap) {
        Swal.fire({
            icon: 'info',
            title: 'Kode pembayaran belum siap',
            text: 'Muat ulang halaman ini beberapa saat lagi, lalu coba bayar kembali.',
            confirmButtonText: 'Mengerti',
        });

        return;
    }

    window.snap.pay(snapToken, {
        onSuccess: () => router.reload(),
        onPending: () => router.reload(),
        onError: () =>
            Swal.fire({
                icon: 'error',
                title: 'Pembayaran belum selesai',
                text: 'Coba lagi atau pilih metode pembayaran lain. Tidak ada dana yang terpotong dari percobaan ini.',
                confirmButtonText: 'Mengerti',
            }),
    });
};

onMounted(() => {
    if (!props.midtrans_snap_url) {
        return;
    }

    snapScript = document.createElement('script');
    snapScript.src = props.midtrans_snap_url;
    snapScript.setAttribute('data-client-key', props.midtrans_client_key ?? '');
    document.head.appendChild(snapScript);
});

onUnmounted(() => {
    snapScript?.remove();
});
</script>

<template>
    <Head title="Dashboard" />

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 md:py-10 lg:px-8">
        <div class="space-y-6 md:space-y-10">
            <DashboardHero :user="auth.user" :points="stats.points" />

            <DashboardStats :stats="stats" />

            <RecentOrders
                :orders="recentOrders"
                @track="handleTrackPackage"
                @pay="handlePayNow"
            />
        </div>

        <TrackingModal
            :show="isTrackingModalOpen"
            :loading="isLoadingTrack"
            :data="trackingData"
            @close="isTrackingModalOpen = false"
        />
    </div>
</template>
