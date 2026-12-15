<script setup lang="ts">
import type { BannerCampaignForm } from '@/composables/useBannerCampaigns';
import type {
    AvailableBannerVariant,
    BannerVariantForm,
} from '@/lib/admin-types';
import { formatIDR } from '@/lib/format';

/**
 * Campaign create/edit modal: fields, image upload with
 * preview, and the variant discount picker.
 * Extracted verbatim from pages/Admin/Banner/Index.vue.
 */
defineProps<{
    show: boolean;
    isEditing: boolean;
    form: BannerCampaignForm;
    previewUrl: string | null;
    clientErrors: {
        title: string;
        subtitle: string;
        image: string;
        start_date: string;
        end_date: string;
        products: string;
    };
    search: string;
    filteredVariants: AvailableBannerVariant[];
    isSelected: (id: number) => boolean;
    getVariantForm: (id: number) => BannerVariantForm;
    toggleVariant: (id: number) => void;
}>();

defineEmits<{
    close: [];
    submit: [];
    'image-change': [event: Event];
    'update:search': [value: string];
    'update-field': [
        field: 'title' | 'subtitle' | 'start_date' | 'end_date',
        value: string,
    ];
}>();
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-50 flex items-center justify-center px-4"
    >
        <div
            @click="$emit('close')"
            class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"
        ></div>

        <form
            @submit.prevent="$emit('submit')"
            class="relative z-10 flex max-h-[90vh] w-full max-w-2xl flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-2xl"
        >
            <div
                class="flex shrink-0 items-center justify-between border-b border-gray-100 bg-gray-50/80 px-6 py-4 backdrop-blur"
            >
                <h3 class="text-lg font-extrabold text-gray-900">
                    {{ isEditing ? 'Edit Campaign' : 'New Campaign' }}
                </h3>
                <button
                    type="button"
                    @click="$emit('close')"
                    class="rounded-full p-1 text-gray-400 transition-colors hover:bg-gray-200 hover:text-gray-700"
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
                            d="M6 18L18 6M6 6l12 12"
                        ></path>
                    </svg>
                </button>
            </div>

            <div
                class="custom-scrollbar space-y-6 overflow-y-auto bg-white p-6"
            >
                <!-- Image Upload -->
                <div
                    class="group relative flex aspect-[21/9] cursor-pointer flex-col items-center justify-center overflow-hidden rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 transition-all hover:border-brand-600 hover:bg-brand-50/10"
                >
                    <img
                        v-if="previewUrl"
                        :src="previewUrl"
                        class="absolute inset-0 h-full w-full object-cover"
                    />
                    <div v-else class="p-4 text-center">
                        <svg
                            class="mx-auto mb-2 h-10 w-10 text-gray-300 transition-colors group-hover:text-brand-600"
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
                        <span
                            class="text-xs font-bold text-gray-500 uppercase group-hover:text-brand-700"
                            >Click to Upload Cover
                            <span class="text-red-500">*</span></span
                        >
                    </div>
                    <input
                        type="file"
                        class="absolute inset-0 cursor-pointer opacity-0"
                        @change="$emit('image-change', $event)"
                        accept="image/*"
                    />
                </div>
                <p
                    v-if="form.errors.image || clientErrors.image"
                    class="mt-1 text-xs font-bold text-red-600"
                >
                    {{ form.errors.image || clientErrors.image }}
                </p>

                <!-- Basic Info -->
                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label
                            class="mb-1.5 block text-xs font-extrabold tracking-wide text-gray-800 uppercase"
                            >Title <span class="text-red-500">*</span></label
                        >
                        <input
                            :value="form.title"
                            @input="
                                $emit(
                                    'update-field',
                                    'title',
                                    ($event.target as HTMLInputElement).value,
                                )
                            "
                            class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-900 transition-all placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600"
                            placeholder="e.g. 12.12 Sale"
                        />
                        <p
                            v-if="form.errors.title || clientErrors.title"
                            class="mt-1 text-xs font-bold text-red-600"
                        >
                            {{ form.errors.title || clientErrors.title }}
                        </p>
                    </div>
                    <div>
                        <label
                            class="mb-1.5 block text-xs font-extrabold tracking-wide text-gray-800 uppercase"
                            >Subtitle <span class="text-red-500">*</span></label
                        >
                        <input
                            :value="form.subtitle"
                            @input="
                                $emit(
                                    'update-field',
                                    'subtitle',
                                    ($event.target as HTMLInputElement).value,
                                )
                            "
                            class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-900 transition-all placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600"
                            placeholder="e.g. Up to 50% Off"
                        />
                        <p
                            v-if="clientErrors.subtitle"
                            class="mt-1 text-xs font-bold text-red-600"
                        >
                            {{ clientErrors.subtitle }}
                        </p>
                    </div>
                </div>

                <!-- Date -->
                <div
                    class="grid grid-cols-2 gap-4 rounded-xl border border-brand-100 bg-brand-50 p-4"
                >
                    <div>
                        <label
                            class="mb-1.5 block text-xs font-extrabold text-brand-700"
                            >Start Date (Live)
                            <span class="text-red-500">*</span></label
                        >
                        <input
                            type="datetime-local"
                            :value="form.start_date"
                            @input="
                                $emit(
                                    'update-field',
                                    'start_date',
                                    ($event.target as HTMLInputElement).value,
                                )
                            "
                            class="w-full rounded-lg border border-brand-100 bg-white px-3 py-2 text-xs font-bold text-gray-900 transition-all focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20"
                        />
                        <p
                            v-if="
                                form.errors.start_date ||
                                clientErrors.start_date
                            "
                            class="mt-1 text-xs font-bold text-red-600"
                        >
                            {{
                                form.errors.start_date ||
                                clientErrors.start_date
                            }}
                        </p>
                    </div>
                    <div>
                        <label
                            class="mb-1.5 block text-xs font-extrabold text-brand-700"
                            >End Date (Expire)
                            <span class="text-red-500">*</span></label
                        >
                        <input
                            type="datetime-local"
                            :value="form.end_date"
                            @input="
                                $emit(
                                    'update-field',
                                    'end_date',
                                    ($event.target as HTMLInputElement).value,
                                )
                            "
                            class="w-full rounded-lg border border-brand-100 bg-white px-3 py-2 text-xs font-bold text-gray-900 transition-all focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20"
                        />
                        <p
                            v-if="form.errors.end_date || clientErrors.end_date"
                            class="mt-1 text-xs font-bold text-red-600"
                        >
                            {{ form.errors.end_date || clientErrors.end_date }}
                        </p>
                    </div>
                </div>

                <!-- VARIANT SELECTOR -->
                <div
                    class="flex h-80 flex-col overflow-hidden rounded-xl border border-gray-200 shadow-sm"
                >
                    <div
                        class="flex shrink-0 items-center justify-between border-b border-gray-200 bg-gray-50 px-4 py-3"
                    >
                        <label
                            class="text-xs font-extrabold text-gray-700 uppercase"
                            >Select Variants & Discount</label
                        >
                        <input
                            :value="search"
                            @input="
                                $emit(
                                    'update:search',
                                    ($event.target as HTMLInputElement).value,
                                )
                            "
                            placeholder="Search variant..."
                            class="w-40 rounded-lg border border-gray-300 py-1.5 pl-3 text-xs font-medium text-gray-900 focus:ring-brand-600"
                        />
                    </div>

                    <div
                        class="custom-scrollbar flex-1 overflow-y-auto bg-white p-2"
                    >
                        <div class="grid grid-cols-1 gap-1">
                            <div
                                v-for="v in filteredVariants"
                                :key="v.id"
                                class="flex items-center gap-3 rounded-lg border p-2 transition-all"
                                :class="
                                    isSelected(v.id)
                                        ? 'border-brand-100 bg-brand-50'
                                        : 'border-transparent bg-white hover:bg-gray-50'
                                "
                            >
                                <!-- Checkbox -->
                                <input
                                    type="checkbox"
                                    :checked="isSelected(v.id)"
                                    @change="toggleVariant(v.id)"
                                    class="h-4 w-4 cursor-pointer rounded border-gray-300 text-brand-700 focus:ring-brand-600"
                                />

                                <!-- Thumb -->
                                <div
                                    class="h-8 w-8 shrink-0 overflow-hidden rounded border border-gray-200 bg-gray-100"
                                >
                                    <img
                                        :src="v.thumbnail ?? undefined"
                                        class="h-full w-full object-cover"
                                    />
                                </div>

                                <!-- Name -->
                                <div class="min-w-0 flex-1">
                                    <p
                                        class="truncate text-xs font-bold text-gray-800"
                                    >
                                        {{ v.full_name }}
                                    </p>
                                    <p
                                        class="text-[10px] font-medium text-gray-500"
                                    >
                                        {{ formatIDR(v.price) }}
                                    </p>
                                </div>

                                <!-- DISCOUNT INPUT -->
                                <div
                                    v-if="
                                        isSelected(v.id) && getVariantForm(v.id)
                                    "
                                    class="flex animate-in items-center gap-1 fade-in slide-in-from-right-2"
                                >
                                    <select
                                        v-model="
                                            getVariantForm(v.id).discount_type
                                        "
                                        class="h-7 cursor-pointer rounded-md border-gray-300 bg-white py-1 pr-5 pl-1 text-[10px] font-bold text-gray-800 focus:ring-brand-600"
                                    >
                                        <option value="percent">%</option>
                                        <option value="fixed">Rp</option>
                                    </select>
                                    <input
                                        type="number"
                                        v-model="
                                            getVariantForm(v.id).discount_value
                                        "
                                        class="h-7 w-16 rounded-md border-gray-300 px-2 py-1 text-center text-[10px] font-bold text-brand-700 focus:ring-brand-600"
                                        placeholder="0"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        class="border-t border-gray-200 bg-gray-50 px-4 py-2 text-right text-[10px] font-bold text-gray-600"
                    >
                        {{ form.variants.length }} variants selected.
                    </div>
                    <p
                        v-if="clientErrors.products"
                        class="border-t border-red-100 bg-red-50 py-1 text-center text-xs font-bold text-red-600"
                    >
                        {{ clientErrors.products }}
                    </p>
                </div>
            </div>

            <div
                class="flex shrink-0 justify-end gap-3 border-t border-gray-100 bg-gray-50 px-6 py-4"
            >
                <button
                    type="button"
                    @click="$emit('close')"
                    class="rounded-xl border border-gray-300 px-5 py-2.5 text-sm font-bold text-gray-700 transition-all hover:bg-gray-100"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="flex items-center gap-2 rounded-xl bg-brand-600 px-6 py-2.5 text-sm font-bold text-white shadow-md transition-all hover:bg-brand-700 hover:shadow-lg"
                >
                    <svg
                        v-if="form.processing"
                        class="h-4 w-4 animate-spin text-white"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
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
                    {{ form.processing ? 'Saving...' : 'Save Campaign' }}
                </button>
            </div>
        </form>
    </div>
</template>
