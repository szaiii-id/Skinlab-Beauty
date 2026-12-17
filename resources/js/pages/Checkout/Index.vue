<script setup lang="ts">
import AddressManager from '@/components/addresses/AddressManager.vue';
import OrderSummary from '@/components/orders/OrderSummary.vue';
import PaymentMethodSelector from '@/components/PaymentMethodSelector.vue';
import ShippingSelection from '@/components/ShippingSelection.vue';
import AppNavbarLayout from '@/layouts/app/AppNavbarLayout.vue';
import type { UserAddressRow } from '@/lib/address-types';
import type { CheckoutCartItem, CheckoutVoucher } from '@/lib/order-types';
import type { ShippingRate } from '@/lib/shipping-types';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import axios from 'axios';
import { ArrowLeft } from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { onMounted, ref } from 'vue';

defineOptions({ layout: AppNavbarLayout });

const props = withDefaults(
    defineProps<{
        items?: CheckoutCartItem[];
        subtotal?: number;
        user_address?: UserAddressRow | null;
        midtrans_client_key?: string;
        midtrans_snap_url?: string;
        available_vouchers?: CheckoutVoucher[];
    }>(),
    {
        items: () => [],
        subtotal: 0,
        user_address: null,
        midtrans_client_key: '',
        midtrans_snap_url: '',
        available_vouchers: () => [],
    },
);

const page = usePage();

// --- STATE ---
const selectedAddress = ref<UserAddressRow | null>(null);
const rawShippingRates = ref<ShippingRate[]>([]);
const selectedService = ref<ShippingRate | null>(null);
const isLoadingShipping = ref(false);
const apiError = ref('');
const selectedVoucher = ref<CheckoutVoucher | null>(null);

// Form Inertia
const form = useForm<{
    items: { variant_id: number; quantity: number }[];
    shipping_address_id: number | string;
    shipping_cost: number;
    shipping_courier: string;
    payment_method: string;
    voucher_code: string;
    notes: string;
}>({
    items: props.items.map((item) => ({
        variant_id: item.variant_id,
        quantity: item.quantity,
    })),
    shipping_address_id: '',
    shipping_cost: 0,
    shipping_courier: '',
    payment_method: 'online_payment',
    voucher_code: '',
    notes: '',
});

// --- METHODS ---
const goBack = () => {
    if (window.history.length > 1) {
        window.history.back();
    } else {
        router.visit('/');
    }
};

// 1. Voucher Actions
const applyVoucher = (voucher: CheckoutVoucher) => {
    selectedVoucher.value = voucher;
    form.voucher_code = voucher.code;
};

const removeVoucher = () => {
    selectedVoucher.value = null;
    form.voucher_code = '';
};

// 2. Shipping Actions
const fetchShippingRates = async (addressId: number) => {
    if (!addressId) return;

    isLoadingShipping.value = true;
    rawShippingRates.value = [];
    selectedService.value = null;
    apiError.value = '';

    try {
        const response = await axios.post('/api/shipping/check-rates', {
            address_id: addressId,
            items: props.items.map((item) => ({
                variant_id: item.variant_id,
                quantity: item.quantity,
            })),
        });

        const cleanRates = (response.data.rates as ShippingRate[])
            .filter((r) => Number(r.price) < 1000000)
            .sort((a, b) => Number(a.price) - Number(b.price));

        rawShippingRates.value = cleanRates;

        if (cleanRates.length > 0) {
            selectService(cleanRates[0]);
        }
    } catch (error) {
        apiError.value =
            (error as { response?: { data?: { message?: string } } }).response
                ?.data?.message || 'Failed to load shipping rates.';
    } finally {
        isLoadingShipping.value = false;
    }
};

const selectService = (service: ShippingRate) => {
    selectedService.value = service;
    form.shipping_cost = Number(service.price);
    form.shipping_courier = `${service.courier_name} - ${service.service_type}`;
};

const handleAddressSelected = (address: UserAddressRow) => {
    selectedAddress.value = address;
    form.shipping_address_id = address.id;
    fetchShippingRates(address.id);
};

