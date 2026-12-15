<script setup lang="ts">
import type { CartStockStatus } from '@/composables/useCartPage';
import { formatIDR } from '@/lib/format';
import type { CartItemRow } from '@/lib/order-types';
import { Link } from '@inertiajs/vue3';
import {
    CheckCircle2,
    Eye,
    Minus,
    Package,
    Plus,
    Store,
    Tag,
    Trash2,
} from 'lucide-vue-next';

/** Desktop (>=sm) cart item card. Extracted verbatim from pages/Cart/Index.vue. */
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
        class="group relative hidden flex-row gap-6 overflow-hidden rounded-[2rem] border border-gray-100 bg-white p-5 shadow-sm transition-all duration-300 hover:shadow-lg sm:flex"
        :class="{
            'bg-rose-50/20 ring-2 ring-rose-100': selected,
        }"
    >
        <div
            class="relative flex h-auto w-40 shrink-0 items-center justify-center rounded-2xl border-r border-gray-100 bg-[#F9FAFB] p-4 transition-colors group-hover:border-rose-100"
        >
            <img
                :src="getImageUrl(item.image_url)"
                :alt="item.name"
                class="h-full w-full object-contain mix-blend-multiply"
            />
            <div
                v-if="item.stock <= 0"
                class="absolute inset-0 flex items-center justify-center bg-white/80 backdrop-blur-[1px]"
            >
                <span
                    class="rounded bg-gray-900 px-2 py-1 text-[10px] font-bold text-white uppercase"
                    >Sold Out</span
                >
            </div>
        </div>

        <div class="flex min-w-0 flex-1 flex-col justify-center gap-2">
            <div class="flex items-start justify-between gap-4">
                <div class="min-w-0 flex-1">
                    <div class="mb-1 flex items-center gap-2">
                        <Store class="h-3 w-3 text-rose-400" />
                        <span
                            v-if="item.brand_name"
                            class="text-[10px] font-extrabold tracking-wider text-gray-400 uppercase"
                            >{{ item.brand_name }}</span
                        >
                    </div>
                    <Link
                        :href="`/products/${item.product_slug}/${item.product_id}`"
                        class="mb-1 block truncate text-xl leading-tight font-black text-gray-900 transition-colors hover:text-rose-600"
                    >
                        {{ item.name }}
                    </Link>
                    <div class="flex flex-wrap items-center gap-2">
                        <span
                            class="flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-2.5 py-1 text-xs font-medium text-gray-600 shadow-sm"
                        >
                            <Package class="h-3.5 w-3.5 text-gray-400" />
                            {{ item.volume }}
                        </span>
                        <div
                            v-if="item.tags && item.tags.length > 0"
                            class="flex flex-wrap gap-1.5"
                        >
                            <span
                                v-for="tag in (item.tags || []).slice(0, 2)"
                                :key="tag"
                                class="flex items-center gap-1 rounded border border-indigo-100 bg-indigo-50 px-2 py-0.5 text-[9px] font-bold text-indigo-600 uppercase"
                            >
                                <Tag class="h-3 w-3" />
                                {{ tag }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="shrink-0 text-right">
                    <p
                        class="mb-0.5 text-[10px] font-bold tracking-wide text-gray-400 uppercase"
                    >
                        Subtotal
                    </p>
                    <div
                        v-if="
                            Number(item.final_price) < Number(item.price) &&
                            Number(item.final_price) > 0
                        "
                        class="flex flex-col items-end"
                    >
                        <span
                            v-if="item.discount_type === 'fixed'"
                            class="mb-1 rounded bg-blue-600 px-2 py-0.5 text-[9px] font-bold text-white shadow-sm"
                        >
                            SAVE
                            {{
                                formatIDR(getSavedAmount(item) * item.quantity)
                            }}
                        </span>
                        <span
                            v-else-if="getDiscountPercent(item) > 0"
                            class="mb-1 animate-pulse rounded bg-rose-500 px-2 py-0.5 text-[9px] font-bold text-white shadow-sm"
                        >
                            {{ getDiscountPercent(item) }}% OFF
                        </span>
                        <span
                            class="text-xs text-gray-400 line-through decoration-rose-300"
                        >
                            {{ formatIDR(Number(item.price) * item.quantity) }}
                        </span>
                        <span
                            class="text-xl font-black tracking-tight text-rose-600"
                        >
                            {{
                                formatIDR(
                                    Number(item.final_price) * item.quantity,
                                )
                            }}
                        </span>
                    </div>
                    <div v-else>
                        <span
                            class="text-xl font-black tracking-tight text-gray-900"
                        >
                            {{ formatIDR(Number(item.price) * item.quantity) }}
                        </span>
                    </div>
                </div>
            </div>

            <div
                class="mt-1 flex w-fit items-center gap-1.5 rounded-lg border px-2.5 py-1 text-[10px] font-bold tracking-wide uppercase"
                :class="[
                    getStockStatus(item.stock).color,
                    getStockStatus(item.stock).bg,
                    getStockStatus(item.stock).animate ? 'animate-pulse' : '',
                ]"
            >
                <component
                    :is="getStockStatus(item.stock).icon"
                    class="h-3.5 w-3.5"
                />
                {{ getStockStatus(item.stock).label }}
            </div>
        </div>

        <div
            class="flex w-56 flex-col justify-center gap-3 rounded-r-xl border-l border-gray-100 bg-gray-50/30 py-2 pr-4 pl-6"
        >
            <div
                class="flex items-center justify-between rounded-xl border border-gray-200 bg-white p-1 shadow-sm"
            >
                <button
                    @click="
                        $emit('update-quantity', variantId, item.quantity - 1)
                    "
                    :disabled="item.quantity <= 1"
                    class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-600 transition-colors hover:bg-rose-50 hover:text-rose-600 disabled:opacity-30"
                >
                    <Minus class="h-4 w-4" />
                </button>
                <span class="w-8 text-center text-sm font-bold text-gray-900">{{
                    item.quantity
                }}</span>
                <button
                    @click="
                        $emit('update-quantity', variantId, item.quantity + 1)
                    "
                    :disabled="item.quantity >= item.stock"
                    class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-600 transition-colors hover:bg-rose-50 hover:text-rose-600 disabled:opacity-30"
                >
                    <Plus class="h-4 w-4" />
                </button>
            </div>

            <div class="flex justify-end gap-2">
                <Link
                    :href="`/products/${item.product_slug}/${item.product_id}`"
                    class="flex flex-1 items-center justify-center rounded-xl border border-gray-200 bg-white p-2.5 text-gray-400 shadow-sm transition-all hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600"
                    title="View Details"
                >
                    <Eye class="h-4 w-4" />
                </Link>

                <button
                    @click="$emit('remove', variantId)"
                    class="flex flex-1 items-center justify-center rounded-xl border border-gray-200 bg-white p-2.5 text-gray-400 shadow-sm transition-all hover:border-red-200 hover:bg-red-50 hover:text-red-600"
                    title="Remove Item"
                >
                    <Trash2 class="h-4 w-4" />
                </button>
            </div>
        </div>

        <label
            class="group/chk flex w-20 shrink-0 cursor-pointer flex-col items-center justify-center border-l border-gray-200 bg-gray-50 transition-colors hover:bg-rose-50/50"
        >
            <input
                type="checkbox"
                :checked="selected"
                @change="$emit('toggle-select', variantId)"
                class="hidden"
            />
            <div
                class="flex h-10 w-10 items-center justify-center rounded-xl border-2 bg-white shadow-sm transition-all duration-300"
                :class="
                    selected
                        ? 'scale-110 border-rose-500 shadow-rose-200'
                        : 'border-gray-300 group-hover/chk:border-rose-400'
                "
            >
                <CheckCircle2 v-if="selected" class="h-6 w-6 text-rose-500" />
            </div>
            <span
                class="mt-2 text-[10px] font-bold text-gray-400 uppercase transition-colors group-hover/chk:text-rose-500"
                >Select</span
            >
        </label>
    </div>
</template>
