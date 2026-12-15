<script setup lang="ts">
import { formatIDR } from '@/lib/format';
import type { RewardRow } from '@/lib/reward-types';
import { useForm } from '@inertiajs/vue3';
import {
    Calendar,
    Check,
    ChevronDown,
    DollarSign,
    Gift,
    Plus,
    Target,
    Ticket,
    Trash2,
    Users,
    X,
} from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { watch } from 'vue';

const props = defineProps<{
    show?: boolean;
    isEdit?: boolean;
    initialData?: RewardRow | null;
}>();

const emit = defineEmits(['close', 'delete']);

// --- FORM SETUP ---
const form = useForm<{
    id: number | null;
    name: string;
    description: string;
    image: File | null;
    image_preview_url: string | null;
    points_required: number;
    type: string;
    value: number;
    min_spend: number;
    stock: number;
    max_per_user: number;
    validity_days: number;
    is_claim_only: boolean;
    is_active: boolean;
    _method: string;
}>({
    id: null,
    name: '',
    description: '',
    image: null,
    image_preview_url: null,
    points_required: 0,
    type: 'percent', // 'fixed' atau 'percent'
    value: 0,
    min_spend: 0,
    stock: 999,
    max_per_user: 0,
    validity_days: 30,
    is_claim_only: false,
    is_active: true,
    _method: 'post',
});

// --- WATCHERS ---
watch(
    () => props.show,
    (newVal) => {
        if (newVal) {
            if (props.isEdit && props.initialData) {
                const data = props.initialData;
                form.id = data.id;
                form.name = data.name;
                form.description = data.description ?? '';
                form.points_required = data.points_required;
                form.type = data.type;
                form.value = Number(data.value ?? 0);
                form.min_spend = Number(data.min_spend ?? 0);
                form.stock = data.stock;
                form.max_per_user = data.max_per_user ?? 0;
                form.validity_days = data.validity_days ?? 30;
                form.is_claim_only = !!data.is_claim_only;
                form.is_active = !!data.is_active;
                form.image_preview_url = data.image
                    ? `/storage/${data.image}`
                    : null;
                form._method = 'put';
            } else {
                form.reset();
                form.image_preview_url = null;
                form._method = 'post';
                form.points_required = 100;
                form.stock = 100;
                form.validity_days = 30;
            }
        }
    },
);

const handleImageUpload = (e: Event) => {
    const file = (e.target as HTMLInputElement).files?.[0];
    if (file) {
        form.image = file;
        form.image_preview_url = URL.createObjectURL(file);
    } else {
        form.image = null;
        form.image_preview_url = null;
    }
};

const submit = () => {
    const url = props.isEdit
        ? route('admin.rewards.update', form.id ?? 0)
        : route('admin.rewards.store');

    form.post(url, {
        forceFormData: true,
        onSuccess: () => {
            emit('close');
            form.reset();
            Swal.fire({
                icon: 'success',
                title: 'Saved!',
                text: 'Reward data has been updated.',
                confirmButtonColor: '#e11d48',
            });
        },
        onError: (errors) => {
            console.error(errors);
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Please check the form for errors.',
                confirmButtonColor: '#e11d48',
            });
        },
    });
};
</script>