// 3. Submit Order
const submitOrder = () => {
    if (!selectedAddress.value) {
        Swal.fire({
            icon: 'warning',
            title: 'Alamat belum dipilih',
            text: 'Pilih alamat pengiriman terlebih dahulu.',
            confirmButtonText: 'Mengerti',
        });
        return;
    }
    if (!selectedService.value) {
        Swal.fire({
            icon: 'warning',
            title: 'Kurir belum dipilih',
            text: 'Pilih layanan pengiriman terlebih dahulu.',
            confirmButtonText: 'Mengerti',
        });
        return;
    }

    form.post('/checkout', {
        preserveScroll: true,
        onSuccess: () => {
            if (form.payment_method === 'online_payment') {
                const flash = page.props.flash as
                    | { snap_token?: string; order_id?: number }
                    | undefined;
                const snapToken = flash?.snap_token;
                const paymentUrl = flash?.order_id
                    ? `/checkout/payment/${flash.order_id}`
                    : '/checkout/success';
                if (snapToken && window.snap) {
                    window.snap.pay(snapToken, {
                        onSuccess: () => router.visit(paymentUrl),
                        onPending: () => router.visit(paymentUrl),
                        onError: () =>
                            Swal.fire({
                                icon: 'error',
                                title: 'Pembayaran belum selesai',
                                text: 'Transaksi tidak dapat diselesaikan. Kamu dapat melanjutkannya dari halaman pembayaran pesanan.',
                                confirmButtonText: 'Mengerti',
                            }),
                        onClose: () => router.visit(paymentUrl),
                    });
                }
            } else {
                router.visit('/checkout/success');
            }
        },
        onError: (errors) => {
            if (errors.shipping_address_id)
                Swal.fire({
                    icon: 'error',
                    title: 'Alamat pengiriman tidak valid',
                    text: 'Pilih alamat pengiriman yang tersimpan di akunmu, lalu coba lagi.',
                    confirmButtonText: 'Mengerti',
                });
        },
    });
};

onMounted(() => {
    if (props.midtrans_snap_url) {
        const script = document.createElement('script');
        script.src = props.midtrans_snap_url;
        script.setAttribute('data-client-key', props.midtrans_client_key);
        document.head.appendChild(script);
    }

    if (props.user_address) handleAddressSelected(props.user_address);
});
</script>

<template>
    <Head title="Checkout - SkinLab Beauty" />

    <div
        class="min-h-screen bg-brand-50 py-4 pb-32 text-gray-900 md:py-8 lg:pb-8"
    >
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="mb-4 md:mb-6">
                <button
                    @click="goBack"
                    class="group inline-flex items-center gap-2 text-sm font-medium text-gray-500 transition-all duration-200 hover:text-brand-600"
                >
                    <div
                        class="rounded-full border border-gray-100 bg-white p-1 shadow-sm transition-colors group-hover:bg-brand-100"
                    >
                        <ArrowLeft class="h-4 w-4" />
                    </div>
                    <span>Kembali</span>
                </button>
            </div>

            <div class="mb-6 md:mb-8">
                <h1 class="mb-1 text-2xl font-bold text-gray-900 md:text-3xl">
                    Checkout
                </h1>
                <p class="text-sm text-gray-600 md:text-base">
                    Selesaikan pembelianmu dengan aman.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3 lg:gap-8">
                <div class="space-y-4 md:space-y-6 lg:col-span-2">
                    <div
                        class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm md:p-6"
                    >
                        <h2
                            class="mb-4 flex items-center gap-2 text-base font-semibold text-gray-900 md:text-lg"
                        >
                            <span
                                class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-100 text-xs font-bold text-brand-600"
                                >1</span
                            >
                            Alamat Pengiriman
                        </h2>
                        <AddressManager
                            @address-selected="handleAddressSelected"
                        />
                    </div>

                    <ShippingSelection
                        :rates="rawShippingRates"
                        :is-loading="isLoadingShipping"
                        :error="apiError"
                        :selected-service="selectedService"
                        :has-address="!!selectedAddress"
                        @select-service="selectService"
                    />

                    <div
                        class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm md:p-6"
                    >
                        <h2
                            class="mb-4 flex items-center gap-2 text-base font-semibold text-gray-900 md:text-lg"
                        >
                            <span
                                class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-100 text-xs font-bold text-brand-600"
                                >2</span
                            >
                            Metode Pembayaran
                        </h2>
                        <PaymentMethodSelector v-model="form.payment_method" />
                    </div>

                    <div
                        class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm md:p-6"
                    >
                        <h2
                            class="mb-4 flex items-center gap-2 text-base font-semibold text-gray-900 md:text-lg"
                        >
                            <span
                                class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-100 text-xs font-bold text-brand-600"
                                >3</span
                            >
                            Catatan
                            <span class="text-xs font-normal text-ink-soft"
                                >(Opsional)</span
                            >
                        </h2>
                        <textarea
                            v-model="form.notes"
                            placeholder="Example: Please pack carefully..."
                            class="w-full resize-none rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-900 transition-all focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20"
                            rows="2"
                        ></textarea>
                    </div>
                </div>

                <div class="space-y-6">
                    <OrderSummary
                        :items="items"
                        :subtotal="subtotal"
                        :shipping-cost="form.shipping_cost"
                        :available-vouchers="available_vouchers"
                        :selected-voucher="selectedVoucher"
                        :is-processing="form.processing"
                        :can-submit="!!(selectedAddress && selectedService)"
                        @apply-voucher="applyVoucher"
                        @remove-voucher="removeVoucher"
                        @submit-order="submitOrder"
                    />
                </div>
            </div>
        </div>
    </div>
</template>
