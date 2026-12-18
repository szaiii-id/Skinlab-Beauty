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
    if (!props.order.snap_token) {
        return;
    }

    if (!window.snap) {
        Swal.fire({
            icon: 'info',
            title: 'Halaman pembayaran belum siap',
            text: 'Muat ulang halaman ini beberapa saat lagi, lalu coba bayar kembali.',
            confirmButtonText: 'Mengerti',
        });

        return;
    }

    window.snap.pay(props.order.snap_token, {
        onSuccess: () => router.reload(),
        onPending: () => router.reload(),
        onError: () =>
            Swal.fire({
                icon: 'error',
                title: 'Pembayaran belum selesai',
                text: 'Coba lagi atau pilih metode pembayaran lain. Tidak ada dana yang terpotong dari percobaan ini.',
                confirmButtonText: 'Mengerti',
            }),
        onClose: () => undefined,
    });
};
</script>

<template>
    <Head title="Pembayaran Pesanan — SkinLab Beauty" />

    <div
        class="flex min-h-screen flex-col bg-brand-50 px-4 py-8 pb-28 md:py-12 md:pb-12"
    >
        <div class="mx-auto flex w-full max-w-2xl flex-1 flex-col space-y-6">
            <header class="text-center">
                <h1
                    class="text-2xl font-semibold tracking-tight text-ink md:text-3xl"
                >
                    Pembayaran Pesanan
                </h1>
                <p class="mt-1 text-sm text-ink-soft">
                    {{ order.order_number }}
                    <template v-if="order.items_count > 0">
                        · {{ order.items_count }} item
                    </template>
                </p>
            </header>

            <!-- Sudah dibayar -->
            <section
                v-if="isPaid"
                class="rounded-2xl border border-emerald-200 bg-surface p-6 text-center"
            >
                <CheckCircle2
                    class="mx-auto h-12 w-12 text-emerald-600"
                    aria-hidden="true"
                />
                <h2 class="mt-3 text-lg font-semibold text-ink">
                    Pembayaran diterima
                </h2>
                <p class="mt-1 text-sm text-ink-soft">
                    Pesananmu sedang diproses dan akan dikirim oleh tim kami.
                    Kamu dapat memantau statusnya di halaman pesanan.
                </p>
            </section>

            <!-- Pembayaran online -->
            <section
                v-else-if="!isCod"
                class="rounded-2xl border border-line bg-surface p-6"
            >
                <div class="flex items-start gap-4">
                    <div
                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600"
                        aria-hidden="true"
                    >
                        <CreditCard class="h-6 w-6" />
                    </div>
                    <div>
                        <h2 class="font-semibold text-ink">Bayar online</h2>
                        <p class="mt-1 text-sm leading-relaxed text-ink-soft">
                            Selesaikan pembayaran lewat halaman pembayaran yang
                            aman — transfer bank, dompet digital, atau kartu.
                            Setelah memilih metode, ikuti petunjuk di layar
                            sampai selesai.
                        </p>
                        <p class="mt-2 text-sm text-ink-soft">
                            Total yang harus dibayar:
                            <span class="font-semibold text-ink tabular-nums">{{
                                formatIDR(order.total_amount)
                            }}</span>
                        </p>
                    </div>
                </div>

                <button
                    v-if="canPayOnline"
                    type="button"
                    class="mt-5 flex w-full items-center justify-center gap-2 rounded-xl bg-brand-600 px-4 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-brand-700"
                    @click="payNow"
                >
                    <CreditCard class="h-5 w-5" aria-hidden="true" />
                    Selesaikan Pembayaran
                </button>
                <p
                    v-else
                    class="mt-5 flex items-center gap-2 rounded-xl bg-amber-50 px-4 py-3 text-sm font-medium text-amber-800"
                >
                    <Clock class="h-4 w-4 shrink-0" aria-hidden="true" />
                    Kode pembayaran belum siap. Muat ulang halaman beberapa saat
                    lagi, atau hubungi kami jika kendala berlanjut.
                </p>

                <p
                    class="mt-4 flex items-center justify-center gap-1.5 text-xs text-ink-soft"
                >
                    <ShieldCheck class="h-4 w-4" aria-hidden="true" />
                    Pembayaranmu diproses dengan aman.
                </p>
            </section>

            <!-- Bayar di tempat -->
            <section
                v-else
                class="rounded-2xl border border-line bg-surface p-6"
            >
                <div class="flex items-start gap-4">
                    <div
                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600"
                        aria-hidden="true"
                    >
                        <Banknote class="h-6 w-6" />
                    </div>
                    <div>
                        <h2 class="font-semibold text-ink">
                            Bayar di tempat (COD)
                        </h2>
                        <ul
                            class="mt-2 list-disc space-y-1 pl-5 text-sm leading-relaxed text-ink-soft"
                        >
                            <li>
                                Siapkan pembayaran sebesar
                                <span
                                    class="font-semibold text-ink tabular-nums"
                                    >{{ formatIDR(order.total_amount) }}</span
                                >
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

            <!-- Ringkasan -->
            <section class="rounded-2xl border border-line bg-surface p-6">
                <h2 class="font-semibold text-ink">Ringkasan Pesanan</h2>
                <dl class="mt-4 space-y-2 text-sm">
                    <div class="flex justify-between gap-3">
                        <dt class="text-ink-soft">Nomor pesanan</dt>
                        <dd class="font-semibold whitespace-nowrap text-ink">
                            {{ order.order_number }}
                        </dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-ink-soft">Subtotal</dt>
                        <dd class="text-ink tabular-nums">
                            {{ formatIDR(order.subtotal) }}
                        </dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-ink-soft">Ongkir</dt>
                        <dd class="text-ink tabular-nums">
                            {{ formatIDR(order.shipping_cost) }}
                        </dd>
                    </div>
                    <div
                        class="flex justify-between gap-3 border-t border-line pt-3 text-base font-semibold"
                    >
                        <dt class="text-ink">Total</dt>
                        <dd class="text-ink tabular-nums">
                            {{ formatIDR(order.total_amount) }}
                        </dd>
                    </div>
                </dl>
            </section>

            <div
                class="sticky bottom-[calc(4rem+env(safe-area-inset-bottom))] z-10 mt-auto flex flex-col gap-3 bg-brand-50 pt-3 sm:flex-row md:static md:pt-0"
            >
                <Link
                    href="/orders"
                    class="inline-flex flex-1 items-center justify-center rounded-xl bg-brand-600 px-4 py-3 text-sm font-semibold text-white transition-colors hover:bg-brand-700"
                >
                    Lihat Pesanan Saya
                </Link>
                <Link
                    href="/catalog"
                    class="inline-flex flex-1 items-center justify-center rounded-xl border border-line bg-surface px-4 py-3 text-sm font-semibold text-ink transition-colors hover:bg-brand-50 hover:text-brand-700"
                >
                    Lanjut Belanja
                </Link>
            </div>
        </div>
    </div>
</template>
