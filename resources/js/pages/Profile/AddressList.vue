<script setup lang="ts">
import AddressFormModal from '@/components/addresses/AddressFormModal.vue';
import DeleteConfirmationModal from '@/components/DeleteConfirmationModal.vue';
import { useAddress } from '@/composables/useAddress';
import type { UserAddressRow } from '@/lib/address-types';
import {
    Briefcase,
    ChevronDown,
    ChevronUp,
    Home,
    MapPin,
    Pencil,
    Plus,
    Star,
    Trash2,
} from 'lucide-vue-next';
import { computed, onMounted, ref } from 'vue';

// Use Composable
const { addresses, loading, loadAddresses, deleteAddress, setDefaultAddress } =
    useAddress();

// State
const showForm = ref(false);
const editingAddress = ref<UserAddressRow | null>(null);
const showDeleteModal = ref(false);
const deletingAddress = ref<UserAddressRow | null>(null);
const showAllAddresses = ref(false);

// --- COMPUTED PROPERTIES ---
const defaultAddress = computed(() => {
    return (
        addresses.value.find((addr) => addr.is_default) || addresses.value[0]
    );
});

const otherAddresses = computed(() => {
    if (!defaultAddress.value) return [];
    return addresses.value.filter(
        (addr) => addr.id !== defaultAddress.value.id,
    );
});

// --- MODAL HANDLERS ---
const openCreateForm = () => {
    editingAddress.value = null;
    showForm.value = true;
};

const openEditForm = (address: UserAddressRow) => {
    editingAddress.value = address;
    showForm.value = true;
};

const closeForm = () => {
    showForm.value = false;
    editingAddress.value = null;
};

const handleSaved = () => {
    closeForm();
    loadAddresses();
};

// --- DELETE HANDLERS ---
const openDeleteModal = (address: UserAddressRow) => {
    deletingAddress.value = address;
    showDeleteModal.value = true;
};

const closeDeleteModal = () => {
    showDeleteModal.value = false;
    deletingAddress.value = null;
};

const handleDeleteConfirmed = async (address: UserAddressRow) => {
    const result = await deleteAddress(address.id);
    if (result.success) {
        closeDeleteModal();
        loadAddresses();
    }
};

// --- SET DEFAULT HANDLER ---
const handleSetDefault = async (id: number) => {
    await setDefaultAddress(id);
    await loadAddresses();
};

const toggleShowAll = () => {
    showAllAddresses.value = !showAllAddresses.value;
};

onMounted(() => {
    loadAddresses();
});
</script>

