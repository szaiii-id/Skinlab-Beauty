<script setup lang="ts">
import type { ReturnOrderForm } from '@/composables/useReturnOrderForm';
import {
    AlertCircle,
    CheckCircle2,
    ChevronDown,
    DollarSign,
    RefreshCw,
    UploadCloud,
    X,
} from 'lucide-vue-next';

/**
 * Return-order form fields shared by the desktop modal and
 * the mobile bottom sheet (previously duplicated markup):
 * reason, description, solution choice, and evidence upload
 * with progress.
 * Extracted from components/orders/ReturnOrderModal.vue.
 */
defineProps<{
    form: ReturnOrderForm;
}>();

defineEmits<{
    'image-change': [event: Event];
    'clear-evidence': [];
    'update-field': [
        field: 'reason' | 'description' | 'solution',
        value: string,
    ];
}>();
</script>

<template>
    <div class="mb-6">
        <label class="mb-2 block text-sm font-bold text-gray-800"
            >Kenapa kamu mengembalikan barang ini?</label
        >
        <div class="relative">
            <select
                :value="form.reason"
                @change="
                    $emit(
                        'update-field',
                        'reason',
                        ($event.target as HTMLSelectElement).value,
                    )
                "
                class="block w-full cursor-pointer appearance-none rounded-xl border border-gray-300 bg-gray-50 p-3.5 pr-8 text-sm font-medium text-gray-900 transition-shadow focus:border-amber-500 focus:ring-2 focus:ring-amber-500"
            >
                <option value="Damaged / Not Working">
                    Rusak / Tidak Berfungsi
                </option>
                <option value="Product Mismatch (Wrong Item)">
                    Produk Tidak Sesuai (Barang Salah)
                </option>
                <option value="Incomplete Package">Paket Tidak Lengkap</option>
                <option value="Defective Quality">Kualitas Cacat</option>
            </select>
            <div
                class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500"
            >
                <ChevronDown class="h-4 w-4" />
            </div>
        </div>
        <p v-if="form.errors.reason" class="mt-1 text-xs text-red-600">
            {{ form.errors.reason }}
        </p>
    </div>

    <div class="mb-6">
        <label class="mb-2 block text-sm font-bold text-gray-800"
            >Deskripsi</label
        >
        <textarea
            :value="form.description"
            @input="
                $emit(
                    'update-field',
                    'description',
                    ($event.target as HTMLTextAreaElement).value,
                )
            "
            rows="3"
            class="w-full rounded-xl border border-gray-300 bg-gray-50 p-3 text-sm text-gray-900 transition-shadow placeholder:text-gray-400 focus:border-amber-500 focus:ring-2 focus:ring-amber-500"
            placeholder="Jelaskan masalahnya secara detail (min. 10 karakter)…"
        ></textarea>
        <p v-if="form.errors.description" class="mt-1 text-xs text-red-600">
            {{ form.errors.description }}
        </p>
    </div>

    <div class="mb-6">
        <label class="mb-3 block text-sm font-bold text-gray-800"
            >Solusi yang Diinginkan</label
        >
        <div class="grid grid-cols-2 gap-4">
            <label class="group relative cursor-pointer">
                <input
                    type="radio"
                    value="refund"
                    :checked="form.solution === 'refund'"
                    @change="$emit('update-field', 'solution', 'refund')"
                    class="peer sr-only"
                />
                <div
                    class="flex h-full flex-col items-center justify-center gap-2 rounded-xl border-2 border-gray-200 bg-white p-4 text-center transition-all peer-checked:border-amber-500 peer-checked:bg-amber-50 hover:border-amber-300"
                >
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-full bg-amber-100 text-amber-600"
                    >
                        <DollarSign class="h-5 w-5" />
                    </div>
                    <span
                        class="text-sm font-bold text-gray-700 peer-checked:text-amber-800"
                        >Pengembalian Dana</span
                    >
                </div>
                <div
                    class="absolute top-3 right-3 opacity-0 transition-opacity peer-checked:opacity-100"
                >
                    <CheckCircle2 class="h-5 w-5 fill-white text-amber-600" />
                </div>
            </label>

            <label class="group relative cursor-pointer">
                <input
                    type="radio"
                    value="exchange"
                    :checked="form.solution === 'exchange'"
                    @change="$emit('update-field', 'solution', 'exchange')"
                    class="peer sr-only"
                />
                <div
                    class="flex h-full flex-col items-center justify-center gap-2 rounded-xl border-2 border-gray-200 bg-white p-4 text-center transition-all peer-checked:border-amber-500 peer-checked:bg-amber-50 hover:border-amber-300"
                >
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-100 text-brand-600"
                    >
                        <RefreshCw class="h-5 w-5" />
                    </div>
                    <span
                        class="text-sm font-bold text-gray-700 peer-checked:text-amber-800"
                        >Tukar Barang</span
                    >
                </div>
                <div
                    class="absolute top-3 right-3 opacity-0 transition-opacity peer-checked:opacity-100"
                >
                    <CheckCircle2 class="h-5 w-5 fill-white text-amber-600" />
                </div>
            </label>
        </div>
    </div>

    <div class="mb-2">
        <label class="mb-2 block text-sm font-bold text-gray-800"
            >Unggah Bukti</label
        >
        <div class="group relative">
            <input
                type="file"
                aria-label="Unggah bukti pengembalian"
                @change="$emit('image-change', $event)"
                class="absolute inset-0 z-10 h-full w-full cursor-pointer opacity-0"
                accept="image/*,video/*"
            />
            <div
                class="flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 p-6 transition-colors group-hover:border-amber-300 group-hover:bg-amber-50"
                :class="{
                    'border-red-500 bg-red-50': form.errors.evidence,
                }"
            >
                <div v-if="!form.evidence">
                    <div
                        class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full border border-gray-200 bg-white shadow-sm"
                    >
                        <UploadCloud
                            class="h-6 w-6 text-gray-400 group-hover:text-amber-500"
                        />
                    </div>
                    <p class="text-center text-sm font-bold text-gray-700">
                        Klik untuk mengunggah bukti
                    </p>
                    <p class="mt-1 text-center text-xs text-gray-500">
                        Foto atau Video (Maks. 50MB)
                    </p>
                </div>

                <div v-else class="flex w-full items-center gap-3">
                    <div
                        class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-amber-100"
                    >
                        <CheckCircle2 class="h-6 w-6 text-amber-600" />
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-bold text-gray-900">
                            {{ form.evidence.name }}
                        </p>
                        <p class="text-xs text-gray-500">
                            {{ (form.evidence.size / 1024 / 1024).toFixed(2) }}
                            MB
                        </p>
                    </div>
                    <button
                        @click.prevent="$emit('clear-evidence')"
                        class="z-20 p-2 text-gray-400 hover:text-red-500"
                    >
                        <X class="h-5 w-5" />
                    </button>
                </div>
            </div>
        </div>
        <p
            v-if="form.errors.evidence"
            class="mt-1 flex items-center gap-1 text-xs font-medium text-red-600"
        >
            <AlertCircle class="h-3 w-3" />
            {{ form.errors.evidence }}
        </p>

        <div v-if="form.progress" class="mt-3">
            <div
                class="mb-1 flex justify-between text-xs font-bold text-gray-600"
            >
                <span>Mengunggah…</span>
                <span>{{ form.progress.percentage }}%</span>
            </div>
            <div class="h-2 w-full overflow-hidden rounded-full bg-gray-200">
                <div
                    class="h-2 rounded-full bg-amber-500 transition-all duration-300"
                    :style="{
                        width: form.progress.percentage + '%',
                    }"
                ></div>
            </div>
        </div>
    </div>
</template>