<template>
    <div v-if="show">
        <div
            class="fixed inset-0 z-[100] bg-black/60 backdrop-blur-sm transition-opacity"
            @click="$emit('close')"
        ></div>

        <div
            class="pointer-events-none fixed inset-0 z-[101] hidden items-center justify-center p-4 md:flex"
        >
            <div
                class="pointer-events-auto flex max-h-[90vh] w-full max-w-3xl animate-in flex-col overflow-hidden rounded-[1.5rem] bg-white shadow-2xl ring-1 ring-white/50 duration-300 fade-in zoom-in"
            >
                <div
                    class="flex shrink-0 items-center justify-between border-b border-gray-100 bg-white px-8 py-5"
                >
                    <div>
                        <h3
                            class="flex items-center gap-2 text-xl font-black tracking-tight text-gray-900"
                        >
                            <span class="rounded-lg bg-rose-100 p-1.5"
                                ><Ticket class="h-5 w-5 text-rose-600"
                            /></span>
                            {{ isEdit ? 'Edit Reward' : 'Create New Reward' }}
                        </h3>
                        <p class="mt-0.5 ml-9 text-xs text-gray-400">
                            Configure loyalty points and voucher details.
                        </p>
                    </div>
                    <button
                        @click="$emit('close')"
                        class="rounded-full bg-gray-50 p-2 text-gray-400 transition-colors hover:bg-gray-100 hover:text-rose-500"
                    >
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <form
                    @submit.prevent="submit"
                    class="custom-scrollbar space-y-6 overflow-y-auto bg-[#FAFAFA] p-8"
                >
                    <div class="grid gap-6 md:grid-cols-3">
                        <div class="space-y-4 md:col-span-2">
                            <div>
                                <label
                                    class="mb-1.5 block text-xs font-bold tracking-wide text-gray-700 uppercase"
                                    >Reward Name</label
                                >
                                <input
                                    v-model="form.name"
                                    type="text"
                                    placeholder="e.g. 10k Discount Voucher"
                                    class="h-12 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-gray-900 shadow-sm transition-all focus:border-rose-500 focus:ring-rose-500"
                                />
                                <p
                                    v-if="form.errors.name"
                                    class="mt-1 text-xs text-red-500"
                                >
                                    {{ form.errors.name }}
                                </p>
                            </div>
                            <div>
                                <label
                                    class="mb-1.5 block text-xs font-bold tracking-wide text-gray-700 uppercase"
                                    >Description (Internal)</label
                                >
                                <textarea
                                    v-model="form.description"
                                    placeholder="Short description..."
                                    class="min-h-[80px] w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm focus:border-rose-500 focus:ring-rose-500"
                                ></textarea>
                            </div>
                        </div>

                        <div class="md:col-span-1">
                            <label
                                class="mb-1.5 block text-xs font-bold tracking-wide text-gray-700 uppercase"
                                >Image/Icon</label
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
                                    <span class="text-xs font-bold"
                                        >Upload</span
                                    >
                                </div>
                                <input
                                    type="file"
                                    @change="handleImageUpload"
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
                            <DollarSign class="h-5 w-5 text-rose-500" /> Pricing
                            & Value
                        </h4>

                        <div class="grid gap-6 md:grid-cols-3">
                            <div>
                                <label
                                    class="mb-1.5 block text-xs font-bold tracking-wide text-gray-700 uppercase"
                                    >Points Cost</label
                                >
                                <div class="relative">
                                    <input
                                        v-model="form.points_required"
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
                                    >Discount Type</label
                                >
                                <select
                                    v-model="form.type"
                                    class="h-12 w-full cursor-pointer appearance-none rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm font-medium text-gray-900 shadow-sm focus:border-rose-500 focus:ring-rose-500"
                                >
                                    <option value="percent">
                                        Percentage (%)
                                    </option>
                                    <option value="fixed">
                                        Fixed Amount (IDR)
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label
                                    class="mb-1.5 block text-xs font-bold tracking-wide text-gray-700 uppercase"
                                    >Value</label
                                >
                                <div class="relative">
                                    <span
                                        class="absolute top-1/2 left-3 -translate-y-1/2 text-xs font-bold text-gray-500"
                                    >
                                        {{
                                            form.type === 'percent'
                                                ? '%'
                                                : 'IDR'
                                        }}
                                    </span>
                                    <input
                                        v-model="form.value"
                                        type="number"
                                        min="0"
                                        class="h-12 w-full rounded-xl border border-gray-200 py-3 pr-4 pl-10 text-lg font-bold text-gray-900 shadow-sm focus:border-rose-500 focus:ring-rose-500"
                                    />
                                </div>
                                <p
                                    v-if="form.errors.value"
                                    class="mt-1 text-xs text-red-500"
                                >
                                    {{ form.errors.value }}
                                </p>
                            </div>
                        </div>

                        <div>
                            <label
                                class="mb-1.5 block text-xs font-bold tracking-wide text-gray-700 uppercase"
                                >Minimum Purchase Requirement</label
                            >
                            <div class="relative">
                                <span
                                    class="absolute top-1/2 left-3 -translate-y-1/2 text-xs font-bold text-gray-500"
                                    >IDR</span
                                >
                                <input
                                    v-model="form.min_spend"
                                    type="number"
                                    min="0"
                                    class="h-12 w-full rounded-xl border border-gray-200 py-3 pr-4 pl-10 text-lg font-bold text-gray-900 shadow-sm focus:border-rose-500 focus:ring-rose-500"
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
                            <Target class="h-5 w-5 text-emerald-500" /> Rules &
                            Limits
                        </h4>

                        <div class="grid gap-6 md:grid-cols-3">
                            <div>
                                <label
                                    class="mb-1.5 block flex items-center gap-1 text-xs font-bold tracking-wide text-gray-700 uppercase"
                                    ><Plus class="h-3 w-3" /> Stock</label
                                >
                                <input
                                    v-model="form.stock"
                                    type="number"
                                    min="1"
                                    class="h-12 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-center text-lg font-bold text-gray-900 shadow-sm focus:border-rose-500 focus:ring-rose-500"
                                />
                            </div>

                            <div>
                                <label
                                    class="mb-1.5 block flex items-center gap-1 text-xs font-bold tracking-wide text-gray-700 uppercase"
                                    ><Users class="h-3 w-3" /> Max/User</label
                                >
                                <input
                                    v-model="form.max_per_user"
                                    type="number"
                                    min="0"
                                    placeholder="0 = Unlimited"
                                    class="h-12 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-center text-lg font-bold text-gray-900 shadow-sm focus:border-rose-500 focus:ring-rose-500"
                                />
                            </div>

                            <div>
                                <label
                                    class="mb-1.5 block flex items-center gap-1 text-xs font-bold tracking-wide text-gray-700 uppercase"
                                    ><Calendar class="h-3 w-3" />
                                    Validity</label
                                >
                                <div class="relative">
                                    <input
                                        v-model="form.validity_days"
                                        type="number"
                                        min="1"
                                        class="h-12 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-center text-lg font-bold text-gray-900 shadow-sm focus:border-rose-500 focus:ring-rose-500"
                                    />
                                    <span
                                        class="absolute top-1/2 right-3 -translate-y-1/2 text-xs font-bold text-gray-400"
                                        >DAYS</span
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
                                <Target class="h-4 w-4 text-rose-500" />
                                Redemption Mode
                            </label>

                            <label
                                class="relative inline-flex cursor-pointer items-center"
                            >
                                <input
                                    type="checkbox"
                                    v-model="form.is_claim_only"
                                    class="peer sr-only"
                                />
                                <div
                                    class="peer h-6 w-11 rounded-full bg-gray-200 shadow-inner peer-checked:bg-rose-600 peer-focus:outline-none after:absolute after:top-[2px] after:left-[2px] after:h-5 after:w-5 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:after:translate-x-full peer-checked:after:border-white"
                                ></div>
                                <span
                                    class="ml-3 text-sm font-medium text-gray-700"
                                    >Gift/Claim Only</span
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
                            <label
                                class="relative inline-flex cursor-pointer items-center"
                            >
                                <input
                                    type="checkbox"
                                    v-model="form.is_active"
                                    class="peer sr-only"
                                />
                                <div
                                    class="peer h-6 w-11 rounded-full bg-gray-200 shadow-sm peer-checked:bg-emerald-500 peer-focus:outline-none after:absolute after:top-[2px] after:left-[2px] after:h-5 after:w-5 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:after:translate-x-full peer-checked:after:border-white"
                                ></div>
                            </label>
                        </div>
                    </div>

                    <div class="mt-4 flex gap-3 border-t border-gray-100 pt-2">
                        <button
                            v-if="isEdit"
                            type="button"
                            @click="$emit('delete')"
                            class="flex w-14 items-center justify-center rounded-2xl border-2 border-red-100 bg-white text-red-500 shadow-sm transition-colors hover:border-red-200 hover:bg-red-50"
                        >
                            <Trash2 class="h-5 w-5" />
                        </button>

                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="flex-1 rounded-2xl bg-rose-600 py-4 text-sm font-bold text-white shadow-lg shadow-rose-200 transition-all hover:bg-rose-700 active:scale-[0.98] disabled:opacity-50"
                        >
                            <span v-if="form.processing">Saving...</span>
                            <span v-else>{{
                                isEdit ? 'Save Changes' : 'Create Reward'
                            }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div
            class="fixed inset-x-0 bottom-0 z-[101] flex max-h-[90vh] animate-in flex-col duration-300 slide-in-from-bottom md:hidden"
        >
            <div
                class="flex flex-1 flex-col overflow-hidden rounded-t-[2rem] bg-white shadow-[0_-10px_40px_rgba(0,0,0,0.2)] ring-1 ring-black/5"
            >
                <div
                    class="flex w-full justify-center bg-white pt-3 pb-2"
                    @click="$emit('close')"
                >
                    <div class="h-1.5 w-12 rounded-full bg-gray-300"></div>
                </div>

                <div
                    class="sticky top-0 z-10 flex items-center justify-between border-b border-gray-100 bg-white px-5 pb-4"
                >
                    <div>
                        <h3
                            class="flex items-center gap-2 text-lg font-bold text-gray-900"
                        >
                            {{ isEdit ? 'Edit Reward' : 'New Reward' }}
                        </h3>
                        <p class="text-xs text-gray-500">
                            Configure voucher details
                        </p>
                    </div>
                    <button
                        @click="$emit('close')"
                        class="rounded-full bg-gray-100 p-2 text-gray-500"
                    >
                        <ChevronDown class="h-5 w-5" />
                    </button>
                </div>

                <form
                    @submit.prevent="submit"
                    class="flex-1 space-y-5 overflow-y-auto bg-gray-50/50 p-5"
                >
                    <div
                        class="space-y-4 rounded-xl border border-gray-100 bg-white p-4 shadow-sm"
                    >
                        <div>
                            <label
                                class="mb-1.5 block text-xs font-bold text-gray-700"
                                >Reward Name</label
                            >
                            <input
                                v-model="form.name"
                                type="text"
                                placeholder="e.g. 10k Voucher"
                                class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:ring-rose-500"
                            />
                        </div>
                        <div>
                            <label
                                class="mb-1.5 block text-xs font-bold text-gray-700"
                                >Description</label
                            >
                            <textarea
                                v-model="form.description"
                                rows="2"
                                class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:ring-rose-500"
                            ></textarea>
                        </div>
                        <div>
                            <label
                                class="mb-1.5 block text-xs font-bold text-gray-700"
                                >Image</label
                            >
                            <div
                                class="relative flex h-32 w-full items-center justify-center overflow-hidden rounded-xl border-2 border-dashed border-gray-300 bg-gray-50"
                            >
                                <img
                                    v-if="form.image_preview_url"
                                    :src="form.image_preview_url"
                                    class="absolute inset-0 h-full w-full object-cover"
                                />
                                <div
                                    v-else
                                    class="flex flex-col items-center text-gray-400"
                                >
                                    <Gift class="mb-1 h-6 w-6" />
                                    <span class="text-xs">Upload Image</span>
                                </div>
                                <input
                                    type="file"
                                    @change="handleImageUpload"
                                    class="absolute inset-0 opacity-0"
                                    accept="image/*"
                                />
                            </div>
                        </div>
                    </div>

                    <div
                        class="space-y-4 rounded-xl border border-gray-100 bg-white p-4 shadow-sm"
                    >
                        <h4
                            class="border-b border-gray-50 pb-2 text-sm font-bold text-gray-900"
                        >
                            Pricing & Value
                        </h4>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label
                                    class="mb-1 block text-[10px] font-bold text-gray-500 uppercase"
                                    >Points Cost</label
                                >
                                <input
                                    v-model="form.points_required"
                                    type="number"
                                    class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm"
                                />
                            </div>
                            <div>
                                <label
                                    class="mb-1 block text-[10px] font-bold text-gray-500 uppercase"
                                    >Value ({{
                                        form.type === 'percent' ? '%' : 'Rp'
                                    }})</label
                                >
                                <input
                                    v-model="form.value"
                                    type="number"
                                    class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm"
                                />
                            </div>
                        </div>
                        <div>
                            <label
                                class="mb-1 block text-[10px] font-bold text-gray-500 uppercase"
                                >Type</label
                            >
                            <select
                                v-model="form.type"
                                class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm"
                            >
                                <option value="percent">Percentage (%)</option>
                                <option value="fixed">
                                    Fixed Amount (IDR)
                                </option>
                            </select>
                        </div>
                        <div>
                            <label
                                class="mb-1 block text-[10px] font-bold text-gray-500 uppercase"
                                >Min Spend (IDR)</label
                            >
                            <input
                                v-model="form.min_spend"
                                type="number"
                                class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm"
                            />
                        </div>
                    </div>

                    <div
                        class="space-y-4 rounded-xl border border-gray-100 bg-white p-4 shadow-sm"
                    >
                        <h4
                            class="border-b border-gray-50 pb-2 text-sm font-bold text-gray-900"
                        >
                            Rules
                        </h4>
                        <div class="grid grid-cols-3 gap-2">
                            <div>
                                <label
                                    class="mb-1 block text-[10px] font-bold text-gray-500 uppercase"
                                    >Stock</label
                                >
                                <input
                                    v-model="form.stock"
                                    type="number"
                                    class="w-full rounded-lg border border-gray-200 px-2 py-2 text-center text-sm"
                                />
                            </div>
                            <div>
                                <label
                                    class="mb-1 block text-[10px] font-bold text-gray-500 uppercase"
                                    >Max/User</label
                                >
                                <input
                                    v-model="form.max_per_user"
                                    type="number"
                                    class="w-full rounded-lg border border-gray-200 px-2 py-2 text-center text-sm"
                                />
                            </div>
                            <div>
                                <label
                                    class="mb-1 block text-[10px] font-bold text-gray-500 uppercase"
                                    >Valid (Days)</label
                                >
                                <input
                                    v-model="form.validity_days"
                                    type="number"
                                    class="w-full rounded-lg border border-gray-200 px-2 py-2 text-center text-sm"
                                />
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-2">
                            <span class="text-sm font-medium">Claim Only?</span>
                            <label
                                class="relative inline-flex cursor-pointer items-center"
                            >
                                <input
                                    type="checkbox"
                                    v-model="form.is_claim_only"
                                    class="peer sr-only"
                                />
                                <div
                                    class="peer h-5 w-9 rounded-full bg-gray-200 peer-checked:bg-rose-600 peer-focus:outline-none after:absolute after:top-[2px] after:left-[2px] after:h-4 after:w-4 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:after:translate-x-full peer-checked:after:border-white"
                                ></div>
                            </label>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium"
                                >Active Status</span
                            >
                            <label
                                class="relative inline-flex cursor-pointer items-center"
                            >
                                <input
                                    type="checkbox"
                                    v-model="form.is_active"
                                    class="peer sr-only"
                                />
                                <div
                                    class="peer h-5 w-9 rounded-full bg-gray-200 peer-checked:bg-emerald-500 peer-focus:outline-none after:absolute after:top-[2px] after:left-[2px] after:h-4 after:w-4 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:after:translate-x-full peer-checked:after:border-white"
                                ></div>
                            </label>
                        </div>
                    </div>
                </form>

                <div class="flex gap-3 border-t border-gray-100 bg-white p-4">
                    <button
                        v-if="isEdit"
                        type="button"
                        @click="$emit('delete')"
                        class="rounded-xl border border-red-100 bg-red-50 p-3 text-red-600"
                    >
                        <Trash2 class="h-5 w-5" />
                    </button>
                    <button
                        @click="submit"
                        :disabled="form.processing"
                        class="flex-1 rounded-xl bg-gradient-to-r from-rose-500 to-pink-600 py-3.5 font-bold text-white shadow-lg shadow-rose-200 transition-all active:scale-95"
                    >
                        <span v-if="form.processing">Saving...</span>
                        <span v-else>{{
                            isEdit ? 'Save Changes' : 'Create'
                        }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background-color: #e5e7eb;
    border-radius: 20px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background-color: #d1d5db;
}
</style>
