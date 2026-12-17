<script setup lang="ts">
import type { RewardForm } from '@/composables/useRewardForm';
import { formatIDR } from '@/lib/format';
import {
    Calendar,
    Check,
    DollarSign,
    Gift,
    Plus,
    Target,
    Users,
} from 'lucide-vue-next';

/**
 * Reward form fields shared by the desktop modal and the
 * mobile bottom sheet (previously duplicated markup):
 * basic info + image, pricing & value, stock/limits, and
 * claim/active toggles.
 * Extracted from components/rewards/RewardFormModal.vue.
 */
defineProps<{
    form: RewardForm;
}>();

defineEmits<{
    'image-change': [event: Event];
    'update-field': [
        field:
            | 'name'
            | 'description'
            | 'points_required'
            | 'type'
            | 'value'
            | 'min_spend'
            | 'stock'
            | 'max_per_user'
            | 'validity_days'
            | 'is_claim_only'
            | 'is_active',
        value: string | number | boolean,
    ];
}>();
</script>

<template>
    <div class="grid gap-6 md:grid-cols-3">
        <div class="space-y-4 md:col-span-2">
            <div>
                <label
                    class="mb-1.5 block text-xs font-bold tracking-wide text-gray-700 uppercase"
                    >Nama Reward</label
                >
                <input
                    :value="form.name"
                    @input="
                        $emit(
                            'update-field',
                            'name',
                            ($event.target as HTMLInputElement).value,
                        )
                    "
                    type="text"
                    placeholder="e.g. 10k Discount Voucher"
                    class="h-12 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-gray-900 shadow-sm transition-all focus:border-brand-500 focus:ring-brand-500"
                />
                <p v-if="form.errors.name" class="mt-1 text-xs text-red-500">
                    {{ form.errors.name }}
                </p>
            </div>
            <div>
                <label
                    class="mb-1.5 block text-xs font-bold tracking-wide text-gray-700 uppercase"
                    >Deskripsi (Internal)</label
                >
                <textarea
                    :value="form.description"
                    @input="
                        $emit(
                            'update-field',
                            'description',
                            ($event.target as HTMLInputElement).value,
                        )
                    "
                    placeholder="Short description..."
                    class="min-h-[80px] w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                ></textarea>
            </div>
        </div>

        <div class="md:col-span-1">
            <label
                class="mb-1.5 block text-xs font-bold tracking-wide text-gray-700 uppercase"
                >Gambar/Ikon</label
            >
            <div
                class="relative flex aspect-square w-full cursor-pointer items-center justify-center overflow-hidden rounded-xl border-2 border-dashed border-gray-300 bg-white transition-colors hover:bg-gray-50"
            >
                <img
                    v-if="form.image_preview_url"
                    :src="form.image_preview_url"
                    class="absolute inset-0 h-full w-full object-cover"
                />
                <div v-else class="text-center text-gray-400">
                    <Gift class="mx-auto mb-1 h-8 w-8" />
                    <span class="text-xs font-bold">Unggah</span>
                </div>
                <input
                    type="file"
                    @change="$emit('image-change', $event)"
                    class="absolute inset-0 cursor-pointer opacity-0"
                    accept="image/*"
                />
            </div>
        </div>
    </div>

    <div
        class="space-y-5 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm"
    >
        <h4
            class="flex items-center gap-2 border-b border-gray-100 pb-3 text-lg font-bold text-gray-900"
        >
            <DollarSign class="h-5 w-5 text-brand-500" /> Harga & Nilai
        </h4>

        <div class="grid gap-6 md:grid-cols-3">
            <div>
                <label
                    class="mb-1.5 block text-xs font-bold tracking-wide text-gray-700 uppercase"
                    >Biaya Poin</label
                >
                <div class="relative">
                    <input
                        :value="form.points_required"
                        @input="
                            $emit(
                                'update-field',
                                'points_required',
                                Number(
                                    ($event.target as HTMLInputElement).value,
                                ),
                            )
                        "
                        type="number"
                        min="0"
                        class="h-12 w-full rounded-xl border border-gray-200 bg-white py-3 pr-12 pl-4 text-center text-lg font-bold text-gray-900 shadow-sm focus:border-amber-500 focus:ring-amber-500"
                    />
                    <span
                        class="absolute top-1/2 right-4 -translate-y-1/2 text-xs font-bold text-gray-400"
                        >PTS</span
                    >
                </div>
                <p
                    v-if="form.errors.points_required"
                    class="mt-1 text-xs text-red-500"
                >
                    {{ form.errors.points_required }}
                </p>
            </div>

            <div>
                <label
                    class="mb-1.5 block text-xs font-bold tracking-wide text-gray-700 uppercase"
                    >Jenis Diskon</label
                >
                <select
                    :value="form.type"
                    @change="
                        $emit(
                            'update-field',
                            'type',
                            ($event.target as HTMLSelectElement).value,
                        )
                    "
                    class="h-12 w-full cursor-pointer appearance-none rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm font-medium text-gray-900 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                >
                    <option value="percent">Persentase (%)</option>
                    <option value="fixed">Nominal Tetap (IDR)</option>
                </select>
            </div>

            <div>
                <label
                    class="mb-1.5 block text-xs font-bold tracking-wide text-gray-700 uppercase"
                    >Nilai</label
                >
                <div class="relative">
                    <span
                        class="absolute top-1/2 left-3 -translate-y-1/2 text-xs font-bold text-gray-500"
                    >
                        {{ form.type === 'percent' ? '%' : 'IDR' }}
                    </span>
                    <input
                        :value="form.value"
                        @input="
                            $emit(
                                'update-field',
                                'value',
                                Number(
                                    ($event.target as HTMLInputElement).value,
                                ),
                            )
                        "
                        type="number"
                        min="0"
                        class="h-12 w-full rounded-xl border border-gray-200 py-3 pr-4 pl-10 text-lg font-bold text-gray-900 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                    />
                </div>
                <p v-if="form.errors.value" class="mt-1 text-xs text-red-500">
                    {{ form.errors.value }}
                </p>
            </div>
        </div>

        <div>
            <label
                class="mb-1.5 block text-xs font-bold tracking-wide text-gray-700 uppercase"
                >Syarat Pembelian Minimum</label
            >
            <div class="relative">
                <span
                    class="absolute top-1/2 left-3 -translate-y-1/2 text-xs font-bold text-gray-500"
                    >IDR</span
                >
                <input
                    :value="form.min_spend"
                    @input="
                        $emit(
                            'update-field',
                            'min_spend',
                            Number(($event.target as HTMLInputElement).value),
                        )
                    "
                    type="number"
                    min="0"
                    class="h-12 w-full rounded-xl border border-gray-200 py-3 pr-4 pl-10 text-lg font-bold text-gray-900 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                />
            </div>
            <p class="mt-1 text-xs font-medium text-gray-400">
                Preview: {{ formatIDR(form.min_spend) }}
            </p>
        </div>
    </div>

    <div
        class="space-y-5 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm"
    >
        <h4
            class="flex items-center gap-2 border-b border-gray-100 pb-3 text-lg font-bold text-gray-900"
        >
            <Target class="h-5 w-5 text-emerald-500" /> Rules & Limits
        </h4>

        <div class="grid gap-6 md:grid-cols-3">
            <div>
                <label
                    class="mb-1.5 block flex items-center gap-1 text-xs font-bold tracking-wide text-gray-700 uppercase"
                    ><Plus class="h-3 w-3" /> Stok</label
                >
                <input
                    :value="form.stock"
                    @input="
                        $emit(
                            'update-field',
                            'stock',
                            Number(($event.target as HTMLInputElement).value),
                        )
                    "
                    type="number"
                    min="1"
                    class="h-12 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-center text-lg font-bold text-gray-900 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                />
            </div>

            <div>
                <label
                    class="mb-1.5 block flex items-center gap-1 text-xs font-bold tracking-wide text-gray-700 uppercase"
                    ><Users class="h-3 w-3" /> Maks. per Pengguna</label
                >
                <input
                    :value="form.max_per_user"
                    @input="
                        $emit(
                            'update-field',
                            'max_per_user',
                            Number(($event.target as HTMLInputElement).value),
                        )
                    "
                    type="number"
                    min="0"
                    placeholder="0 = Unlimited"
                    class="h-12 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-center text-lg font-bold text-gray-900 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                />
            </div>

            <div>
                <label
                    class="mb-1.5 block flex items-center gap-1 text-xs font-bold tracking-wide text-gray-700 uppercase"
                    ><Calendar class="h-3 w-3" /> Masa Berlaku</label
                >
                <div class="relative">
                    <input
                        :value="form.validity_days"
                        @input="
                            $emit(
                                'update-field',
                                'validity_days',
                                Number(
                                    ($event.target as HTMLInputElement).value,
                                ),
                            )
                        "
                        type="number"
                        min="1"
                        class="h-12 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-center text-lg font-bold text-gray-900 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                    />
                    <span
                        class="absolute top-1/2 right-3 -translate-y-1/2 text-xs font-bold text-gray-400"
                        >HARI</span
                    >
                </div>
            </div>
        </div>

        <div
            class="flex items-center justify-between rounded-xl border border-gray-200 bg-gray-50 p-4"
        >
            <label
                class="flex cursor-pointer items-center gap-2 text-sm font-bold text-gray-800"
            >
                <Target class="h-4 w-4 text-brand-500" />
                Redemption Mode
            </label>

            <label class="relative inline-flex cursor-pointer items-center">
                <input
                    type="checkbox"
                    :checked="form.is_claim_only"
                    @change="
                        $emit(
                            'update-field',
                            'is_claim_only',
                            ($event.target as HTMLInputElement).checked,
                        )
                    "
                    class="peer sr-only"
                />
                <div
                    class="peer h-6 w-11 rounded-full bg-gray-200 shadow-inner peer-checked:bg-brand-600 peer-focus:outline-none after:absolute after:top-[2px] after:left-[2px] after:h-5 after:w-5 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:after:translate-x-full peer-checked:after:border-white"
                ></div>
                <span class="ml-3 text-sm font-medium text-gray-700"
                    >Khusus Hadiah/Klaim</span
                >
            </label>
        </div>

        <div class="flex items-center justify-between pt-2">
            <label
                class="flex items-center gap-2 text-sm font-bold text-gray-800"
            >
                <Check class="h-4 w-4 text-emerald-500" />
                Active Status
            </label>
            <label class="relative inline-flex cursor-pointer items-center">
                <input
                    type="checkbox"
                    :checked="form.is_active"
                    @change="
                        $emit(
                            'update-field',
                            'is_active',
                            ($event.target as HTMLInputElement).checked,
                        )
                    "
                    class="peer sr-only"
                />
                <div
                    class="peer h-6 w-11 rounded-full bg-gray-200 shadow-sm peer-checked:bg-emerald-500 peer-focus:outline-none after:absolute after:top-[2px] after:left-[2px] after:h-5 after:w-5 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:after:translate-x-full peer-checked:after:border-white"
                ></div>
            </label>
        </div>
    </div>
</template>
