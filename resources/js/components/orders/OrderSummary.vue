<script setup lang="ts">
import { formatIDR } from '@/lib/format';
import type { CheckoutCartItem, CheckoutVoucher } from '@/lib/order-types';
import {
    AlertCircle,
    Check,
    ChevronDown,
    Loader2,
    Ticket,
    X,
} from 'lucide-vue-next';
import { computed, onMounted, onUnmounted, ref } from 'vue';

const props = withDefaults(
    defineProps<{
        items?: CheckoutCartItem[];
        subtotal?: number;
        shippingCost?: number;
        availableVouchers?: CheckoutVoucher[];
        selectedVoucher?: CheckoutVoucher | null;
        isProcessing?: boolean;
        canSubmit?: boolean;
    }>(),
    {
        items: () => [],
        subtotal: 0,
        shippingCost: 0,
        availableVouchers: () => [],
        selectedVoucher: null,
        isProcessing: false,
        canSubmit: false,
    },
);

const emit = defineEmits(['apply-voucher', 'remove-voucher', 'submit-order']);

// State untuk Custom Dropdown
const isDropdownOpen = ref(false);
const dropdownRef = ref<HTMLElement | null>(null);

// Helper Currency

// Cek Kelayakan Voucher
const isVoucherEligible = (voucher: CheckoutVoucher) => {
    const minSpend = Number(voucher.reward.min_spend) || 0;
    return props.subtotal >= minSpend;
};

// Voucher Logic
const voucherDiscount = computed(() => {
    if (!props.selectedVoucher) return 0;
    if (!isVoucherEligible(props.selectedVoucher)) return 0; // Safety check

    const reward = props.selectedVoucher.reward;
    const value = Number(reward.value);
    const type = (reward.type || '').toLowerCase();

    let discount = 0;
    if (type.includes('fixed')) {
        discount = value;
    } else {
        discount = (props.subtotal * value) / 100;
    }

    return Math.min(discount, props.subtotal);
});

const finalTotal = computed(() => {
    const total = props.subtotal + props.shippingCost - voucherDiscount.value;
    return total > 0 ? total : 0;
});

// --- ACTIONS ---
const toggleDropdown = () => {
    if (props.availableVouchers.length > 0) {
        isDropdownOpen.value = !isDropdownOpen.value;
    }
};

const selectVoucher = (voucher: CheckoutVoucher) => {
    if (isVoucherEligible(voucher)) {
        emit('apply-voucher', voucher);
        isDropdownOpen.value = false;
    }
};

// Klik di luar dropdown untuk menutup
const handleClickOutside = (event: MouseEvent) => {
    if (
        dropdownRef.value &&
        event.target instanceof Node &&
        !dropdownRef.value.contains(event.target)
    ) {
        isDropdownOpen.value = false;
    }
};

onMounted(() => document.addEventListener('click', handleClickOutside));
onUnmounted(() => document.removeEventListener('click', handleClickOutside));
</script>

