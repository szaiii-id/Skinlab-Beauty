<script setup lang="ts">
import type { SearchSuggestion } from '@/lib/catalog-types';
import { formatIDR } from '@/lib/format';
import { Link, router } from '@inertiajs/vue3';
import axios from 'axios';
import debounce from 'lodash.debounce';
import { ArrowRight, Loader2, Search, X } from 'lucide-vue-next';
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';

const query = ref('');
const searchResults = ref<SearchSuggestion[]>([]);
const isLoading = ref(false);
const isDropdownOpen = ref(false);
const searchContainer = ref<HTMLElement | null>(null);

const fetchResults = async () => {
    if (!query.value.trim()) {
        searchResults.value = [];
        return;
    }

    isLoading.value = true;

    try {
        const response = await axios.get('/api/instant-search', {
            params: { q: query.value },
        });
        searchResults.value = response.data;
    } catch (error) {
        console.error('Search failed', error);
        searchResults.value = [];
    } finally {
        isLoading.value = false;
    }
};

const debouncedFetch = debounce(fetchResults, 300);

watch(query, (newVal) => {
    if (newVal) {
        isDropdownOpen.value = true;
        debouncedFetch();
    } else {
        isDropdownOpen.value = false;
        searchResults.value = [];
    }
});

const resetSearch = () => {
    query.value = '';
    searchResults.value = [];
    isDropdownOpen.value = false;
};

const handleViewAllResults = () => {
    if (query.value.trim()) {
        router.get(
            '/search',
            { q: query.value },
            {
                onSuccess: () => {
                    isDropdownOpen.value = false;
                },
            },
        );
    }
};

const handleClickOutside = (event: MouseEvent) => {
    if (
        searchContainer.value &&
        event.target instanceof Node &&
        !searchContainer.value.contains(event.target)
    ) {
        isDropdownOpen.value = false;
    }
};

const handleEscapeKey = (event: KeyboardEvent) => {
    if (event.key === 'Escape') isDropdownOpen.value = false;
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
    document.addEventListener('keydown', handleEscapeKey);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
    document.removeEventListener('keydown', handleEscapeKey);
});

const showDropdown = computed(
    () => isDropdownOpen.value && query.value.length > 0,
);
const hasResults = computed(() => searchResults.value.length > 0);
</script>

<template>
    <div ref="searchContainer" class="relative mx-auto w-full max-w-lg">
        <div class="group relative">
            <input
                type="text"
                v-model="query"
                @focus="isDropdownOpen = true"
                @keyup.enter="handleViewAllResults"
                placeholder="Cari produk…"
                class="w-full rounded-full border border-gray-200 bg-gray-100/50 py-2 pr-10 pl-10 text-sm text-gray-700 placeholder-gray-400 shadow-sm transition-all duration-300 focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-500/10 focus:outline-none"
            />

            <div
                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400 transition-colors group-focus-within:text-brand-500"
            >
                <Search class="h-4 w-4" />
            </div>

            <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                <div v-if="isLoading">
                    <Loader2 class="h-4 w-4 animate-spin text-brand-500" />
                </div>
                <button
                    v-else-if="query"
                    @click="resetSearch"
                    class="rounded-full p-1 text-gray-400 transition-colors hover:bg-gray-200 hover:text-gray-600"
                >
                    <X class="h-3.5 w-3.5" />
                </button>
            </div>
        </div>

        <transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="opacity-0 translate-y-2 scale-95"
            enter-to-class="opacity-100 translate-y-0 scale-100"
            leave-active-class="transition ease-in duration-150"
            leave-from-class="opacity-100 translate-y-0 scale-100"
            leave-to-class="opacity-0 translate-y-2 scale-95"
        >
            <div
                v-if="showDropdown"
                class="absolute top-full right-0 left-0 z-50 mt-2 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-xl ring-1 ring-black/5"
            >
                <div v-if="!isLoading && !hasResults" class="p-8 text-center">
                    <p class="text-sm font-medium text-gray-900">
                        Produk tidak ditemukan
                    </p>
                    <p class="mt-1 text-xs text-gray-500">
                        Coba kata kunci lain
                    </p>
                </div>

                <div
                    v-else
                    class="custom-scrollbar max-h-[300px] overflow-y-auto"
                >
                    <div v-if="isLoading && !hasResults" class="space-y-4 p-4">
                        <div
                            v-for="i in 3"
                            :key="i"
                            class="flex animate-pulse items-center gap-3"
                        >
                            <div class="h-10 w-10 rounded-lg bg-gray-100"></div>
                            <div class="flex-1 space-y-2">
                                <div
                                    class="h-3 w-3/4 rounded bg-gray-100"
                                ></div>
                                <div
                                    class="h-2 w-1/4 rounded bg-gray-100"
                                ></div>
                            </div>
                        </div>
                    </div>

                    <div v-else>
                        <p
                            class="sticky top-0 z-10 border-b border-gray-100 bg-gray-50/80 px-4 py-2.5 text-xs font-bold tracking-wider text-gray-400 uppercase"
                        >
                            Saran
                        </p>

                        <Link
                            v-for="product in searchResults"
                            :key="product.id"
                            :href="`/products/${product.slug}/${product.id}`"
                            class="group flex items-center gap-3 border-b border-gray-50 px-4 py-3 transition-colors last:border-0 hover:bg-brand-50/50"
                            @click="resetSearch"
                        >
                            <div class="relative shrink-0">
                                <img
                                    :src="
                                        product.image_url ||
                                        '/images/placeholder.svg'
                                    "
                                    :alt="product.name"
                                    class="h-10 w-10 rounded-lg border border-gray-100 object-cover transition-colors group-hover:border-brand-200"
                                />
                            </div>
                            <div class="min-w-0 flex-1">
                                <p
                                    class="truncate text-sm font-medium text-gray-800 transition-colors group-hover:text-brand-600"
                                >
                                    {{ product.name }}
                                </p>
                                <p
                                    class="mt-0.5 text-xs font-bold text-brand-600"
                                >
                                    {{
                                        formatIDR(
                                            product.variants?.[0]?.price ||
                                                product.price ||
                                                0,
                                        )
                                    }}
                                </p>
                            </div>
                        </Link>
                    </div>
                </div>

                <div
                    v-if="hasResults"
                    class="border-t border-gray-100 bg-gray-50/50 p-2"
                >
                    <button
                        @click="handleViewAllResults"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition-all hover:bg-brand-700 hover:shadow-md"
                    >
                        <span
                            >Lihat semua {{ searchResults.length }} hasil</span
                        >
                        <ArrowRight class="h-3.5 w-3.5" />
                    </button>
                </div>
            </div>
        </transition>
    </div>
</template>

<style scoped>
/* Scrollbar Cantik Minimalis */
.custom-scrollbar::-webkit-scrollbar {
    width: 4px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #e2e8f0; /* Gray-200 */
    border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #cbd5e1; /* Gray-300 */
}
</style>
