<script setup lang="ts">
import {
    Ban,
    CalendarClock,
    Check,
    CheckSquare,
    Loader2,
    Package,
    Printer,
} from 'lucide-vue-next';

defineProps<{
    count: number;
    canGetResi: boolean;
    getResiCount: number;
    isGettingResi: boolean;
    canSchedulePickup: boolean;
    scheduleCount: number;
    isSchedulingPickup: boolean;
    canPrintLabels: boolean;
    printCount: number;
    isPrintingLabels: boolean;
    canMarkShipped: boolean;
    shippedCount: number;
    isMarkingShipped: boolean;
    canMarkCompleted: boolean;
    completedCount: number;
    isMarkingCompleted: boolean;
    canCancel: boolean;
    cancelCount: number;
    isCancelling: boolean;
}>();

defineEmits<{
    getResi: [];
    schedulePickup: [];
    printLabels: [];
    markShipped: [];
    markCompleted: [];
    cancel: [];
    clear: [];
}>();
</script>

<template>
    <div
        v-if="count > 0"
        class="flex animate-in flex-wrap items-center gap-2 fade-in slide-in-from-bottom-2"
    >
        <div
            class="rounded-lg border border-pink-200 bg-pink-50 px-3 py-1.5 text-sm font-medium text-pink-700"
        >
            {{ count }} selected
        </div>

        <!-- 1. GET ORDER NUMBER Button -->
        <button
            v-if="canGetResi"
            @click="$emit('getResi')"
            :disabled="isGettingResi"
            class="flex h-11 items-center gap-2 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-4 font-bold text-white shadow-sm transition-all hover:from-blue-700 hover:to-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
            :title="`Get Komerce order number untuk ${getResiCount} order`"
        >
            <Loader2 v-if="isGettingResi" class="h-4 w-4 animate-spin" />
            <Package v-else class="h-4 w-4" />
            Get Order No ({{ getResiCount }})
        </button>

        <!-- 2. SCHEDULE PICKUP Button -->
        <button
            v-if="canSchedulePickup"
            @click="$emit('schedulePickup')"
            :disabled="isSchedulingPickup"
            class="flex h-11 items-center gap-2 rounded-xl bg-gradient-to-r from-pink-600 to-rose-600 px-4 font-bold text-white shadow-sm transition-all hover:from-pink-700 hover:to-rose-700 disabled:cursor-not-allowed disabled:opacity-50"
            :title="`Schedule pickup untuk ${scheduleCount} order`"
        >
            <Loader2 v-if="isSchedulingPickup" class="h-4 w-4 animate-spin" />
            <CalendarClock v-else class="h-4 w-4" />
            Schedule Pickup ({{ scheduleCount }})
        </button>

        <!-- 3. PRINT LABELS Button -->
        <button
            v-if="canPrintLabels"
            @click="$emit('printLabels')"
            :disabled="isPrintingLabels"
            class="flex h-11 items-center gap-2 rounded-xl bg-gradient-to-r from-purple-600 to-violet-600 px-4 font-bold text-white shadow-sm transition-all hover:from-purple-700 hover:to-violet-700 disabled:cursor-not-allowed disabled:opacity-50"
            :title="`Print label untuk ${printCount} order`"
        >
            <Loader2 v-if="isPrintingLabels" class="h-4 w-4 animate-spin" />
            <Printer v-else class="h-4 w-4" />
            Print Label ({{ printCount }})
        </button>

        <!-- 4. MARK AS SHIPPED Button -->
        <button
            v-if="canMarkShipped"
            @click="$emit('markShipped')"
            :disabled="isMarkingShipped"
            class="flex h-11 items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-600 to-green-600 px-4 font-bold text-white shadow-sm transition-all hover:from-emerald-700 hover:to-green-700 disabled:cursor-not-allowed disabled:opacity-50"
            :title="`Mark as shipped untuk ${shippedCount} order`"
        >
            <Loader2 v-if="isMarkingShipped" class="h-4 w-4 animate-spin" />
            <CheckSquare v-else class="h-4 w-4" />
            Mark Shipped ({{ shippedCount }})
        </button>

        <!-- 5. MARK AS COMPLETED Button (BARU) -->
        <button
            v-if="canMarkCompleted"
            @click="$emit('markCompleted')"
            :disabled="isMarkingCompleted"
            class="flex h-11 items-center gap-2 rounded-xl bg-gradient-to-r from-teal-600 to-cyan-600 px-4 font-bold text-white shadow-sm transition-all hover:from-teal-700 hover:to-cyan-700 disabled:cursor-not-allowed disabled:opacity-50"
            :title="`Mark as completed untuk ${completedCount} order`"
        >
            <Loader2 v-if="isMarkingCompleted" class="h-4 w-4 animate-spin" />
            <Check v-else class="h-4 w-4" />
            Mark Completed ({{ completedCount }})
        </button>

        <!-- 6. CANCEL Button -->
        <button
            v-if="canCancel"
            @click="$emit('cancel')"
            :disabled="isCancelling"
            class="flex h-11 items-center gap-2 rounded-xl bg-gradient-to-r from-red-600 to-rose-600 px-4 font-bold text-white shadow-sm transition-all hover:from-red-700 hover:to-rose-700 disabled:cursor-not-allowed disabled:opacity-50"
            :title="`Cancel ${cancelCount} order`"
        >
            <Loader2 v-if="isCancelling" class="h-4 w-4 animate-spin" />
            <Ban v-else class="h-4 w-4" />
            Cancel ({{ cancelCount }})
        </button>

        <!-- CLEAR SELECTION Button -->
        <button
            @click="$emit('clear')"
            class="flex h-11 items-center gap-2 rounded-xl border border-gray-300 bg-white px-4 font-bold text-gray-700 shadow-sm transition-all hover:bg-gray-50"
        >
            Clear
        </button>
    </div>
</template>
