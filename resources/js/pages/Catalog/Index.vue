<script setup lang="ts">
import ProductCard from '@/components/catalog/ProductCard.vue';
import AppNavbarLayout from '@/layouts/app/AppNavbarLayout.vue';
import type { CatalogProduct } from '@/lib/catalog-types';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, nextTick, onMounted, onUnmounted, ref, watch } from 'vue';

defineOptions({ layout: AppNavbarLayout });

type CatalogProductsProp =
    | CatalogProduct[]
    | {
          data?: CatalogProduct[];
          current_page?: number;
          meta?: { current_page?: number };
          links?: { next?: string | null };
      };

const props = withDefaults(
    defineProps<{
        products: CatalogProductsProp;
        filterTitle?: string | null;
        bannerImage?: string | null;
    }>(),
    { filterTitle: null, bannerImage: null },
);

// --- HELPER ---
const extractProducts = (
    data: CatalogProductsProp | undefined,
): CatalogProduct[] => {
    if (!data) return [];
    if (Array.isArray(data)) return data;
    if (data.data && Array.isArray(data.data)) return data.data;
    return [];
};

const nextUrlOf = (data: CatalogProductsProp | undefined): string | null =>
    !data || Array.isArray(data) ? null : (data.links?.next ?? null);

const pageNumberOf = (data: CatalogProductsProp | undefined): number =>
    !data || Array.isArray(data)
        ? 1
        : (data.current_page ?? data.meta?.current_page ?? 1);

// --- STATE ---
const allProducts = ref<CatalogProduct[]>(extractProducts(props.products));
const nextUrl = ref<string | null>(nextUrlOf(props.products));

const isLoading = ref(false);
const autoLoadAttempts = ref(0);
const maxAutoLoadAttempts = 3;
const observerTarget = ref<HTMLElement | null>(null);
let observer: IntersectionObserver | null = null;

// --- WATCHER ---
watch(
    () => props.products,
    (newVal) => {
        const page = pageNumberOf(newVal);

        if (page === 1) {
            allProducts.value = extractProducts(newVal);
            nextUrl.value = nextUrlOf(newVal);
            isLoading.value = false;
            autoLoadAttempts.value = 0;
            if (nextUrl.value) checkIfContentIsShort();
        } else {
            nextUrl.value = nextUrlOf(newVal);
        }
    },
    { deep: true },
);

// --- FUNGSI PEMBERSIH URL ---
const cleanUrl = () => {
    if (typeof window !== 'undefined') {
        const url = new URL(window.location.href);
        url.searchParams.delete('page');
        window.history.replaceState({}, '', url.toString());
    }
};

// --- INFINITE SCROLL ---
const checkIfContentIsShort = async () => {
    if (
        !nextUrl.value ||
        isLoading.value ||
        autoLoadAttempts.value >= maxAutoLoadAttempts
    )
        return;
    await nextTick();
    setTimeout(() => {
        if (!observerTarget.value) return;
        const isPageShort =
            document.body.offsetHeight < window.innerHeight * 1.5;
        if (isPageShort && nextUrl.value) {
            autoLoadAttempts.value++;
            loadMoreProducts();
        }
    }, 200);
};

const loadMoreProducts = () => {
    if (!nextUrl.value || isLoading.value) return;
    isLoading.value = true;

    router.get(
        nextUrl.value,
        {},
        {
            preserveScroll: true,
            preserveState: true,
            only: ['products'],
            onSuccess: (page) => {
                const newProducts = page.props.products as CatalogProductsProp;
                const newItems = extractProducts(newProducts);

                if (newItems.length > 0) {
                    const currentIds = new Set(
                        allProducts.value.map((p) => p.id),
                    );
                    const uniqueItems = newItems.filter(
                        (p) => !currentIds.has(p.id),
                    );
                    allProducts.value.push(...uniqueItems);

                    nextUrl.value = nextUrlOf(newProducts);

                    cleanUrl();

                    if (nextUrl.value) checkIfContentIsShort();
                } else {
                    nextUrl.value = null;
                }
            },
            onError: () => {
                isLoading.value = false;
            },
            onFinish: () => {
                isLoading.value = false;
            },
        },
    );
};

onMounted(() => {
    const url = new URL(window.location.href);
    if (
        url.searchParams.has('page') &&
        Number(url.searchParams.get('page')) > 1
    ) {
        url.searchParams.delete('page');
        window.location.replace(url.toString());
        return;
    }

    if (observerTarget.value) {
        observer = new IntersectionObserver(
            (entries) => {
                if (
                    entries[0].isIntersecting &&
                    nextUrl.value &&
                    !isLoading.value
                ) {
                    loadMoreProducts();
                }
            },
            { rootMargin: '200px' },
        );
        observer.observe(observerTarget.value);
    }

    if ((allProducts.value?.length || 0) <= 8) {
        checkIfContentIsShort();
    }
});

onUnmounted(() => {
    if (observer) observer.disconnect();
});

const hasMorePages = computed(() => !!nextUrl.value);
const isListEmpty = computed(() => (allProducts.value?.length || 0) === 0);
</script>

<template>
    <Head :title="filterTitle || 'Katalog Produk'" />

    <div class="min-h-screen bg-brand-50">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 md:py-12 lg:px-8">
            <div class="mb-6 text-center md:mb-8">
                <h1
                    class="text-2xl font-light tracking-tight text-gray-900 md:text-4xl"
                >
                    {{ filterTitle || 'Our Product Collection' }}
                </h1>
            </div>

            <div
                v-if="isListEmpty"
                class="rounded-xl border border-gray-100 bg-white py-20 text-center shadow-sm"
            >
                <h3 class="text-lg font-medium text-gray-900">
                    Produk tidak ditemukan.
                </h3>
                <Link
                    href="/"
                    class="mt-4 inline-block rounded-full bg-brand-600 px-6 py-2 font-medium text-white"
                >
                    Kembali ke Beranda
                </Link>
            </div>

            <div v-else>
                <div
                    class="grid grid-cols-2 gap-3 md:grid-cols-3 md:gap-6 lg:grid-cols-4"
                >
                    <ProductCard
                        v-for="product in allProducts"
                        :key="product.id"
                        :product="product"
                    />
                </div>

                <div class="mt-8 min-h-[50px] text-center md:mt-12">
                    <div
                        v-if="hasMorePages"
                        ref="observerTarget"
                        class="flex justify-center py-4"
                    >
                        <div
                            v-if="isLoading"
                            class="flex items-center space-x-2 text-brand-600"
                        >
                            <svg
                                class="h-5 w-5 animate-spin"
                                viewBox="0 0 24 24"
                            >
                                <circle
                                    class="opacity-25"
                                    cx="12"
                                    cy="12"
                                    r="10"
                                    stroke="currentColor"
                                    stroke-width="4"
                                ></circle>
                                <path
                                    class="opacity-75"
                                    fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                ></path>
                            </svg>
                            <span class="text-sm font-medium"
                                >Memuat lainnya…</span
                            >
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