<template>
    <div
        class="sticky top-6 z-20 rounded-lg border border-gray-200 bg-white p-6 shadow-sm"
    >
        <h2 class="mb-4 text-lg font-semibold text-gray-900">
            Ringkasan Pesanan
        </h2>

        <div
            class="custom-scrollbar mb-6 max-h-80 space-y-4 overflow-y-auto pr-2"
        >
            <div
                v-for="item in items"
                :key="item.variant_id"
                class="flex gap-3 border-b border-gray-50 py-2 last:border-0"
            >
                <div
                    class="h-16 w-16 flex-shrink-0 overflow-hidden rounded-lg border border-gray-200 bg-gray-100"
                >
                    <img
                        :src="item.image_url || '/images/placeholder.svg'"
                        class="h-full w-full object-cover"
                    />
                </div>

                <div class="flex min-w-0 flex-1 flex-col justify-center">
                    <span
                        v-if="item.brand"
                        class="mb-0.5 text-xs font-bold tracking-wider text-gray-400 uppercase"
                    >
                        {{ item.brand }}
                    </span>
                    <p
                        class="truncate text-sm leading-tight font-bold text-gray-900"
                    >
                        {{ item.name }}
                    </p>
                    <p class="mt-1 text-xs text-gray-500">
                        Variant:
                        <span class="font-medium text-gray-700">{{
                            item.volume
                        }}</span>
                        • Qty: {{ item.quantity }}
                    </p>
                </div>

                <div class="flex flex-col items-end justify-center">
                    <p class="text-sm font-bold text-gray-900">
                        {{ formatIDR(Number(item.price) * item.quantity) }}
                    </p>
                    <p
                        v-if="item.has_discount"
                        class="mt-0.5 text-xs text-gray-400 line-through"
                    >
                        {{
                            formatIDR(
                                Number(item.original_price) * item.quantity,
                            )
                        }}
                    </p>
                </div>
            </div>
        </div>

        <div class="border-t border-gray-200 pt-4" ref="dropdownRef">
            <h3
                class="mb-2 flex items-center gap-1 text-sm font-semibold text-gray-800"
            >
                <Ticket class="h-4 w-4 text-brand-600" /> Vouchers
            </h3>

            <div
                v-if="selectedVoucher"
                class="animate-fade-in mb-2 flex items-center justify-between rounded-lg border border-emerald-200 bg-emerald-50 p-3 transition-all"
            >
                <div v-if="isVoucherEligible(selectedVoucher)">
                    <p class="text-sm font-bold text-emerald-800">
                        {{ selectedVoucher.reward.name }}
                    </p>
                    <p class="text-xs text-emerald-600">
                        Applied: -{{ formatIDR(voucherDiscount) }}
                    </p>
                </div>
                <div v-else class="flex items-center gap-2">
                    <AlertCircle class="h-4 w-4 text-amber-500" />
                    <div>
                        <p class="text-xs font-bold text-amber-700">
                            Belanja minimum belum terpenuhi
                        </p>
                        <p class="text-xs text-amber-600">Tambah item lagi</p>
                    </div>
                </div>
                <button
                    @click="$emit('remove-voucher')"
                    class="rounded-full p-1 text-emerald-600 transition-all hover:bg-white hover:text-red-500"
                    title="Remove Voucher"
                >
                    <X class="h-4 w-4" />
                </button>
            </div>

            <div v-else class="relative">
                <div
                    @click="toggleDropdown"
                    class="flex w-full cursor-pointer items-center justify-between rounded-lg border border-gray-300 bg-gray-50 px-4 py-2.5 text-sm text-gray-700 transition-all duration-200 hover:border-brand-400 hover:bg-white"
                    :class="{
                        'border-brand-400 ring-2 ring-brand-100':
                            isDropdownOpen,
                    }"
                >
                    <span v-if="availableVouchers.length > 0"
                        >Pilih Voucher yang Tersedia</span
                    >
                    <span v-else class="text-gray-400 italic"
                        >Tidak ada voucher tersedia</span
                    >
                    <ChevronDown
                        class="h-4 w-4 text-gray-400 duration-200"
                        :class="{ 'rotate-180': isDropdownOpen }"
                    />
                </div>

                <transition
                    enter-active-class="transition ease-out duration-100"
                    enter-from-class="transform opacity-0 scale-95"
                    enter-to-class="transform opacity-100 scale-100"
                    leave-active-class="transition ease-in duration-75"
                    leave-from-class="transform opacity-100 scale-100"
                    leave-to-class="transform opacity-0 scale-95"
                >
                    <div
                        v-if="isDropdownOpen && availableVouchers.length > 0"
                        class="ring-opacity-5 custom-scrollbar absolute z-50 mt-1 max-h-60 w-full overflow-auto rounded-lg bg-white py-1 text-base shadow-xl ring-1 ring-black focus:outline-none sm:text-sm"
                    >
                        <div
                            v-for="v in availableVouchers"
                            :key="v.id"
                            @click="selectVoucher(v)"
                            class="relative cursor-pointer border-b border-gray-50 py-3 pr-4 pl-4 transition-colors select-none last:border-0"
                            :class="[
                                isVoucherEligible(v)
                                    ? 'hover:bg-brand-50'
                                    : 'cursor-not-allowed bg-gray-50 opacity-70',
                            ]"
                        >
                            <div class="flex items-start justify-between">
                                <div>
                                    <span
                                        class="block truncate font-medium"
                                        :class="
                                            isVoucherEligible(v)
                                                ? 'text-gray-900'
                                                : 'text-gray-500'
                                        "
                                    >
                                        {{ v.reward.name }}
                                    </span>

                                    <span
                                        v-if="!isVoucherEligible(v)"
                                        class="mt-0.5 flex items-center gap-1 text-xs font-medium text-brand-600"
                                    >
                                        <AlertCircle class="h-3 w-3" />
                                        Min. spend
                                        {{ formatIDR(v.reward.min_spend) }}
                                    </span>
                                    <span v-else class="text-xs text-gray-500">
                                        Click to apply
                                    </span>
                                </div>

                                <Check
                                    v-if="isVoucherEligible(v)"
                                    class="hidden h-4 w-4 text-brand-600 group-hover:block"
                                />
                            </div>
                        </div>
                    </div>
                </transition>
            </div>
        </div>

        <div class="mt-4 space-y-2 border-t border-gray-200 pt-4">
            <div class="flex justify-between text-sm">
                <span class="text-gray-600">Subtotal</span>
                <span class="font-bold text-gray-900">{{
                    formatIDR(subtotal)
                }}</span>
            </div>

            <div class="flex justify-between text-sm">
                <span class="text-gray-600">Ongkir</span>
                <span class="font-bold text-gray-900">{{
                    shippingCost ? formatIDR(shippingCost) : '-'
                }}</span>
            </div>

            <div
                v-if="selectedVoucher && isVoucherEligible(selectedVoucher)"
                class="flex animate-pulse justify-between text-sm text-emerald-600"
            >
                <span class="font-bold">Diskon</span>
                <span class="font-bold">-{{ formatIDR(voucherDiscount) }}</span>
            </div>

            <div
                class="mt-2 flex items-center justify-between border-t border-gray-200 pt-4"
            >
                <span class="text-lg font-bold text-gray-900"
                    >Total Pembayaran</span
                >
                <span
                    class="text-2xl font-black tracking-tight text-brand-600"
                    >{{ formatIDR(finalTotal) }}</span
                >
            </div>
        </div>

        <div class="mt-6">
            <button
                @click="$emit('submit-order')"
                :disabled="isProcessing || !canSubmit"
                class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-600 py-4 font-bold text-white shadow-md transition-all hover:shadow-lg active:scale-95 disabled:scale-100 disabled:cursor-not-allowed disabled:from-gray-300 disabled:to-gray-400 disabled:shadow-none"
            >
                <Loader2 v-if="isProcessing" class="h-5 w-5 animate-spin" />
                <span v-else>Bayar Sekarang</span>
            </button>
        </div>
    </div>
</template>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    width: 4px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: #f1f1f1;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #d1d5db;
    border-radius: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #9ca3af;
}

.animate-fade-in {
    animation: fadeIn 0.3s ease-in-out;
}
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-5px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
