<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { CatalogProduct } from '@/lib/catalog-types';
import { formatIDR } from '@/lib/format';
import type { RewardRow } from '@/lib/reward-types';
import type { AdminSkinProfile } from '@/lib/skin-types';
import { Head, Link, useForm } from '@inertiajs/vue3';
import {
    Activity,
    Calendar,
    Check,
    ChevronDown,
    ChevronLeft,
    Gift,
    Package,
    Search,
    Send,
    ShoppingBag,
    Sparkles,
    User,
} from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { computed, ref } from 'vue';

// 1. IMPORT REUSABLE COMPONENT
import GiftVoucherModal from '@/components/rewards/GiftVoucherModal.vue';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    profile: AdminSkinProfile;
    products: CatalogProduct[];
    giftRewards: RewardRow[];
}>();

// --- STATE FOR GIFT MODAL ---
const showGiftModal = ref(false);

// Convert single user ID to Set (Required by GiftVoucherModal)
const targetUserSet = computed(() => new Set([props.profile.user.id]));

// --- 1. LOGIC PRODUCT SEARCH ---
const isDropdownOpen = ref(false);
const productSearch = ref('');
const selectedProductDisplay = ref<CatalogProduct | null>(null);

const filteredProducts = computed(() => {
    if (!productSearch.value) return props.products;
    return props.products.filter((p) =>
        p.name.toLowerCase().includes(productSearch.value.toLowerCase()),
    );
});

const selectProduct = (product: CatalogProduct) => {
    form.product_id = product.id;
    selectedProductDisplay.value = product;
    isDropdownOpen.value = false;
};

// --- 2. FORM SUBMISSION ---
const form = useForm<{ product_id: number | string; message: string }>({
    product_id: '',
    message: '',
});

const submitRecommendation = () => {
    if (!form.product_id) {
        Swal.fire(
            'Product Required',
            'Please select a product to recommend.',
            'warning',
        );
        return;
    }

    form.post(route('admin.skin-analysis.recommend', props.profile.id), {
        onSuccess: () => {
            form.reset();
            selectedProductDisplay.value = null;
            Swal.fire({
                title: 'Sent!',
                text: 'Product recommendation sent to user successfully.',
                icon: 'success',
                confirmButtonColor: '#e11d48',
            });
        },
        onError: () => {
            Swal.fire('Failed', 'System error occurred.', 'error');
        },
    });
};

const formatDate = (date: string) =>
    new Date(date).toLocaleDateString('en-GB', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });
</script>

