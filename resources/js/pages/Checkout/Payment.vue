<script setup lang="ts">
import AppNavbarLayout from '@/layouts/app/AppNavbarLayout.vue';
import { formatIDR } from '@/lib/format';
import { Head, Link, router } from '@inertiajs/vue3';
import {
    Banknote,
    CheckCircle2,
    Clock,
    CreditCard,
    ShieldCheck,
} from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { computed, onMounted, onUnmounted } from 'vue';

defineOptions({ layout: AppNavbarLayout });

interface PaymentOrder {
    id: number;
    order_number: string;
    subtotal: number;
    shipping_cost: number;
    total_amount: number;
    payment_method: string;
    payment_status: string;
    order_status: string;
    snap_token: string | null;
    items_count: number;
    created_at: string | null;
}

const props = defineProps<{
    order: PaymentOrder;
    midtrans_client_key?: string;
    midtrans_snap_url?: string;
}>();

const isPaid = computed(() => props.order.payment_status === 'paid');
const isCod = computed(() => props.order.payment_method === 'cod');
const canPayOnline = computed(
    () =>
        !isCod.value &&
        !isPaid.value &&
        Boolean(props.order.snap_token) &&
        Boolean(props.midtrans_snap_url),
);

let snapScript: HTMLScriptElement | null = null;

onMounted(() => {
    if (!canPayOnline.value || !props.midtrans_snap_url) {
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

const payNow = () => {
    if (!props.order.snap_token || !window.snap) {
        return;
    }
    window.snap.pay(props.order.snap_token, {
        onSuccess: () => router.reload(),
        onPending: () => router.reload(),
        onError: () =>
            Swal.fire('Error', 'Payment failed or cancelled.', 'error'),
        onClose: () => undefined,
    });
};
</script>

<template>
    <Head title="Pembayaran Pesanan — SkinLab Beauty" />

    <div class="min-h-screen bg-brand-50 px-4 py-8 pb-28 md:py-12 md:pb-12">
        <div class="mx-auto w-full max-w-2xl space-y-6">
            <header class="text-center">
                <h1
                    class="text-2xl font-extrabold tracking-tight text-gray-900 md:text-3xl"
                >
                    Pembayaran Pesanan
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    {{ order.order_number }} · {{ order.items_count }} item
                </p>
            </header>

            <!-- Paid state -->
            <section
                v-if="isPaid"
                class="rounded-2xl border border-emerald-100 bg-white p-6 text-center shadow-sm"
            >
                <CheckCircle2 class="mx-auto h-12 w-12 text-emerald-600" />
                <h2 class="mt-3 text-lg font-bold text-gray-900">
                    Pembayaran diterima
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Pesanan Anda sedang diproses dan akan dikirim oleh tim kami.
                    Anda dapat memantau statusnya di halaman pesanan.
                </p>
            </section>

            <!-- Online payment via Midtrans Snap -->
            <section
                v-else-if="!isCod"
                class="rounded-2xl border border-brand-100 bg-white p-6 shadow-sm"
            >
                <div class="flex items-start gap-4">
                    <div
                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600"
                    >
                        <CreditCard class="h-6 w-6" />
                    </div>
                    <div>
                        <h2 class="font-bold text-gray-900">
                            Pembayaran Online via Midtrans
                        </h2>
                        <p class="mt-1 text-sm leading-relaxed text-gray-500">
                            Selesaikan pembayaran melalui gateway Midtrans —
                            transfer virtual account bank, e-wallet, atau kartu.
                            Total yang harus dibayar:
                            <span class="font-bold text-gray-900">{{
                                formatIDR(order.total_amount)
                            }}</span>
                        </p>
                    </div>
                </div>

                <button
                    v-if="canPayOnline"
                    type="button"
                    class="mt-5 flex w-full items-center justify-center gap-2 rounded-xl bg-brand-600 px-4 py-3.5 font-bold text-white shadow-lg shadow-brand-200 transition hover:bg-brand-700 active:scale-[0.99]"
                    @click="payNow"
                >
                    <CreditCard class="h-5 w-5" />
                    Selesaikan Pembayaran
                </button>
                <p
                    v-else
                    class="mt-5 flex items-center gap-2 rounded-xl bg-amber-50 px-4 py-3 text-sm font-medium text-amber-700"
                >
                    <Clock class="h-4 w-4 shrink-0" />
                    Token pembayaran belum tersedia. Muat ulang halaman beberapa
                    saat lagi, atau hubungi kami jika kendala berlanjut.
                </p>

                <p
                    class="mt-4 flex items-center justify-center gap-1.5 text-xs text-gray-400"
                >
                    <ShieldCheck class="h-4 w-4" />
                    Transaksi diproses aman oleh Midtrans Snap.
                </p>
            </section>

            <!-- Cash on delivery -->
            <section
                v-else
                class="rounded-2xl border border-brand-100 bg-white p-6 shadow-sm"
            >
                <div class="flex items-start gap-4">
                    <div
                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600"
                    >
                        <Banknote class="h-6 w-6" />
                    </div>
                    <div>
                        <h2 class="font-bold text-gray-900">
                            Bayar di Tempat (COD)
                        </h2>
                        <ul
                            class="mt-2 list-disc space-y-1 pl-5 text-sm leading-relaxed text-gray-500"
                        >
                            <li>
                                Siapkan pembayaran sebesar
                                <span class="font-bold text-gray-900">{{
                                    formatIDR(order.total_amount)
                                }}</span>
                                dalam bentuk tunai.
                            </li>
                            <li>
                                Pembayaran dilakukan kepada kurir saat paket
                                tiba di alamat tujuan.
                            </li>
                            <li>
                                Pastikan nama dan alamat penerima sesuai agar
                                proses serah terima berjalan lancar.
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <!-- Summary -->
            <section
                class="rounded-2xl border border-brand-100 bg-white p-6 shadow-sm"
            >
                <h2 class="font-bold text-gray-900">Ringkasan Pesanan</h2>
                <dl class="mt-4 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Nomor pesanan</dt>
                        <dd class="font-semibold text-gray-900">
                            {{ order.order_number }}
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Subtotal</dt>
                        <dd class="text-gray-700">
                            {{ formatIDR(order.subtotal) }}
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Ongkir</dt>
                        <dd class="text-gray-700">
                            {{ formatIDR(order.shipping_cost) }}
                        </dd>
                    </div>
                    <div
                        class="flex justify-between border-t border-gray-100 pt-3 text-base font-bold"
                    >
                        <dt class="text-gray-900">Total</dt>
                        <dd class="text-gray-900">
                            {{ formatIDR(order.total_amount) }}
                        </dd>
                    </div>
                </dl>
            </section>

            <div class="flex flex-col gap-3 sm:flex-row">
                <Link
                    href="/orders"
                    class="flex flex-1 items-center justify-center rounded-xl bg-brand-600 px-4 py-3 font-bold text-white shadow-lg shadow-brand-200 transition hover:bg-brand-700"
                >
                    Lihat Pesanan Saya
                </Link>
                <Link
                    href="/catalog"
                    class="flex flex-1 items-center justify-center rounded-xl border-2 border-gray-200 bg-white px-4 py-3 font-bold text-gray-700 transition hover:border-brand-200 hover:text-brand-600"
                >
                    Lanjut Belanja
                </Link>
            </div>
        </div>
    </div>
</template>
