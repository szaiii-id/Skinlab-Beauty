<script setup lang="ts">
import type { UserAddressRow } from '@/lib/address-types';
import axios from 'axios';
import { Check, Edit, MapPin, Plus, Trash2, X } from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { computed, onMounted, ref } from 'vue';
import AddressFormModal from './AddressFormModal.vue';

const emit = defineEmits<{
    'address-selected': [address: UserAddressRow];
}>();

// State
const addresses = ref<UserAddressRow[]>([]);
const selectedId = ref<number | null>(null);
const isSelectorOpen = ref(false);
const isFormOpen = ref(false);
const editingAddress = ref<UserAddressRow | null>(null);
const isLoading = ref(false);

// Load Data
const loadAddresses = async () => {
    isLoading.value = true;
    try {
        const response = await axios.get<{ data: UserAddressRow[] }>(
            '/api/addresses',
        );
        addresses.value = response.data.data;

        // Auto-select logic
        if (!selectedId.value && addresses.value.length > 0) {
            const defaultAddr = addresses.value.find((a) => a.is_default);
            selectedId.value = defaultAddr
                ? defaultAddr.id
                : addresses.value[0].id;
            emitSelection();
        }
    } catch (error) {
        console.error('Load error:', error);
    } finally {
        isLoading.value = false;
    }
};

const emitSelection = () => {
    const addr = addresses.value.find((a) => a.id === selectedId.value);
    if (addr) emit('address-selected', addr);
};

const selectAddress = (id: number) => {
    selectedId.value = id;
    emitSelection();
    isSelectorOpen.value = false;
};

// Form Handlers
const openCreateForm = () => {
    editingAddress.value = null;
    isFormOpen.value = true;
};

const openEditForm = (addr: UserAddressRow) => {
    editingAddress.value = addr;
    isFormOpen.value = true;
};

const handleSaved = () => {
    loadAddresses();
    isFormOpen.value = false;
};

// Delete Handler
const deleteAddress = (id: number) => {
    Swal.fire({
        title: 'Hapus alamat?',
        text: 'Alamat ini akan dihapus permanen dan tidak dapat dikembalikan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal',
        customClass: {
            confirmButton:
                'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
            cancelButton:
                'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
        },
    }).then(async (result) => {
        if (result.isConfirmed) {
            try {
                await axios.delete(`/api/addresses/${id}`);
                await loadAddresses();
                Swal.fire({
                    icon: 'success',
                    title: 'Terhapus',
                    text: 'Alamat berhasil dihapus.',
                    confirmButtonText: 'Mengerti',
                });
            } catch {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal menghapus',
                    text: 'Alamat tidak dapat dihapus. Coba lagi beberapa saat lagi.',
                    confirmButtonText: 'Mengerti',
                });
            }
        }
    });
};

const activeAddress = computed(() =>
    addresses.value.find((a) => a.id === selectedId.value),
);

onMounted(() => {
    loadAddresses();
});
</script>