<template>
    <Head title="Analysis Detail" />

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <Link
            :href="route('admin.skin-analysis.index')"
            class="group mb-8 inline-flex items-center gap-2 font-semibold text-slate-500 transition-colors hover:text-brand-700"
        >
            <div
                class="rounded-full p-1.5 transition-colors group-hover:bg-brand-50"
            >
                <ChevronLeft class="h-5 w-5" />
            </div>
            Back to Database
        </Link>

        <div class="grid grid-cols-1 gap-8 xl:grid-cols-3">
            <div class="space-y-6 xl:col-span-2">
                <div
                    class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
                >
                    <div
                        class="flex items-center gap-5 border-b border-slate-100 bg-gradient-to-r from-slate-50 to-white px-8 py-6"
                    >
                        <div
                            class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full border-2 border-brand-50 bg-white text-2xl font-bold text-brand-600 shadow-md"
                        >
                            {{ profile.user.name.charAt(0).toUpperCase() }}
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-slate-800">
                                {{ profile.user.name }}
                            </h2>
                            <div
                                class="mt-1 flex flex-wrap items-center gap-4 text-sm font-medium text-slate-500"
                            >
                                <span class="flex items-center gap-1.5">
                                    <User class="h-3.5 w-3.5 text-slate-400" />
                                    Member since
                                    {{ formatDate(profile.user.created_at) }}
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <Calendar
                                        class="h-3.5 w-3.5 text-slate-400"
                                    />
                                    Analyzed:
                                    {{ formatDate(profile.updated_at) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="p-8">
                        <div class="mb-4 flex items-center gap-3">
                            <div
                                class="rounded-lg bg-brand-100 p-2 text-brand-700"
                            >
                                <Activity class="h-5 w-5" />
                            </div>
                            <h3 class="text-lg font-bold text-slate-800">
                                Skin Diagnosis
                            </h3>
                        </div>

                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div
                                class="flex flex-col justify-center rounded-2xl border border-brand-100 bg-brand-50/50 p-6"
                            >
                                <span
                                    class="mb-2 text-xs font-bold tracking-wider text-brand-600 uppercase"
                                    >Primary Skin Type</span
                                >
                                <p
                                    class="text-3xl font-black tracking-tight text-brand-700"
                                >
                                    {{ profile.skin_type }}
                                </p>
                                <p
                                    class="mt-2 text-sm font-medium text-brand-700/70"
                                >
                                    Based on quiz analysis
                                </p>
                            </div>

                            <div
                                class="rounded-2xl border border-slate-100 bg-slate-50 p-6"
                            >
                                <span
                                    class="mb-3 block text-xs font-bold tracking-wider text-slate-400 uppercase"
                                    >Identified Concerns</span
                                >
                                <div class="flex flex-wrap gap-2">
                                    <span
                                        v-for="concern in profile.skin_concerns"
                                        :key="concern"
                                        class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-bold text-slate-700 shadow-sm"
                                    >
                                        {{ concern }}
                                    </span>
                                    <span
                                        v-if="!profile.skin_concerns.length"
                                        class="text-sm text-slate-400 italic"
                                        >No specific concerns identified.</span
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm"
                >
                    <div class="mb-6 flex items-center justify-between">
                        <h3
                            class="flex items-center gap-2 text-lg font-bold text-slate-800"
                        >
                            <ShoppingBag class="h-5 w-5 text-slate-400" />
                            Purchase History
                        </h3>
                        <span
                            class="rounded bg-slate-50 px-2 py-1 text-xs font-bold text-slate-400"
                            >Last 5 Orders</span
                        >
                    </div>

                    <div
                        v-if="
                            profile.user.orders &&
                            profile.user.orders.length > 0
                        "
                        class="space-y-3"
                    >
                        <div
                            v-for="order in profile.user.orders"
                            :key="order.id"
                            class="flex items-center justify-between rounded-xl border border-slate-100 bg-slate-50/50 p-4 transition-colors hover:border-slate-200"
                        >
                            <div class="flex items-center gap-4">
                                <div
                                    class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-100 bg-white text-xs font-bold text-slate-400"
                                >
                                    #{{ order.id }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-800">
                                        Order #{{ order.order_number }}
                                    </p>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        {{ formatDate(order.created_at) }}
                                    </p>
                                </div>
                            </div>
                            <span
                                class="rounded-md border border-emerald-100 bg-white px-2.5 py-1 text-[10px] font-bold tracking-wide text-emerald-700 uppercase shadow-sm"
                            >
                                Completed
                            </span>
                        </div>
                    </div>

                    <div
                        v-else
                        class="rounded-xl border border-dashed border-slate-200 bg-slate-50 py-10 text-center"
                    >
                        <ShoppingBag
                            class="mx-auto mb-2 h-8 w-8 text-slate-300"
                        />
                        <p class="text-sm font-medium text-slate-500">
                            No completed orders found.
                        </p>
                        <p class="mt-1 text-xs text-slate-400">
                            This might be a new potential customer.
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-6 xl:col-span-1">
                <div
                    class="rounded-2xl border border-brand-100 bg-gradient-to-br from-white to-brand-50/50 p-6 shadow-sm"
                >
                    <div class="mb-4 flex items-center gap-3">
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl border border-brand-100 bg-white text-brand-600 shadow-sm"
                        >
                            <Gift class="h-5 w-5" />
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-900">
                                Customer Care
                            </h3>
                            <p class="text-xs text-slate-500">
                                Loyalty & Retention
                            </p>
                        </div>
                    </div>
                    <p class="mb-4 text-sm leading-relaxed text-slate-600">
                        Send a special voucher or gift to encourage this user to
                        make their first purchase.
                    </p>
                    <button
                        @click="showGiftModal = true"
                        class="flex w-full items-center justify-center gap-2 rounded-xl border border-brand-100 bg-white py-3 font-bold text-brand-700 shadow-sm transition-all hover:border-brand-600 hover:bg-brand-50"
                    >
                        <Gift class="h-4 w-4" /> Send Gift Voucher
                    </button>
                </div>

                <div
                    class="sticky top-6 rounded-2xl border border-brand-100 bg-white p-6 shadow-lg"
                >
                    <div
                        class="mb-6 flex items-center gap-3 border-b border-slate-100 pb-6"
                    >
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-600 text-white shadow-lg shadow-brand-100"
                        >
                            <Package class="h-6 w-6" />
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">
                                Product Prescription
                            </h3>
                            <p class="text-xs font-medium text-slate-500">
                                Send personal recommendation
                            </p>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="relative">
                            <label
                                class="mb-2 ml-1 block text-xs font-bold tracking-wider text-slate-500 uppercase"
                                >Select Product</label
                            >

                            <button
                                @click="isDropdownOpen = !isDropdownOpen"
                                type="button"
                                class="group flex w-full items-center justify-between rounded-xl border border-slate-300 bg-white px-4 py-3.5 text-left shadow-sm transition-all hover:border-brand-600 focus:border-brand-600 focus:ring-2 focus:ring-brand-600"
                            >
                                <span
                                    v-if="selectedProductDisplay"
                                    class="flex w-full items-center gap-3 overflow-hidden"
                                >
                                    <img
                                        :src="
                                            selectedProductDisplay.image_url ||
                                            '/images/placeholder.png'
                                        "
                                        class="h-10 w-10 shrink-0 rounded-lg border border-slate-200 bg-slate-100 object-cover"
                                        alt="Product"
                                    />
                                    <span class="block flex-1 truncate">
                                        <span
                                            class="block truncate text-sm font-bold text-slate-800"
                                            >{{
                                                selectedProductDisplay.name
                                            }}</span
                                        >
                                        <span
                                            class="block text-xs font-bold text-brand-700"
                                            >{{
                                                formatIDR(
                                                    selectedProductDisplay.price,
                                                )
                                            }}</span
                                        >
                                    </span>
                                </span>
                                <span
                                    v-else
                                    class="flex items-center gap-2 text-sm font-medium text-slate-400"
                                >
                                    <Search class="h-4 w-4" /> Search product...
                                </span>
                                <ChevronDown
                                    class="h-4 w-4 text-slate-400 transition-colors group-hover:text-brand-600"
                                />
                            </button>

                            <div
                                v-if="isDropdownOpen"
                                class="absolute z-50 mt-2 w-full animate-in overflow-hidden rounded-xl border border-slate-200 bg-white shadow-2xl duration-200 zoom-in-95 fade-in"
                            >
                                <div
                                    class="sticky top-0 z-10 border-b border-slate-100 bg-slate-50 p-3"
                                >
                                    <div class="relative">
                                        <Search
                                            class="absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-slate-400"
                                        />
                                        <input
                                            v-model="productSearch"
                                            type="text"
                                            placeholder="Type product name..."
                                            class="w-full rounded-lg border border-slate-300 py-2.5 pr-4 pl-9 text-sm placeholder-slate-400 focus:border-brand-600 focus:ring-brand-600"
                                            autofocus
                                        />
                                    </div>
                                </div>
                                <ul
                                    class="custom-scrollbar max-h-72 overflow-y-auto py-2"
                                >
                                    <li
                                        v-for="prod in filteredProducts"
                                        :key="prod.id"
                                    >
                                        <button
                                            @click="selectProduct(prod)"
                                            class="group flex w-full items-center gap-3 border-b border-slate-50 px-4 py-3 text-left transition-colors last:border-0 hover:bg-brand-50"
                                        >
                                            <img
                                                :src="
                                                    prod.image_url ||
                                                    '/images/placeholder.png'
                                                "
                                                class="h-10 w-10 rounded-lg border border-slate-200 bg-white object-cover"
                                            />
                                            <div class="min-w-0 flex-1">
                                                <p
                                                    class="truncate text-sm font-bold text-slate-800 group-hover:text-brand-700"
                                                >
                                                    {{ prod.name }}
                                                </p>
                                                <div
                                                    class="mt-1 flex items-center justify-between"
                                                >
                                                    <p
                                                        class="text-xs font-bold text-slate-600"
                                                    >
                                                        {{
                                                            formatIDR(
                                                                prod.price,
                                                            )
                                                        }}
                                                    </p>
                                                    <span
                                                        class="rounded border border-slate-200 bg-slate-100 px-1.5 py-0.5 text-[10px] font-bold text-slate-500"
                                                    >
                                                        Stock: {{ prod.stock }}
                                                    </span>
                                                </div>
                                            </div>
                                            <Check
                                                v-if="
                                                    form.product_id === prod.id
                                                "
                                                class="h-5 w-5 text-brand-700"
                                            />
                                        </button>
                                    </li>
                                    <li
                                        v-if="filteredProducts.length === 0"
                                        class="px-6 py-8 text-center"
                                    >
                                        <p
                                            class="text-sm font-medium text-slate-400"
                                        >
                                            No products found.
                                        </p>
                                    </li>
                                </ul>
                            </div>
                            <div
                                v-if="isDropdownOpen"
                                @click="isDropdownOpen = false"
                                class="fixed inset-0 z-40 cursor-default"
                            ></div>
                        </div>

                        <div>
                            <label
                                class="mb-2 ml-1 block text-xs font-bold tracking-wider text-slate-500 uppercase"
                                >Consultant Message</label
                            >
                            <div class="relative">
                                <textarea
                                    v-model="form.message"
                                    rows="6"
                                    class="w-full resize-none rounded-xl border border-slate-300 bg-white p-4 text-sm font-medium text-slate-700 placeholder-slate-400 shadow-sm transition-all focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20"
                                    placeholder="Write your personal message here...&#10;Ex: 'Hi, based on your oily skin profile, I recommend this toner for night routine...'"
                                ></textarea>
                                <div
                                    class="absolute right-3 bottom-3 rounded-md bg-white/80 px-2 py-0.5 text-[10px] font-bold text-slate-400"
                                >
                                    {{ form.message.length }}/500
                                </div>
                            </div>
                            <p
                                class="mt-2 flex items-center gap-1 text-xs text-slate-400 italic"
                            >
                                <Sparkles class="h-3 w-3 text-yellow-500" />
                                This message will appear in user notifications.
                            </p>
                        </div>

                        <button
                            @click="submitRecommendation"
                            :disabled="form.processing"
                            class="flex w-full transform items-center justify-center gap-2 rounded-xl bg-brand-600 py-4 font-bold text-white shadow-lg transition-all hover:bg-brand-700 hover:shadow-brand-100 active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-70"
                        >
                            <Send class="h-4 w-4" />
                            {{
                                form.processing
                                    ? 'Sending...'
                                    : 'Send Recommendation'
                            }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <GiftVoucherModal
        :show="showGiftModal"
        :users="targetUserSet"
        :rewards="giftRewards"
        :submit-url="route('admin.customers.send-gift')"
        @close="showGiftModal = false"
        @success="showGiftModal = false"
    />
</template>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: #f1f5f9;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}
</style>
