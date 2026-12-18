<script setup lang="ts">
import type { CartStockStatus } from '@/composables/useCartPage';
import { formatIDR } from '@/lib/format';
import type { CartItemRow } from '@/lib/order-types';
import { Link } from '@inertiajs/vue3';
import { CheckCircle2, Minus, Plus, Store, Trash2 } from 'lucide-vue-next';

/** Mobile (<sm) cart item card. Extracted verbatim from pages/Cart/Index.vue. */
defineProps<{
    item: CartItemRow;
    variantId: string;
    selected: boolean;
    getImageUrl: (path?: string | null) => string;
    getStockStatus: (stock: number) => CartStockStatus;
    getDiscountPercent: (item: CartItemRow) => number;
    getSavedAmount: (item: CartItemRow) => number;
}>();

defineEmits<{
    'toggle-select': [id: string];
    'update-quantity': [id: string, quantity: number];
    remove: [id: string];
}>();
</script>

<template>
    <div
        class="relative block overflow-hidden rounded-2xl border border-gray-100 bg-white p-4 shadow-sm transition-all hover:shadow-md sm:hidden"
        :class="{
            'bg-brand-50/10 ring-1 ring-brand-200': selected,
        }"
    >
        <div class="flex gap-3">
            <div class="flex shrink-0 items-center justify-center self-center">
                <label class="-ml-1 cursor-pointer p-1">
                    <input
                        type="checkbox"
                        :checked="selected"
                        @change="$emit('toggle-select', variantId)"
                        class="hidden"
                    />
                    <div
                        class="flex h-6 w-6 items-center justify-center rounded-full border-2 border-gray-300 shadow-sm transition-all"
                        :class="
                            selected
                                ? 'border-brand-500 bg-brand-500'
                                : 'bg-white'
                        "
                    >
                        <CheckCircle2
                            v-if="selected"
                            class="h-4 w-4 text-white"
                        />
                    </div>
                </label>
            </div>

            <div
                class="relative h-20 w-20 shrink-0 overflow-hidden rounded-xl border border-gray-100 bg-[#F9FAFB]"
            >
                <img
                    :src="getImageUrl(item.image_url)"
                    :alt="item.name"
                    class="h-full w-full object-contain mix-blend-multiply"
                />
                <div
                    v-if="item.stock <= 0"
                    class="absolute inset-0 flex items-center justify-center bg-white/80"
                >
                    <span
                        class="rounded bg-gray-900 px-2 py-1 text-xs font-bold text-white uppercase"
                        >Habis</span
                    >
                </div>
            </div>

            <div class="flex min-w-0 flex-1 flex-col justify-between">
                <div>
                    <div class="mb-1 flex items-center gap-1">
                        <Store class="h-3 w-3 text-brand-400" />
                        <span
                            v-if="item.brand_name"
                            class="truncate text-xs font-bold text-gray-400 uppercase"
                            >{{ item.brand_name }}</span
                        >
                    </div>
                    <Link
                        :href="`/products/${item.product_slug}/${item.product_id}`"
                        class="line-clamp-2 text-sm leading-tight font-bold text-gray-900 hover:text-brand-600"
                    >
                        {{ item.name }}
                    </Link>
                </div>

                <div class="mt-1">
                    <div
                        v-if="
                            Number(item.final_price) < Number(item.price) &&
                            Number(item.final_price) > 0
                        "
                    >
                        <div class="flex items-center gap-1">
                            <span class="text-xs text-gray-400 line-through">{{
                                formatIDR(item.price)
                            }}</span>
                            <span
                                class="rounded bg-brand-50 px-1 text-xs font-bold text-brand-600"
                                >-{{ getDiscountPercent(item) }}%</span
                            >
                        </div>
                        <div class="text-sm font-black text-brand-600">
                            {{ formatIDR(item.final_price) }}
                        </div>
                    </div>
                    <div v-else class="text-sm font-black text-gray-900">
                        {{ formatIDR(item.price) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="my-3 h-px bg-gray-100"></div>

        <div class="flex items-center justify-between">
            <div
                class="flex items-center gap-1 rounded border px-2 py-1 text-xs font-bold uppercase"
                :class="[
                    getStockStatus(item.stock).color,
                    getStockStatus(item.stock).bg,
                ]"
            >
                <component
                    :is="getStockStatus(item.stock).icon"
                    class="h-3 w-3"
                />
                {{ getStockStatus(item.stock).label }}
            </div>

            <div class="flex items-center gap-3">
                <button
                    @click="$emit('remove', variantId)"
                    class="p-1.5 text-gray-400 hover:text-red-500"
                    aria-label="Hapus item dari keranjang"
                    title="Hapus item dari keranjang"
                >
                    <Trash2 class="h-4 w-4" />
                </button>

                <div
                    class="flex items-center rounded-lg border border-gray-200 bg-gray-50 p-0.5"
                >
                    <button
                        @click="
                            $emit(
                                'update-quantity',
                                variantId,
                                item.quantity - 1,
                            )
                        "
                        :disabled="item.quantity <= 1"
                        class="flex h-7 w-7 items-center justify-center rounded bg-white text-gray-600 shadow-sm disabled:opacity-50"
                        aria-label="Kurangi jumlah"
                    >
                        <Minus class="h-3 w-3" />
                    </button>
                    <span
                        class="w-8 text-center text-xs font-bold text-gray-800"
                        >{{ item.quantity }}</span
                    >
                    <button
                        @click="
                            $emit(
                                'update-quantity',
                                variantId,
                                item.quantity + 1,
                            )
                        "
                        :disabled="item.quantity >= item.stock"
                        class="flex h-7 w-7 items-center justify-center rounded bg-white text-gray-600 shadow-sm disabled:opacity-50"
                        aria-label="Tambah jumlah"
                    >
                        <Plus class="h-3 w-3" />
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
