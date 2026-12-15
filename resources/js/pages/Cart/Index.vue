<script setup lang="ts">
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import { formatIDR } from '@/lib/format';
import type { CartItemRow } from '@/lib/order-types';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import {
    AlertCircle,
    ArrowRight,
    CheckCircle2,
    Eye,
    Minus,
    Package,
    PackageCheck,
    PackageX,
    Plus,
    ShoppingCart,
    Store,
    Tag,
    Trash2,
} from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { computed, onMounted, onUnmounted, ref } from 'vue';

defineOptions({ layout: DashboardLayout });

const props = withDefaults(
    defineProps<{
        cart?: Record<string, CartItemRow>;
    }>(),
    { cart: () => ({}) },
);

// --- INFINITE SCROLL ---
const ITEMS_PER_PAGE = 6;
const displayLimit = ref(ITEMS_PER_PAGE);
const observerTarget = ref<HTMLElement | null>(null);
let observer: IntersectionObserver | null = null;

const allCartEntries = computed(() => Object.entries(props.cart || {}));
const visibleCart = computed(() =>
    Object.fromEntries(allCartEntries.value.slice(0, displayLimit.value)),
);
const hasMoreItems = computed(
    () => displayLimit.value < allCartEntries.value.length,
);

const loadMore = () => {
    if (hasMoreItems.value)
        setTimeout(() => {
            displayLimit.value += ITEMS_PER_PAGE;
        }, 300);
};

onMounted(() => {
    observer = new IntersectionObserver(
        (entries) => {
            if (entries[0].isIntersecting && hasMoreItems.value) loadMore();
        },
        { rootMargin: '100px' },
    );
    if (observerTarget.value) observer.observe(observerTarget.value);
});
onUnmounted(() => {
    if (observer) observer.disconnect();
});

// --- LOGIC ---
const selectedItems = ref<Set<string | number>>(
    new Set(Object.keys(props.cart || {})),
);
const getImageUrl = (path?: string | null) =>
    path
        ? path.startsWith('http')
            ? path
            : `/storage/${path}`
        : '/images/default-product.png';

const cartTotal = computed(() => {
    let total = 0;
    Object.entries(props.cart || {}).forEach(([variantId, item]) => {
        if (selectedItems.value.has(variantId)) {
            const price = item.final_price || item.price;
            total += Number(price) * item.quantity;
        }
    });
    return total;
});

const cartItemsCount = computed(() => Object.keys(props.cart || {}).length);
const selectedItemsCount = computed(() => selectedItems.value.size);
const isAllSelected = computed(
    () =>
        selectedItemsCount.value === cartItemsCount.value &&
        cartItemsCount.value > 0,
);

// Helper Stok
const getStockStatus = (stock: number) => {
    if (stock <= 0)
        return {
            label: 'Sold Out',
            color: 'text-gray-400',
            bg: 'bg-gray-100 border-gray-200',
            icon: PackageX,
        };
    if (stock < 5)
        return {
            label: `Hurry! Only ${stock} left`,
            color: 'text-orange-600',
            bg: 'bg-orange-50 border-orange-100',
            icon: AlertCircle,
            animate: true,
        };
    return {
        label: 'In Stock',
        color: 'text-emerald-600',
        bg: 'bg-emerald-50 border-emerald-100',
        icon: PackageCheck,
    };
};

const getDiscountPercent = (item: CartItemRow) => {
    if (
        !item.final_price ||
        item.final_price === 0 ||
        item.final_price >= item.price
    )
        return 0;
    return Math.round(
        ((Number(item.price) - Number(item.final_price)) / Number(item.price)) *
            100,
    );
};

const getSavedAmount = (item: CartItemRow) => {
    const price = Number(item.price) || 0;
    const finalPrice = Number(item.final_price) || 0;
    if (finalPrice === 0 || finalPrice >= price) return 0;
    return price - finalPrice;
};

// --- ACTIONS ---
const toggleSelectAll = () => {
    selectedItems.value = isAllSelected.value
        ? new Set()
        : new Set(Object.keys(props.cart || {}));
};
const toggleSelectItem = (id: string | number) => {
    if (selectedItems.value.has(id)) {
        selectedItems.value.delete(id);
    } else {
        selectedItems.value.add(id);
    }
};
const isSelected = (id: string | number) => selectedItems.value.has(String(id));

