<script setup lang="ts">
import { CalendarClock, Loader2, X } from 'lucide-vue-next';

export interface SchedulePickupForm {
    order_ids: number[];
    pickup_date: string;
    pickup_time: string;
    pickup_vehicle: string;
}

withDefaults(
    defineProps<{
        show: boolean;
        submitting: boolean;
        heading?: string;
        submitLabel?: string;
        orderNumber?: string;
        awb?: string | null;
    }>(),
    {
        heading: 'Schedule Physical Pickup',
        submitLabel: 'Schedule Pickup',
        orderNumber: undefined,
        awb: undefined,
    },
);

const form = defineModel<SchedulePickupForm>('form', { required: true });

defineEmits<{
    close: [];
    submit: [];
}>();
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-[100] flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
    >
        <div
            class="w-full max-w-md animate-in rounded-2xl border-2 border-emerald-200 bg-white p-6 shadow-2xl zoom-in-95"
        >
            <div class="mb-7 flex items-center justify-between">
                <div class="flex items-center gap-3.5">
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-full border-2 border-emerald-200 bg-gradient-to-br from-emerald-100 to-green-100"
                    >
                        <CalendarClock class="h-6 w-6 text-emerald-600" />
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">
                            {{ heading }}
                        </h3>
                        <p class="text-sm text-gray-600">
                            Call courier to pick up packages.
                        </p>
                    </div>
                </div>
                <button
                    @click="$emit('close')"
                    class="text-xl text-gray-500 transition-colors hover:text-emerald-700"
                >
                    <X class="size-5" aria-hidden="true" />
                </button>
            </div>

            <div class="space-y-5">
                <div>
                    <label
                        class="mb-2 block text-sm font-semibold text-gray-800"
                        >Pickup Date</label
                    >
                    <input
                        v-model="form.pickup_date"
                        type="date"
                        class="w-full rounded-lg border-2 border-gray-300 bg-white px-3 py-2.5 text-base text-gray-900 shadow-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500"
                        :min="new Date().toISOString().split('T')[0]"
                    />
                </div>
                <div>
                    <label
                        class="mb-2 block text-sm font-semibold text-gray-800"
                        >Pickup Time</label
                    >
                    <input
                        v-model="form.pickup_time"
                        type="time"
                        class="w-full rounded-lg border-2 border-gray-300 bg-white px-3 py-2.5 text-base text-gray-900 shadow-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500"
                    />
                    <p class="mt-2 text-xs text-gray-600">
                        Must be at least 90 mins from now.
                    </p>
                </div>
                <div>
                    <label
                        class="mb-2 block text-sm font-semibold text-gray-800"
                        >Vehicle Type</label
                    >
                    <select
                        v-model="form.pickup_vehicle"
                        class="w-full rounded-lg border-2 border-gray-300 bg-white px-3 py-2.5 text-base text-gray-900 shadow-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500"
                    >
                        <option value="Motor">Motorcycle (&lt; 5kg)</option>
                        <option value="Mobil">Car (Bulk / Medium)</option>
                        <option value="Truk">Truck (Large / Heavy)</option>
                    </select>
                </div>

                <!-- Order Info -->
                <div
                    v-if="orderNumber"
                    class="mt-5 rounded-lg border-2 border-emerald-200 bg-gradient-to-r from-emerald-50 to-green-50 p-4"
                >
                    <p class="text-sm font-semibold text-gray-900">
                        Order: #{{ orderNumber }}
                    </p>
                    <p class="mt-0.5 text-sm font-medium text-emerald-700">
                        AWB: {{ awb }}
                    </p>
                </div>
                <div
                    v-else
                    class="mt-5 rounded-lg border-2 border-emerald-200 bg-gradient-to-r from-emerald-50 to-green-50 p-4"
                >
                    <p class="mb-2 text-sm font-semibold text-gray-900">
                        {{ form.order_ids.length }} Orders Ready for Schedule
                        Pickup
                    </p>
                    <div
                        class="max-h-24 space-y-1 overflow-y-auto text-xs text-emerald-700"
                    >
                        <div
                            v-for="orderId in form.order_ids"
                            :key="orderId"
                            class="flex items-center gap-2"
                        >
                            <span class="font-mono">#{{ orderId }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex gap-3">
                <button
                    @click="$emit('close')"
                    class="flex-1 rounded-lg border-2 border-gray-300 py-3 text-base font-bold text-gray-800 transition-colors hover:border-emerald-400 hover:bg-emerald-50"
                >
                    Cancel
                </button>
                <button
                    @click="$emit('submit')"
                    :disabled="submitting"
                    class="flex flex-1 items-center justify-center gap-2.5 rounded-lg bg-gradient-to-r from-emerald-600 to-green-600 py-3 text-base font-bold text-white shadow-md transition-all duration-300 hover:from-emerald-700 hover:to-green-700 hover:shadow-lg"
                >
                    <Loader2 v-if="submitting" class="h-5 w-5 animate-spin" />
                    {{ submitting ? 'Scheduling...' : submitLabel }}
                </button>
            </div>
        </div>
    </div>
</template>
