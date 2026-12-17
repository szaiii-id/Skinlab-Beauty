<script setup lang="ts">
import RewardFormFields from '@/components/rewards/RewardFormFields.vue';
import { useRewardForm } from '@/composables/useRewardForm';
import type { RewardRow } from '@/lib/reward-types';
import { ChevronDown, Ticket, Trash2, X } from 'lucide-vue-next';

const props = defineProps<{
    show?: boolean;
    isEdit?: boolean;
    initialData?: RewardRow | null;
}>();

const emit = defineEmits<{
    close: [];
    delete: [];
}>();

const { form, handleImageUpload, submit } = useRewardForm({
    show: () => props.show,
    isEdit: () => props.isEdit,
    initialData: () => props.initialData,
    onClose: () => emit('close'),
});

const setFormField = (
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
) => {
    (form as unknown as Record<string, unknown>)[field] = value;
};
</script>

<template>
    <div v-if="show">
        <div
            class="fixed inset-0 z-[100] bg-black/60 transition-opacity"
            @click="$emit('close')"
        ></div>

        <div
            class="pointer-events-none fixed inset-0 z-[101] hidden items-center justify-center p-4 md:flex"
        >
            <div
                class="pointer-events-auto flex max-h-[90vh] w-full max-w-3xl animate-in flex-col overflow-hidden rounded-xl bg-white shadow-2xl ring-1 ring-white/50 duration-300 fade-in zoom-in"
            >
                <div
                    class="flex shrink-0 items-center justify-between border-b border-gray-100 bg-white px-8 py-5"
                >
                    <div>
                        <h3
                            class="flex items-center gap-2 text-xl font-black tracking-tight text-gray-900"
                        >
                            <span class="rounded-lg bg-brand-100 p-1.5"
                                ><Ticket class="h-5 w-5 text-brand-600"
                            /></span>
                            {{ isEdit ? 'Edit Reward' : 'Create New Reward' }}
                        </h3>
                        <p class="mt-0.5 ml-9 text-xs text-gray-400">
                            Configure loyalty points and voucher details.
                        </p>
                    </div>
                    <button
                        @click="$emit('close')"
                        class="rounded-full bg-gray-50 p-2 text-gray-400 transition-colors hover:bg-gray-100 hover:text-brand-500"
                    >
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <form
                    @submit.prevent="submit"
                    class="custom-scrollbar space-y-6 overflow-y-auto bg-[#FAFAFA] p-8"
                >
                    <RewardFormFields
                        :form="form"
                        @image-change="handleImageUpload"
                        @update-field="setFormField"
                    />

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
                            class="flex-1 rounded-2xl bg-brand-600 py-4 text-sm font-bold text-white shadow-lg shadow-brand-200 transition-all hover:bg-brand-700 active:scale-[0.98] disabled:opacity-50"
                        >
                            <span v-if="form.processing">Menyimpan…</span>
                            <span v-else>{{
                                isEdit ? 'Save Changes' : 'Create Reward'
                            }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        class="fixed inset-x-0 bottom-0 z-[101] flex max-h-[90vh] animate-in
        flex-col duration-300 slide-in-from-bottom md:hidden" >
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
                <RewardFormFields
                    :form="form"
                    @image-change="handleImageUpload"
                    @update-field="setFormField"
                />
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
                    class="flex-1 rounded-xl bg-brand-600 py-3.5 font-bold text-white shadow-lg shadow-brand-200 transition-all active:scale-95"
                >
                    <span v-if="form.processing">Menyimpan…</span>
                    <span v-else>{{
                        isEdit ? 'Simpan Perubahan' : 'Buat Reward'
                    }}</span>
                </button>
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