<template>
    <div
        class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm sm:p-6"
    >
        <div
            class="mb-6 flex flex-col items-start justify-between gap-4 border-b border-gray-100 pb-4 sm:flex-row sm:items-center"
        >
            <div class="flex items-center gap-3">
                <div class="rounded-lg bg-rose-100 p-2 text-rose-600">
                    <MapPin class="h-5 w-5" />
                </div>
                <div>
                    <h2 class="text-base font-bold text-gray-900 sm:text-lg">
                        Address Book
                    </h2>
                    <p class="text-xs text-gray-500">
                        Manage your shipping addresses.
                    </p>
                </div>
            </div>
            <button
                @click="openCreateForm"
                class="flex w-full items-center justify-center gap-2 rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-bold text-white shadow-md transition hover:bg-rose-700 hover:shadow-lg active:scale-95 sm:w-auto sm:active:scale-100"
            >
                <Plus class="h-4 w-4" />
                <span>Add Address</span>
            </button>
        </div>

        <div v-if="loading" class="py-12 text-center">
            <div
                class="mx-auto mb-3 h-8 w-8 animate-spin rounded-full border-b-2 border-rose-600"
            ></div>
            <p class="text-sm text-gray-500">Loading addresses...</p>
        </div>

        <div
            v-else-if="addresses.length === 0"
            class="rounded-2xl border-2 border-dashed border-gray-100 bg-gray-50/50 py-12 text-center"
        >
            <div
                class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full border border-gray-100 bg-white shadow-sm"
            >
                <MapPin class="h-6 w-6 text-gray-300" />
            </div>
            <p class="mb-1 font-bold text-gray-900">No saved addresses</p>
            <p class="mb-4 text-xs text-gray-400">
                Add an address for faster checkout.
            </p>
            <button
                @click="openCreateForm"
                class="text-sm font-bold text-rose-600 hover:underline"
            >
                Add Address Now
            </button>
        </div>

        <div v-else class="space-y-6">
            <div
                v-if="defaultAddress"
                class="relative rounded-2xl border border-rose-200 bg-rose-50/30 p-5 transition-all hover:shadow-md"
            >
                <div class="absolute top-4 right-4">
                    <span
                        class="flex items-center gap-1 rounded-full bg-rose-100 px-2 py-1 text-[10px] font-bold tracking-wide text-rose-700 uppercase"
                    >
                        <Star class="h-3 w-3 fill-rose-700" /> Default
                    </span>
                </div>

                <div class="flex items-start gap-4">
                    <div
                        class="mt-1 shrink-0 rounded-full border border-rose-100 bg-white p-2 text-rose-600 shadow-sm"
                    >
                        <Home
                            v-if="defaultAddress.type === 'home'"
                            class="h-5 w-5"
                        />
                        <Briefcase
                            v-else-if="defaultAddress.type === 'office'"
                            class="h-5 w-5"
                        />
                        <MapPin v-else class="h-5 w-5" />
                    </div>

                    <div class="min-w-0 flex-1 pr-16">
                        <div class="mb-1 flex items-center gap-2">
                            <span
                                class="rounded border border-gray-200 bg-white px-2 py-0.5 text-[10px] font-bold tracking-wider text-gray-500 uppercase"
                            >
                                {{ defaultAddress.type }}
                            </span>
                        </div>
                        <h4
                            class="mb-1 truncate text-base font-bold text-gray-900"
                        >
                            {{ defaultAddress.receiver_name }}
                        </h4>
                        <p class="mb-2 text-sm font-medium text-gray-600">
                            {{ defaultAddress.phone_number }}
                        </p>
                        <p
                            class="line-clamp-2 text-sm leading-relaxed text-gray-600"
                        >
                            {{ defaultAddress.full_address }}
                        </p>
                        <p class="mt-1 text-xs text-gray-500">
                            {{ defaultAddress.district?.name }},
                            {{ defaultAddress.city?.name }},
                            {{ defaultAddress.province?.name }} -
                            {{ defaultAddress.postal_code }}
                        </p>
                    </div>
                </div>

                <div class="mt-4 border-t border-rose-100 pt-4">
                    <button
                        @click="openEditForm(defaultAddress)"
                        class="flex w-full items-center justify-center gap-2 rounded-xl border border-rose-200 bg-white py-2.5 text-sm font-bold text-rose-600 shadow-sm transition hover:bg-rose-50 active:scale-95 sm:hidden"
                    >
                        <Pencil class="h-4 w-4" /> Edit Address
                    </button>

                    <div class="hidden justify-end sm:flex">
                        <button
                            @click="openEditForm(defaultAddress)"
                            class="flex items-center gap-1 rounded px-3 py-1.5 text-sm font-bold text-blue-600 transition hover:bg-blue-50 hover:text-blue-700"
                        >
                            <Pencil class="h-3.5 w-3.5" /> Edit
                        </button>
                    </div>
                </div>
            </div>

            <div v-if="otherAddresses.length > 0">
                <button
                    @click="toggleShowAll"
                    class="mb-4 flex w-full items-center justify-between rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm font-bold text-gray-600 transition-colors hover:bg-gray-100"
                >
                    <span>{{
                        showAllAddresses
                            ? 'Hide Other Addresses'
                            : `Show ${otherAddresses.length} Other Addresses`
                    }}</span>
                    <component
                        :is="showAllAddresses ? ChevronUp : ChevronDown"
                        class="h-4 w-4 text-gray-500"
                    />
                </button>

                <div
                    v-if="showAllAddresses"
                    class="animate-in space-y-4 duration-300 fade-in slide-in-from-top-2"
                >
                    <div
                        v-for="address in otherAddresses"
                        :key="address.id"
                        class="relative rounded-2xl border border-gray-200 bg-white p-5 transition-all hover:border-gray-300 hover:shadow-md"
                    >
                        <div class="flex items-start gap-4">
                            <div
                                class="mt-1 shrink-0 rounded-full bg-gray-50 p-2 text-gray-500"
                            >
                                <Home
                                    v-if="address.type === 'home'"
                                    class="h-5 w-5"
                                />
                                <Briefcase
                                    v-else-if="address.type === 'office'"
                                    class="h-5 w-5"
                                />
                                <MapPin v-else class="h-5 w-5" />
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="mb-1 flex items-center gap-2">
                                    <span
                                        class="rounded border border-gray-200 bg-gray-100 px-2 py-0.5 text-[10px] font-bold tracking-wider text-gray-500 uppercase"
                                    >
                                        {{ address.type }}
                                    </span>
                                </div>
                                <h4
                                    class="mb-1 truncate text-base font-bold text-gray-900"
                                >
                                    {{ address.receiver_name }}
                                </h4>
                                <p class="mb-2 text-sm text-gray-600">
                                    {{ address.phone_number }}
                                </p>
                                <p
                                    class="line-clamp-2 text-sm leading-relaxed text-gray-600"
                                >
                                    {{ address.full_address }}
                                </p>
                                <p class="mt-1 text-xs text-gray-500">
                                    {{ address.district?.name }},
                                    {{ address.city?.name }},
                                    {{ address.province?.name }} -
                                    {{ address.postal_code }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-4 border-t border-gray-100 pt-4">
                            <div class="grid grid-cols-3 gap-2 sm:hidden">
                                <button
                                    @click="handleSetDefault(address.id)"
                                    class="col-span-1 flex flex-col items-center justify-center gap-1 rounded-lg border border-gray-200 bg-gray-50 py-2 text-gray-600 transition hover:bg-gray-100 active:scale-95"
                                >
                                    <Star class="h-4 w-4" />
                                    <span class="text-[10px] font-bold"
                                        >Default</span
                                    >
                                </button>
                                <button
                                    @click="openEditForm(address)"
                                    class="col-span-1 flex flex-col items-center justify-center gap-1 rounded-lg border border-blue-100 bg-blue-50 py-2 text-blue-600 transition hover:bg-blue-100 active:scale-95"
                                >
                                    <Pencil class="h-4 w-4" />
                                    <span class="text-[10px] font-bold"
                                        >Edit</span
                                    >
                                </button>
                                <button
                                    @click="openDeleteModal(address)"
                                    class="col-span-1 flex flex-col items-center justify-center gap-1 rounded-lg border border-red-100 bg-red-50 py-2 text-red-600 transition hover:bg-red-100 active:scale-95"
                                >
                                    <Trash2 class="h-4 w-4" />
                                    <span class="text-[10px] font-bold"
                                        >Delete</span
                                    >
                                </button>
                            </div>

                            <div
                                class="hidden items-center justify-end gap-3 sm:flex"
                            >
                                <button
                                    @click="handleSetDefault(address.id)"
                                    class="mr-auto flex items-center gap-1 text-xs font-bold tracking-wide text-gray-400 uppercase transition-colors hover:text-rose-600"
                                >
                                    <Star class="h-3 w-3" /> Set Default
                                </button>

                                <button
                                    @click="openEditForm(address)"
                                    class="flex items-center gap-1 rounded px-3 py-1.5 text-sm font-bold text-blue-600 transition hover:bg-blue-50 hover:text-blue-700"
                                >
                                    <Pencil class="h-3.5 w-3.5" /> Edit
                                </button>

                                <button
                                    @click="openDeleteModal(address)"
                                    class="flex items-center gap-1 rounded px-3 py-1.5 text-sm font-bold text-red-600 transition hover:bg-red-50 hover:text-red-700"
                                >
                                    <Trash2 class="h-3.5 w-3.5" /> Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <AddressFormModal
            :show="showForm"
            :address="editingAddress"
            @close="closeForm"
            @saved="handleSaved"
        />

        <DeleteConfirmationModal
            :show="showDeleteModal"
            :address="deletingAddress"
            @close="closeDeleteModal"
            @confirmed="handleDeleteConfirmed"
        />
    </div>
</template>