const updateQuantity = (variantId: string | number, quantity: number) => {
    if (quantity < 1) return;
    router.patch(`/cart/${variantId}`, { quantity }, { preserveScroll: true });
};

const removeFromCart = (variantId: string | number) => {
    Swal.fire({
        title: 'Remove Item?',
        text: 'Remove this item from your cart?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#f43f5e',
        confirmButtonText: 'Yes, remove',
        cancelButtonText: 'No',
        customClass: { popup: 'rounded-2xl' },
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/cart/${variantId}`, { preserveScroll: true });
            selectedItems.value.delete(variantId);
        }
    });
};

const checkout = () => {
    const user = usePage().props.auth.user;
    if (user && user.is_banned) {
        return Swal.fire({
            icon: 'error',
            title: 'Account Restricted',
            text: 'Your purchasing privileges have been suspended.',
            confirmButtonColor: '#e11d48',
            confirmButtonText: 'Contact Support',
            background: '#fff',
            customClass: { popup: 'rounded-2xl shadow-xl' },
        });
    }
    if (selectedItemsCount.value === 0)
        return Swal.fire(
            'Select Items',
            'Please select at least 1 item.',
            'info',
        );
    const items = Array.from(selectedItems.value);
    const qtyMap: Record<string, number> = {};
    items.forEach((id) => {
        if (props.cart[String(id)])
            qtyMap[String(id)] = props.cart[String(id)].quantity;
    });
    router.get('/checkout', { items, quantity: qtyMap, from_cart: true });
};
</script>

<template>
    <Head title="Shopping Cart" />

    <div class="min-h-screen bg-[#F8F9FA] py-6 pb-40 sm:py-12 sm:pb-12">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div
                class="mb-6 flex items-end justify-between border-b border-gray-200 pb-4 sm:mb-8"
            >
                <div>
                    <h1
                        class="text-2xl font-black tracking-tight text-gray-900 sm:text-3xl"
                    >
                        Shopping Cart
                    </h1>
                    <p class="text-xs font-medium text-gray-500 sm:text-base">
                        {{ cartItemsCount }} items ready for checkout
                    </p>
                </div>
            </div>

            <div
                v-if="cartItemsCount === 0"
                class="rounded-[2.5rem] border border-gray-100 bg-white p-10 text-center shadow-sm sm:p-20"
            >
                <div
                    class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-rose-50 sm:h-24 sm:w-24"
                >
                    <ShoppingCart
                        class="h-8 w-8 text-rose-400 sm:h-10 sm:w-10"
                    />
                </div>
                <h3 class="mb-2 text-xl font-bold text-gray-900 sm:text-2xl">
                    Your cart is empty
                </h3>
                <button
                    @click="router.get('/catalog')"
                    class="mt-6 inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-rose-500 to-pink-600 px-6 py-3 text-sm font-bold text-white transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-rose-200 sm:px-8 sm:py-3.5 sm:text-base"
                >
                    Start Shopping <ArrowRight class="h-4 w-4" />
                </button>
            </div>

            <div v-else class="space-y-4 sm:space-y-6">
                <div
                    class="sticky top-4 z-20 flex items-center justify-between rounded-2xl border border-gray-100 bg-white p-3 shadow-sm ring-1 ring-black/5 sm:p-4"
                >
                    <div
                        class="rounded-xl border border-rose-100 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-600 sm:px-4 sm:py-2 sm:text-sm"
                    >
                        Total:
                        <span class="ml-1 text-sm sm:text-lg">{{
                            formatIDR(cartTotal)
                        }}</span>
                    </div>

                    <label
                        class="group flex cursor-pointer items-center gap-2 border-l border-gray-200 pl-3 select-none sm:gap-3 sm:pl-4"
                    >
                        <span
                            class="text-xs font-bold text-gray-600 transition-colors group-hover:text-rose-600 sm:text-base"
                            >Select All
                            <span class="hidden sm:inline"
                                >({{ selectedItemsCount }})</span
                            ></span
                        >
                        <input
                            type="checkbox"
                            :checked="isAllSelected"
                            @change="toggleSelectAll"
                            class="hidden"
                        />
                        <div
                            class="flex h-6 w-6 items-center justify-center rounded-lg border-2 transition-all duration-300 sm:h-8 sm:w-8 sm:rounded-xl"
                            :class="
                                isAllSelected
                                    ? 'scale-110 border-rose-500 bg-white shadow-md'
                                    : 'border-gray-300 bg-white group-hover:border-rose-300'
                            "
                        >
                            <CheckCircle2
                                v-if="isAllSelected"
                                class="h-4 w-4 text-rose-500 sm:h-5 sm:w-5"
                            />
                        </div>
                    </label>
                </div>

                <div class="space-y-4 sm:space-y-5">
                    <div
                        v-for="(item, variantId) in visibleCart"
                        :key="variantId"
                    >
                        <div
                            class="relative block overflow-hidden rounded-2xl border border-gray-100 bg-white p-4 shadow-sm transition-all hover:shadow-md sm:hidden"
                            :class="{
                                'bg-rose-50/10 ring-1 ring-rose-200':
                                    isSelected(variantId),
                            }"
                        >
                            <div class="flex gap-3">
                                <div
                                    class="flex shrink-0 items-center justify-center self-center"
                                >
                                    <label class="-ml-1 cursor-pointer p-1">
                                        <input
                                            type="checkbox"
                                            :checked="isSelected(variantId)"
                                            @change="
                                                toggleSelectItem(variantId)
                                            "
                                            class="hidden"
                                        />
                                        <div
                                            class="flex h-6 w-6 items-center justify-center rounded-full border-2 border-gray-300 shadow-sm transition-all"
                                            :class="
                                                isSelected(variantId)
                                                    ? 'border-rose-500 bg-rose-500'
                                                    : 'bg-white'
                                            "
                                        >
                                            <CheckCircle2
                                                v-if="isSelected(variantId)"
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
                                        class="absolute inset-0 flex items-center justify-center bg-white/80 backdrop-blur-[1px]"
                                    >
                                        <span
                                            class="rounded bg-gray-900 px-2 py-1 text-[9px] font-bold text-white uppercase"
                                            >Habis</span
                                        >
                                    </div>
                                </div>

                                <div
                                    class="flex min-w-0 flex-1 flex-col justify-between"
                                >
                                    <div>
                                        <div
                                            class="mb-1 flex items-center gap-1"
                                        >
                                            <Store
                                                class="h-3 w-3 text-rose-400"
                                            />
                                            <span
                                                v-if="item.brand_name"
                                                class="truncate text-[9px] font-bold text-gray-400 uppercase"
                                                >{{ item.brand_name }}</span
                                            >
                                        </div>
                                        <Link
                                            :href="`/products/${item.product_slug}/${item.product_id}`"
                                            class="line-clamp-2 text-sm leading-tight font-bold text-gray-900 hover:text-rose-600"
                                        >
                                            {{ item.name }}
                                        </Link>
                                    </div>

                                    <div class="mt-1">
                                        <div
                                            v-if="
                                                Number(item.final_price) <
                                                    Number(item.price) &&
                                                Number(item.final_price) > 0
                                            "
                                        >
                                            <div
                                                class="flex items-center gap-1"
                                            >
                                                <span
                                                    class="text-[10px] text-gray-400 line-through"
                                                    >{{
                                                        formatIDR(item.price)
                                                    }}</span
                                                >
                                                <span
                                                    class="rounded bg-rose-50 px-1 text-[9px] font-bold text-rose-600"
                                                    >-{{
                                                        getDiscountPercent(
                                                            item,
                                                        )
                                                    }}%</span
                                                >
                                            </div>
                                            <div
                                                class="text-sm font-black text-rose-600"
                                            >
                                                {{
                                                    formatIDR(item.final_price)
                                                }}
                                            </div>
                                        </div>
                                        <div
                                            v-else
                                            class="text-sm font-black text-gray-900"
                                        >
                                            {{ formatIDR(item.price) }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="my-3 h-px bg-gray-100"></div>

                            <div class="flex items-center justify-between">
                                <div
                                    class="flex items-center gap-1 rounded border px-2 py-1 text-[9px] font-bold uppercase"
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
                                        @click="removeFromCart(variantId)"
                                        class="p-1.5 text-gray-400 hover:text-red-500"
                                    >
                                        <Trash2 class="h-4 w-4" />
                                    </button>

                                    <div
                                        class="flex items-center rounded-lg border border-gray-200 bg-gray-50 p-0.5"
                                    >
                                        <button
                                            @click="
                                                updateQuantity(
                                                    variantId,
                                                    item.quantity - 1,
                                                )
                                            "
                                            :disabled="item.quantity <= 1"
                                            class="flex h-7 w-7 items-center justify-center rounded bg-white text-gray-600 shadow-sm disabled:opacity-50"
                                        >
                                            <Minus class="h-3 w-3" />
                                        </button>
                                        <span
                                            class="w-8 text-center text-xs font-bold text-gray-800"
                                            >{{ item.quantity }}</span
                                        >
                                        <button
                                            @click="
                                                updateQuantity(
                                                    variantId,
                                                    item.quantity + 1,
                                                )
                                            "
                                            :disabled="
                                                item.quantity >= item.stock
                                            "
                                            class="flex h-7 w-7 items-center justify-center rounded bg-white text-gray-600 shadow-sm disabled:opacity-50"
                                        >
                                            <Plus class="h-3 w-3" />
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div
                            class="group relative hidden flex-row gap-6 overflow-hidden rounded-[2rem] border border-gray-100 bg-white p-5 shadow-sm transition-all duration-300 hover:shadow-lg sm:flex"
                            :class="{
                                'bg-rose-50/20 ring-2 ring-rose-100':
                                    isSelected(variantId),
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

                            <div
                                class="flex min-w-0 flex-1 flex-col justify-center gap-2"
                            >
                                <div
                                    class="flex items-start justify-between gap-4"
                                >
                                    <div class="min-w-0 flex-1">
                                        <div
                                            class="mb-1 flex items-center gap-2"
                                        >
                                            <Store
                                                class="h-3 w-3 text-rose-400"
                                            />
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
                                        <div
                                            class="flex flex-wrap items-center gap-2"
                                        >
                                            <span
                                                class="flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-2.5 py-1 text-xs font-medium text-gray-600 shadow-sm"
                                            >
                                                <Package
                                                    class="h-3.5 w-3.5 text-gray-400"
                                                />
                                                {{ item.volume }}
                                            </span>
                                            <div
                                                v-if="
                                                    item.tags &&
                                                    item.tags.length > 0
                                                "
                                                class="flex flex-wrap gap-1.5"
                                            >
                                                <span
                                                    v-for="tag in (
                                                        item.tags || []
                                                    ).slice(0, 2)"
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
                                                Number(item.final_price) <
                                                    Number(item.price) &&
                                                Number(item.final_price) > 0
                                            "
                                            class="flex flex-col items-end"
                                        >
                                            <span
                                                v-if="
                                                    item.discount_type ===
                                                    'fixed'
                                                "
                                                class="mb-1 rounded bg-blue-600 px-2 py-0.5 text-[9px] font-bold text-white shadow-sm"
                                            >
                                                SAVE
                                                {{
                                                    formatIDR(
                                                        getSavedAmount(item) *
                                                            item.quantity,
                                                    )
                                                }}
                                            </span>
                                            <span
                                                v-else-if="
                                                    getDiscountPercent(item) > 0
                                                "
                                                class="mb-1 animate-pulse rounded bg-rose-500 px-2 py-0.5 text-[9px] font-bold text-white shadow-sm"
                                            >
                                                {{ getDiscountPercent(item) }}%
                                                OFF
                                            </span>
                                            <span
                                                class="text-xs text-gray-400 line-through decoration-rose-300"
                                            >
                                                {{
                                                    formatIDR(
                                                        Number(item.price) *
                                                            item.quantity,
                                                    )
                                                }}
                                            </span>
                                            <span
                                                class="text-xl font-black tracking-tight text-rose-600"
                                            >
                                                {{
                                                    formatIDR(
                                                        Number(
                                                            item.final_price,
                                                        ) * item.quantity,
                                                    )
                                                }}
                                            </span>
                                        </div>
                                        <div v-else>
                                            <span
                                                class="text-xl font-black tracking-tight text-gray-900"
                                            >
                                                {{
                                                    formatIDR(
                                                        Number(item.price) *
                                                            item.quantity,
                                                    )
                                                }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div
                                    class="mt-1 flex w-fit items-center gap-1.5 rounded-lg border px-2.5 py-1 text-[10px] font-bold tracking-wide uppercase"
                                    :class="[
                                        getStockStatus(item.stock).color,
                                        getStockStatus(item.stock).bg,
                                        getStockStatus(item.stock).animate
                                            ? 'animate-pulse'
                                            : '',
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
                                            updateQuantity(
                                                variantId,
                                                item.quantity - 1,
                                            )
                                        "
                                        :disabled="item.quantity <= 1"
                                        class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-600 transition-colors hover:bg-rose-50 hover:text-rose-600 disabled:opacity-30"
                                    >
                                        <Minus class="h-4 w-4" />
                                    </button>
                                    <span
                                        class="w-8 text-center text-sm font-bold text-gray-900"
                                        >{{ item.quantity }}</span
                                    >
                                    <button
                                        @click="
                                            updateQuantity(
                                                variantId,
                                                item.quantity + 1,
                                            )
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
                                        @click="removeFromCart(variantId)"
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
                                    :checked="isSelected(variantId)"
                                    @change="toggleSelectItem(variantId)"
                                    class="hidden"
                                />
                                <div
                                    class="flex h-10 w-10 items-center justify-center rounded-xl border-2 bg-white shadow-sm transition-all duration-300"
                                    :class="
                                        isSelected(variantId)
                                            ? 'scale-110 border-rose-500 shadow-rose-200'
                                            : 'border-gray-300 group-hover/chk:border-rose-400'
                                    "
                                >
                                    <CheckCircle2
                                        v-if="isSelected(variantId)"
                                        class="h-6 w-6 text-rose-500"
                                    />
                                </div>
                                <span
                                    class="mt-2 text-[10px] font-bold text-gray-400 uppercase transition-colors group-hover/chk:text-rose-500"
                                    >Select</span
                                >
                            </label>
                        </div>
                    </div>
                </div>

                <div
                    v-if="hasMoreItems"
                    ref="observerTarget"
                    class="py-6 text-center sm:py-8"
                >
                    <span
                        class="inline-block animate-pulse rounded-full border border-gray-100 bg-white px-3 py-1 text-[10px] font-bold tracking-widest text-gray-400 uppercase shadow-sm sm:px-4 sm:py-1"
                        >Loading...</span
                    >
                </div>

                <div
                    class="fixed bottom-[70px] left-0 z-40 block w-full px-4 sm:hidden"
                >
                    <div
                        class="flex flex-col gap-3 rounded-2xl border border-rose-200 bg-white/95 p-4 shadow-[0_-5px_20px_rgba(0,0,0,0.1)] backdrop-blur-md"
                    >
                        <div class="flex items-end justify-between">
                            <span
                                class="text-xs font-bold text-gray-400 uppercase"
                                >Total</span
                            >
                            <span class="text-xl font-black text-rose-600">{{
                                formatIDR(cartTotal)
                            }}</span>
                        </div>
                        <button
                            @click="checkout"
                            :disabled="selectedItemsCount === 0"
                            class="w-full rounded-xl bg-gradient-to-r from-rose-600 to-pink-600 py-3 font-bold text-white shadow-lg transition-all active:scale-95 disabled:opacity-50"
                        >
                            Checkout ({{ selectedItemsCount }})
                        </button>
                    </div>
                </div>

                <div
                    class="sticky bottom-4 z-30 hidden animate-in items-center justify-between gap-4 rounded-2xl border border-rose-200 bg-white/90 p-5 shadow-2xl backdrop-blur-md duration-500 slide-in-from-bottom-6 sm:flex"
                >
                    <div class="text-left">
                        <p
                            class="mb-1 text-xs font-bold tracking-wider text-gray-400 uppercase"
                        >
                            Total Payment
                        </p>
                        <p
                            class="bg-gradient-to-r from-rose-600 to-pink-600 bg-clip-text text-3xl leading-none font-black tracking-tighter text-transparent"
                        >
                            {{ formatIDR(cartTotal) }}
                        </p>
                    </div>

                    <button
                        @click="checkout"
                        :disabled="selectedItemsCount === 0"
                        class="group flex items-center justify-center gap-3 rounded-xl bg-gradient-to-r from-rose-500 to-pink-600 px-12 py-4 font-bold text-white shadow-lg shadow-rose-200 transition-all hover:scale-[1.02] hover:shadow-xl active:scale-95 disabled:cursor-not-allowed disabled:from-gray-300 disabled:to-gray-400 disabled:shadow-none"
                    >
                        <span>Checkout</span>
                        <span
                            v-if="selectedItemsCount > 0"
                            class="rounded-lg bg-white/20 px-2.5 py-0.5 text-xs font-black"
                            >{{ selectedItemsCount }}</span
                        >
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
