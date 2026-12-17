<script setup lang="ts">
import type { AdminProductForm } from '@/composables/useProductForm';
import { UNIT_OPTIONS } from '@/composables/useProductForm';

/**
 * Product variants table card (image, size, price, stock,
 * SKU per row). Extracted verbatim from
 * pages/Admin/Product/Create.vue.
 */
defineProps<{
    form: AdminProductForm;
}>();

defineEmits<{
    'add-variant': [];
    'remove-variant': [index: number];
    'variant-image': [index: number, event: Event];
    'update-variant-field': [
        index: number,
        field: 'volume_val' | 'volume_unit' | 'price' | 'stock' | 'sku',
        value: string,
    ];
}>();
</script>

<template>
    <div
        class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm"
    >
        <div
            class="flex items-center justify-between border-b border-gray-100 bg-gray-50/50 px-6 py-4"
        >
            <div>
                <h3
                    class="text-sm font-bold tracking-wide text-gray-900 uppercase"
                >
                    Varian Produk
                </h3>
                <p class="mt-0.5 text-xs text-gray-500">
                    Tambahkan ukuran, harga, dan stok.
                </p>
            </div>
            <button
                type="button"
                @click="$emit('add-variant')"
                class="rounded-lg bg-brand-600 px-3 py-1.5 text-xs font-bold text-white shadow-sm shadow-brand-100 transition-colors hover:bg-brand-700"
            >
                + Tambah Baris
            </button>
        </div>

        <div class="overflow-x-auto">
            <table
                class="responsive-table responsive-table-form w-full border-collapse text-left"
            >
                <thead>
                    <tr
                        class="border-b border-gray-200 bg-gray-50 text-xs font-extrabold tracking-wider text-gray-500 uppercase"
                    >
                        <th class="w-16 px-4 py-3 text-center">Gambar</th>
                        <th class="w-48 px-4 py-3">
                            Ukuran / Volume
                            <span class="text-red-500">*</span>
                        </th>
                        <th class="px-4 py-3">
                            Harga (Rp)
                            <span class="text-red-500">*</span>
                        </th>
                        <th class="w-28 px-4 py-3">
                            Stok <span class="text-red-500">*</span>
                        </th>
                        <th class="px-4 py-3">Kode SKU</th>
                        <th class="w-10 px-2 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr
                        v-for="(variant, index) in form.variants"
                        :key="index"
                        class="group transition-colors hover:bg-brand-50/10"
                    >
                        <td class="px-4 py-3 text-center align-middle">
                            <div
                                class="group/img relative mx-auto h-10 w-10 cursor-pointer overflow-hidden rounded-lg border border-gray-200 bg-gray-100 transition-colors hover:border-brand-600"
                            >
                                <img
                                    v-if="variant.preview"
                                    :src="variant.preview"
                                    class="h-full w-full object-cover"
                                />
                                <div
                                    v-else
                                    class="flex h-full w-full items-center justify-center text-gray-300 group-hover/img:text-brand-600"
                                >
                                    <svg
                                        class="h-5 w-5"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                                        ></path>
                                    </svg>
                                </div>
                                <input
                                    type="file"
                                    class="absolute inset-0 cursor-pointer opacity-0"
                                    @change="
                                        (e) => $emit('variant-image', index, e)
                                    "
                                    accept="image/*"
                                    title="Ganti Gambar"
                                />
                            </div>
                        </td>

                        <td
                            data-label="Ukuran / Volume"
                            class="px-4 py-3 align-middle"
                        >
                            <div
                                class="flex h-10 w-full overflow-hidden rounded-lg border border-gray-300 shadow-sm transition-all focus-within:border-brand-600 focus-within:ring-2 focus-within:ring-brand-600"
                            >
                                <input
                                    :value="variant.volume_val"
                                    @input="
                                        $emit(
                                            'update-variant-field',
                                            index,
                                            'volume_val',
                                            ($event.target as HTMLInputElement)
                                                .value,
                                        )
                                    "
                                    type="text"
                                    class="h-full w-full border-none px-2 text-center text-sm font-bold text-gray-900 placeholder:font-normal focus:ring-0"
                                    placeholder="0"
                                />
                                <div class="h-full w-px bg-gray-300"></div>
                                <div
                                    class="relative h-full bg-gray-100 transition-colors hover:bg-gray-200"
                                >
                                    <select
                                        :value="variant.volume_unit"
                                        @change="
                                            $emit(
                                                'update-variant-field',
                                                index,
                                                'volume_unit',
                                                (
                                                    $event.target as HTMLSelectElement
                                                ).value,
                                            )
                                        "
                                        class="block h-full w-[60px] cursor-pointer appearance-none truncate border-none bg-transparent pr-4 pl-1 text-center text-xs font-bold text-gray-700 focus:ring-0"
                                    >
                                        <option
                                            v-for="opt in UNIT_OPTIONS"
                                            :key="opt"
                                            :value="opt"
                                        >
                                            {{ opt }}
                                        </option>
                                    </select>
                                    <div
                                        class="pointer-events-none absolute inset-y-0 right-0.5 flex items-center px-1 text-gray-500"
                                    >
                                        <svg
                                            class="h-3 w-3"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M19 9l-7 7-7-7"
                                            ></path>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            <p
                                v-if="form.errors[`variants.${index}.volume`]"
                                class="mt-1 text-xs font-bold text-red-500"
                            >
                                Required
                            </p>
                        </td>

                        <td
                            data-label="Harga (Rp)"
                            class="px-4 py-3 align-middle"
                        >
                            <input
                                :value="variant.price"
                                @input="
                                    $emit(
                                        'update-variant-field',
                                        index,
                                        'price',
                                        ($event.target as HTMLInputElement)
                                            .value,
                                    )
                                "
                                type="number"
                                class="h-10 w-full rounded-lg border border-gray-300 bg-white px-3 text-sm font-medium text-gray-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-600"
                                placeholder="0"
                            />
                        </td>

                        <td data-label="Stok" class="px-4 py-3 align-middle">
                            <input
                                :value="variant.stock"
                                @input="
                                    $emit(
                                        'update-variant-field',
                                        index,
                                        'stock',
                                        ($event.target as HTMLInputElement)
                                            .value,
                                    )
                                "
                                type="number"
                                class="h-10 w-24 rounded-lg border border-gray-300 bg-white px-3 text-sm font-medium text-gray-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-600"
                                placeholder="0"
                            />
                        </td>

                        <td
                            data-label="SKU Code"
                            class="px-4 py-3 align-middle"
                        >
                            <input
                                :value="variant.sku"
                                @input="
                                    $emit(
                                        'update-variant-field',
                                        index,
                                        'sku',
                                        ($event.target as HTMLInputElement)
                                            .value,
                                    )
                                "
                                type="text"
                                class="h-10 w-full rounded-lg border border-gray-300 bg-gray-50 px-3 font-mono text-xs text-gray-500 transition-colors focus:border-brand-600 focus:bg-white focus:ring-1 focus:ring-brand-600"
                                placeholder="Auto-generated"
                            />
                        </td>

                        <td class="px-2 py-3 text-center align-middle">
                            <button
                                v-if="form.variants.length > 1"
                                type="button"
                                @click="$emit('remove-variant', index)"
                                class="rounded-md p-2 text-gray-300 transition-colors hover:text-red-500"
                            >
                                <svg
                                    class="h-5 w-5"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                                    ></path>
                                </svg>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div
            v-if="form.variants.length === 0"
            class="p-8 text-center text-sm text-gray-400"
        >
            Belum ada varian. Klik "+ Tambah Baris" untuk memulai.
        </div>
    </div>
</template>
