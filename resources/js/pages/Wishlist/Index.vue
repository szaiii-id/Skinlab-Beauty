<script setup lang="ts">
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import {
    AlertCircle,
    ArrowRight,
    Eye,
    HeartOff,
    Package,
    PackageCheck,
    PackageX,
    ShoppingCart,
    Store,
    Tag,
    Trash2,
} from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { computed, onMounted, onUnmounted, ref } from 'vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    wishlist: [Array, Object],
});

// --- INFINITE SCROLL ---
const ITEMS_PER_PAGE = 6;
const displayLimit = ref(ITEMS_PER_PAGE);
const observerTarget = ref(null);
let observer = null;

const allWishlistEntries = computed(() => Object.values(props.wishlist || {}));
const visibleWishlist = computed(() =>
    allWishlistEntries.value.slice(0, displayLimit.value),
);
const hasMoreItems = computed(
    () => displayLimit.value < allWishlistEntries.value.length,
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

const wishlistItemsCount = computed(() => allWishlistEntries.value.length);

// --- HELPERS ---
const formatCurrency = (amount) =>
    new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(amount || 0);

const getImageUrl = (path) => {
    if (!path) return '/images/default-product.png';
    return path.startsWith('http') ? path : `/storage/${path}`;
};

const getDiscountPercent = (item) => {
    const price = Number(item.price);
    const finalPrice = Number(item.final_price);
    if (!finalPrice || finalPrice === 0 || finalPrice >= price) return 0;
    return Math.round(((price - finalPrice) / price) * 100);
};

const getSavedAmount = (item) => {
    const price = Number(item.price) || 0;
    const finalPrice = Number(item.final_price) || 0;
    if (finalPrice === 0 || finalPrice >= price) return 0;
    return price - finalPrice;
};

// Helper Stok
const getStockStatus = (stock) => {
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

// --- ACTIONS ---
const removeFromWishlist = (item) => {
    Swal.fire({
        title: 'Remove?',
        text: 'Remove this item from wishlist?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#f43f5e',
        cancelButtonColor: '#e5e7eb',
        confirmButtonText: 'Yes, Remove',
        customClass: { popup: 'rounded-2xl' },
    }).then((result) => {
        if (result.isConfirmed)
            router.delete(`/wishlist/${item.variant_id}`, {
                preserveScroll: true,
            });
    });
};

const moveToCart = (item) => {
    if (item.stock <= 0) return;
    router.post(
        `/wishlist/${item.variant_id}/move-to-cart`,
        {},
        {
            preserveScroll: true,
            onSuccess: () =>
                Swal.fire({
                    icon: 'success',
                    title: 'Moved to Cart',
                    timer: 1500,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end',
                }),
            onError: () =>
                Swal.fire('Oops...', 'Failed to move item.', 'error'),
        },
    );
};
</script>

<template>
    <Head title="My Wishlist" />

    <div class="min-h-screen bg-[#F8F9FA] py-6 pb-24 sm:py-12 sm:pb-12">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div
                class="mb-6 flex items-end justify-between border-b border-gray-200 pb-4 sm:mb-10 sm:pb-6"
            >
                <div>
                    <h1
                        class="mb-0.5 text-2xl font-black tracking-tight text-gray-900 sm:mb-1 sm:text-3xl"
                    >
                        My Wishlist
                    </h1>
                    <p class="text-xs font-medium text-gray-500 sm:text-sm">
                        {{ wishlistItemsCount }} items saved for later
                    </p>
                </div>
            </div>

            <div
                v-if="wishlistItemsCount === 0"
                class="rounded-[2rem] border border-gray-100 bg-white p-10 text-center shadow-sm sm:p-20"
            >
                <div
                    class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-rose-50 sm:h-24 sm:w-24"
                >
                    <HeartOff class="h-8 w-8 text-rose-400 sm:h-10 sm:w-10" />
                </div>
                <h3 class="mb-2 text-xl font-bold text-gray-900 sm:text-2xl">
                    Your wishlist is empty
                </h3>
                <button
                    @click="router.get('/catalog')"
                    class="mt-4 inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-rose-500 to-pink-600 px-6 py-3 text-sm font-bold text-white transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-rose-200 sm:px-8 sm:py-3 sm:text-base"
                >
                    Browse Products <ArrowRight class="h-4 w-4" />
                </button>
            </div>

            <div v-else class="space-y-4 sm:space-y-6">
                <div v-for="(item, key) in visibleWishlist" :key="key">
                    <div
                        class="relative block overflow-hidden rounded-2xl border border-gray-100 bg-white p-4 shadow-sm transition-all hover:shadow-md sm:hidden"
                        :class="{
                            'opacity-80 grayscale-[0.5]': item.stock <= 0,
                        }"
                    >
                        <div class="flex gap-3">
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
                                    class="absolute inset-0 flex items-center justify-center bg-black/50"
                                >
                                    <span
                                        class="text-[9px] font-bold tracking-wider text-white uppercase"
                                        >Sold Out</span
                                    >
                                </div>
                            </div>

                            <div
                                class="flex min-w-0 flex-1 flex-col justify-between"
                            >
                                <div>
                                    <div class="mb-1 flex items-center gap-1">
                                        <Store class="h-3 w-3 text-rose-400" />
                                        <span
                                            v-if="item.brand_name"
                                            class="truncate text-[9px] font-bold text-gray-400 uppercase"
                                            >{{ item.brand_name }}</span
                                        >
                                    </div>
                                    <h3
                                        class="mb-1 line-clamp-2 text-sm leading-tight font-bold text-gray-900"
                                        @click="
                                            router.get(
                                                `/products/${item.product_slug}/${item.product_id}`,
                                            )
                                        "
                                    >
                                        {{ item.name }}
                                    </h3>
                                    <span
                                        class="inline-flex items-center rounded border border-gray-200 bg-gray-100 px-1.5 py-0.5 text-[9px] font-medium text-gray-600"
                                    >
                                        {{ item.volume }}
                                    </span>
                                </div>

                                <div class="mt-1">
                                    <div
                                        v-if="
                                            Number(item.final_price) <
                                                Number(item.price) &&
                                            Number(item.final_price) > 0
                                        "
                                    >
                                        <div class="flex items-center gap-1">
                                            <span
                                                class="text-[10px] text-gray-400 line-through"
                                                >{{
                                                    formatCurrency(item.price)
                                                }}</span
                                            >
                                            <span
                                                class="rounded bg-rose-50 px-1 text-[9px] font-bold text-rose-600"
                                                >-{{
                                                    getDiscountPercent(item)
                                                }}%</span
                                            >
                                        </div>
                                        <div
                                            class="text-sm font-black text-rose-600"
                                        >
                                            {{
                                                formatCurrency(item.final_price)
                                            }}
                                        </div>
                                    </div>
                                    <div
                                        v-else
                                        class="text-sm font-black text-gray-900"
                                    >
                                        {{ formatCurrency(item.price) }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="my-3 h-px bg-gray-100"></div>

                        <div class="flex flex-col gap-3">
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
                                <button
                                    @click="removeFromWishlist(item)"
                                    class="flex items-center gap-1 text-xs font-medium text-gray-400 hover:text-red-500"
                                >
                                    <Trash2 class="h-3.5 w-3.5" /> Remove
                                </button>
                            </div>

                            <div class="flex gap-2">
                                <Link
                                    :href="`/products/${item.product_slug}/${item.product_id}`"
                                    class="rounded-xl border border-gray-200 bg-white p-2.5 text-gray-500 shadow-sm transition-colors hover:bg-gray-50 hover:text-blue-600"
                                >
                                    <Eye class="h-4 w-4" />
                                </Link>
                                <button
                                    @click="moveToCart(item)"
                                    :disabled="item.stock <= 0"
                                    class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-rose-500 to-pink-600 text-xs font-bold text-white shadow-md shadow-rose-200 transition-all active:scale-95 disabled:from-gray-300 disabled:to-gray-400 disabled:shadow-none"
                                >
                                    <ShoppingCart class="h-3.5 w-3.5" /> Move to
                                    Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div
                        class="group relative hidden flex-col overflow-hidden rounded-3xl border border-gray-100 bg-white p-4 shadow-sm transition-all duration-300 hover:border-rose-100 hover:shadow-lg sm:flex sm:flex-row"
                        :class="{ 'opacity-80': item.stock <= 0 }"
                    >
                        <div class="relative aspect-square w-48 shrink-0">
                            <div
                                class="relative flex h-full w-full items-center justify-center overflow-hidden rounded-2xl border border-gray-50 bg-[#F9FAFB] p-4"
                            >
                                <img
                                    :src="getImageUrl(item.image_url)"
                                    :alt="item.name"
                                    class="h-full w-full object-contain mix-blend-multiply transition-transform duration-500 group-hover:scale-110"
                                    :class="{ grayscale: item.stock <= 0 }"
                                />
                                <div
                                    v-if="item.stock <= 0"
                                    class="absolute inset-0 z-10 flex items-center justify-center bg-white/60 backdrop-blur-[1px]"
                                >
                                    <span
                                        class="rounded-full bg-gray-800 px-4 py-1.5 text-xs font-bold tracking-wider text-white uppercase shadow-lg"
                                        >Sold Out</span
                                    >
                                </div>
                            </div>
                        </div>

                        <div
                            class="flex min-w-0 flex-1 flex-col justify-center p-4"
                        >
                            <div class="mb-1.5 flex items-center gap-2">
                                <Store class="h-3 w-3 text-rose-400" />
                                <span
                                    v-if="item.brand_name"
                                    class="truncate text-[10px] font-extrabold tracking-widest text-rose-500 uppercase"
                                >
                                    {{ item.brand_name }}
                                </span>
                                <span
                                    v-if="item.category_name"
                                    class="truncate border-l border-gray-200 pl-2 text-[10px] font-bold tracking-wide text-gray-400 uppercase"
                                >
                                    {{ item.category_name }}
                                </span>
                            </div>

                            <h3
                                class="mb-3 cursor-pointer text-lg leading-snug font-bold text-gray-900 transition-colors hover:text-rose-600"
                                @click="
                                    router.get(
                                        `/products/${item.product_slug}/${item.product_id}`,
                                    )
                                "
                            >
                                {{ item.name }}
                            </h3>

                            <div class="mb-4 flex flex-wrap items-center gap-3">
                                <div
                                    class="flex items-center gap-1.5 rounded-lg border border-gray-200 bg-gray-50 px-2.5 py-1 text-xs font-medium text-gray-700"
                                >
                                    <Package
                                        class="h-3.5 w-3.5 text-gray-400"
                                    />
                                    {{ item.volume }}
                                </div>

                                <div
                                    class="flex items-center gap-1.5 rounded-lg border px-2.5 py-1 text-[10px] font-bold tracking-wide uppercase"
                                    :class="[
                                        getStockStatus(item.stock).color,
                                        getStockStatus(item.stock).bg,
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
                                v-if="item.tags && item.tags.length"
                                class="mt-auto flex flex-wrap gap-2"
                            >
                                <span
                                    v-for="tag in item.tags.slice(0, 3)"
                                    :key="tag"
                                    class="flex items-center gap-1 rounded border border-indigo-100 bg-indigo-50 px-2 py-0.5 text-[9px] font-bold text-indigo-600 uppercase"
                                >
                                    <Tag class="h-3 w-3" /> {{ tag }}
                                </span>
                            </div>
                        </div>

                        <div
                            class="flex w-64 flex-col justify-center gap-4 rounded-r-3xl border-l border-gray-50 bg-gray-50/30 p-4"
                        >
                            <div class="text-left">
                                <p
                                    class="mb-0.5 text-[10px] font-bold text-gray-400 uppercase"
                                >
                                    Price
                                </p>

                                <div
                                    v-if="
                                        Number(item.final_price) <
                                            Number(item.price) &&
                                        Number(item.final_price) > 0
                                    "
                                    class="flex flex-col items-start"
                                >
                                    <div class="mb-1 flex items-center gap-2">
                                        <span
                                            v-if="
                                                item.discount_type === 'fixed'
                                            "
                                            class="rounded bg-blue-600 px-2 py-0.5 text-[9px] font-bold text-white shadow-sm"
                                        >
                                            SAVE
                                            {{
                                                formatCurrency(
                                                    getSavedAmount(item),
                                                )
                                            }}
                                        </span>
                                        <span
                                            v-else-if="
                                                getDiscountPercent(item) > 0
                                            "
                                            class="animate-pulse rounded bg-rose-500 px-2 py-0.5 text-[9px] font-bold text-white shadow-sm"
                                        >
                                            {{ getDiscountPercent(item) }}% OFF
                                        </span>
                                        <span
                                            class="text-xs text-gray-400 line-through decoration-rose-300"
                                            >{{
                                                formatCurrency(item.price)
                                            }}</span
                                        >
                                    </div>
                                    <div
                                        class="text-2xl font-black tracking-tight text-rose-600"
                                    >
                                        {{ formatCurrency(item.final_price) }}
                                    </div>
                                </div>

                                <div v-else>
                                    <div
                                        class="text-2xl font-black tracking-tight text-gray-900"
                                    >
                                        {{ formatCurrency(item.price) }}
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-col gap-2.5">
                                <button
                                    @click="moveToCart(item)"
                                    :disabled="item.stock <= 0"
                                    class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-rose-500 to-pink-600 px-4 py-3 text-xs font-bold tracking-wide text-white uppercase shadow-md shadow-rose-200 transition-all hover:scale-[1.02] hover:shadow-lg active:scale-95 disabled:cursor-not-allowed disabled:from-gray-300 disabled:to-gray-400 disabled:shadow-none"
                                >
                                    <ShoppingCart class="h-3.5 w-3.5" /> Move to
                                    Cart
                                </button>

                                <div class="flex gap-2">
                                    <Link
                                        :href="`/products/${item.product_slug}/${item.product_id}`"
                                        class="flex flex-1 items-center justify-center rounded-xl border border-rose-100 bg-white p-2.5 text-rose-400 shadow-sm transition-all hover:border-rose-200 hover:bg-rose-400 hover:text-white"
                                        title="View Details"
                                    >
                                        <Eye class="h-4 w-4" />
                                    </Link>
                                    <button
                                        @click="removeFromWishlist(item)"
                                        class="flex flex-1 items-center justify-center rounded-xl border border-rose-100 bg-white p-2.5 text-rose-400 shadow-sm transition-all hover:border-rose-200 hover:bg-rose-400 hover:text-white"
                                        title="Remove"
                                    >
                                        <Trash2 class="h-4 w-4" />
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div
                v-if="hasMoreItems"
                ref="observerTarget"
                class="py-12 text-center"
            >
                <span
                    class="inline-block animate-pulse rounded-full bg-gray-100 px-4 py-1 text-[10px] font-bold tracking-widest text-gray-400 uppercase"
                    >Loading...</span
                >
            </div>
        </div>
    </div>
</template>