<template>
    <div>
        <div
            v-if="activeAddress"
            class="group flex cursor-pointer flex-col items-start justify-between gap-4 rounded-xl border border-brand-200 bg-brand-50/40 p-4 shadow-sm transition-all hover:border-brand-300 hover:shadow-md sm:flex-row md:p-5"
            @click="isSelectorOpen = true"
        >
            <div class="flex w-full gap-3 md:gap-4">
                <div
                    class="mt-1 flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-brand-100 bg-white text-brand-500 shadow-sm md:h-10 md:w-10"
                >
                    <MapPin class="h-4 w-4 md:h-5 md:w-5" />
                </div>

                <div class="min-w-0 flex-1">
                    <div class="mb-1 flex flex-wrap items-center gap-2">
                        <p class="text-sm font-bold text-gray-900 md:text-base">
                            {{ activeAddress.receiver_name }}
                        </p>
                        <span
                            v-if="activeAddress.is_default"
                            class="rounded-full bg-brand-100 px-2 py-0.5 text-xs font-bold tracking-wide whitespace-nowrap text-brand-700 uppercase md:text-xs"
                            >Utama</span
                        >
                        <span
                            class="rounded-full bg-gray-100 px-2 py-0.5 text-xs font-bold tracking-wide whitespace-nowrap text-gray-600 uppercase md:text-xs"
                            >{{ activeAddress.type }}</span
                        >
                    </div>
                    <p class="text-xs font-medium text-gray-600 md:text-sm">
                        {{ activeAddress.phone_number }}
                    </p>
                    <p
                        class="mt-1 line-clamp-2 text-xs leading-relaxed text-gray-500 md:text-sm"
                    >
                        {{ activeAddress.full_address }},
                        {{ activeAddress.district?.name }},
                        {{ activeAddress.city?.name }},
                        {{ activeAddress.province?.name }}
                        {{ activeAddress.postal_code }}
                    </p>
                </div>
            </div>

            <button
                class="w-full rounded-lg border border-brand-200 bg-white px-4 py-2 text-center text-xs font-bold text-brand-600 shadow-sm transition-colors hover:bg-brand-50 sm:w-auto"
            >
                Change
            </button>
        </div>

        <div
            v-else
            class="group cursor-pointer rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 p-6 text-center transition-all hover:border-brand-300 hover:bg-brand-50/30 md:p-8"
            @click="openCreateForm"
        >
            <div
                class="mx-auto mb-3 flex h-10 w-10 items-center justify-center rounded-full bg-white shadow-sm md:h-12 md:w-12"
            >
                <Plus
                    class="h-5 w-5 text-gray-400 group-hover:text-brand-500 md:h-6 md:w-6"
                />
            </div>
            <p class="text-sm font-bold text-gray-900 md:text-base">
                Belum Ada Alamat Dipilih
            </p>
            <p class="text-xs text-gray-500 md:text-sm">
                Klik di sini untuk menambah alamat pengiriman baru
            </p>
        </div>

        <div
            v-if="isSelectorOpen"
            class="fixed inset-0 z-[9999] flex items-center justify-center p-0 md:p-4"
        >
            <div
                class="absolute inset-0 bg-white/80 transition-opacity"
                @click="isSelectorOpen = false"
            ></div>

            <div
                class="relative flex h-full w-full animate-in flex-col border-none border-gray-100 bg-white shadow-2xl duration-300 slide-in-from-bottom md:h-auto md:max-h-[85vh] md:max-w-lg md:rounded-2xl md:border md:zoom-in-95"
            >
                <div
                    class="pt-safe-top flex items-center justify-between border-b border-gray-100 bg-gray-50 p-4 md:rounded-t-2xl md:p-5"
                >
                    <h3 class="text-lg font-bold text-gray-900">
                        Pilih Alamat
                    </h3>
                    <button
                        @click="isSelectorOpen = false"
                        class="rounded-full p-2 text-gray-400 transition-colors hover:bg-red-50 hover:text-red-500"
                    >
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <div
                    class="custom-scrollbar pb-safe-bottom flex-1 space-y-3 overflow-y-auto bg-gray-50/50 p-4 md:p-5"
                >
                    <div v-if="isLoading" class="py-8 text-center">
                        <div
                            class="mx-auto mb-2 h-8 w-8 animate-spin rounded-full border-b-2 border-brand-600"
                        ></div>
                        <p class="text-xs text-gray-500">Memuat alamat…</p>
                    </div>

                    <div
                        v-else
                        v-for="addr in addresses"
                        :key="addr.id"
                        class="group relative cursor-pointer rounded-xl border-2 bg-white p-4 transition-all duration-200"
                        :class="
                            selectedId === addr.id
                                ? 'border-brand-500 shadow-md ring-1 ring-brand-500'
                                : 'border-transparent shadow-sm hover:border-brand-200 hover:shadow-md'
                        "
                        @click="selectAddress(addr.id)"
                    >
                        <div
                            v-if="selectedId === addr.id"
                            class="absolute top-4 right-4 rounded-full bg-brand-100 p-1 text-brand-600"
                        >
                            <Check class="h-4 w-4" />
                        </div>

                        <div
                            class="absolute right-3 bottom-3 flex gap-2 transition-opacity md:opacity-0 md:group-hover:opacity-100"
                        >
                            <button
                                @click.stop="openEditForm(addr)"
                                class="rounded-lg bg-gray-50 p-2 text-gray-500 hover:bg-brand-50 hover:text-brand-600 md:bg-transparent md:p-1.5"
                                title="Edit"
                            >
                                <Edit class="h-4 w-4" />
                            </button>
                            <button
                                @click.stop="deleteAddress(addr.id)"
                                class="rounded-lg bg-gray-50 p-2 text-gray-500 hover:bg-red-50 hover:text-red-600 md:bg-transparent md:p-1.5"
                                title="Delete"
                            >
                                <Trash2 class="h-4 w-4" />
                            </button>
                        </div>

                        <div class="pr-8">
                            <div class="mb-1 flex flex-wrap items-center gap-2">
                                <p class="text-sm font-bold text-gray-900">
                                    {{ addr.receiver_name }}
                                </p>
                                <span
                                    class="rounded bg-gray-100 px-2 py-0.5 text-xs font-bold text-gray-600 uppercase"
                                    >{{ addr.type }}</span
                                >
                                <span
                                    v-if="addr.is_default"
                                    class="rounded bg-brand-100 px-2 py-0.5 text-xs font-bold text-brand-600 uppercase"
                                    >Default</span
                                >
                            </div>
                            <p class="text-xs text-gray-500">
                                {{ addr.phone_number }}
                            </p>
                            <p
                                class="mt-2 pb-6 text-xs leading-relaxed text-gray-600 md:pb-0"
                            >
                                {{ addr.full_address }},
                                {{ addr.district?.name }}, {{ addr.city?.name }}
                            </p>
                        </div>
                    </div>

                    <button
                        @click="openCreateForm"
                        class="mt-4 flex w-full items-center justify-center gap-2 rounded-xl border-2 border-dashed border-brand-200 py-4 font-bold text-brand-500 transition-all hover:border-brand-400 hover:bg-brand-50 active:scale-95"
                    >
                        <Plus class="h-5 w-5" /> Tambah Alamat Baru
                    </button>

                    <div class="h-10 md:hidden"></div>
                </div>
            </div>
        </div>

        <AddressFormModal
            :show="isFormOpen"
            :address="editingAddress"
            @close="isFormOpen = false"
            @saved="handleSaved"
        />
    </div>
</template>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    width: 5px;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}

/* Safe Area Support for iPhone X+ */
.pt-safe-top {
    padding-top: env(safe-area-inset-top, 20px);
}
.pb-safe-bottom {
    padding-bottom: env(safe-area-inset-bottom, 20px);
}
</style>
