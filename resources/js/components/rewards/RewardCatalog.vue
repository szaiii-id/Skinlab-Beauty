<script setup lang="ts">
import { formatNumber } from '@/lib/format';
import type { RewardRow } from '@/lib/reward-types';
import { ArrowRight, Lock, Ticket } from 'lucide-vue-next';

defineProps<{
    rewards: RewardRow[];
    userPoints: number;
}>();

defineEmits(['redeem']);
</script>

<template>
    <div
        v-if="rewards.length > 0"
        class="animate-fade-in grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3"
    >
        <div
            v-for="reward in rewards"
            :key="reward.id"
            class="group relative flex h-full flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg"
        >
            <div
                class="relative mb-4 flex h-32 w-full items-center justify-center overflow-hidden rounded-xl bg-amber-50"
            >
                <img
                    v-if="reward.image"
                    :src="'/storage/' + reward.image"
                    class="h-full w-full object-cover"
                />
                <Ticket v-else class="h-10 w-10 text-amber-400 opacity-80" />
            </div>

            <h3 class="mb-1 text-lg leading-tight font-bold text-gray-900">
                {{ reward.name }}
            </h3>
            <p
                class="mb-6 line-clamp-2 flex-1 text-sm leading-relaxed text-gray-500"
            >
                {{
                    reward.description ||
                    'Redeem points to get this exclusive voucher.'
                }}
            </p>

            <div class="mt-auto border-t border-dashed border-gray-100 pt-4">
                <div class="mb-4 flex items-center justify-between">
                    <span
                        class="text-[10px] font-bold tracking-wider text-gray-400 uppercase"
                        >Cost</span
                    >
                    <span class="text-lg font-black text-amber-600"
                        >{{ formatNumber(reward.points_required) }} pts</span
                    >
                </div>

                <button
                    @click="$emit('redeem', reward)"
                    :disabled="userPoints < reward.points_required"
                    class="group/btn flex w-full items-center justify-center gap-2 rounded-xl py-3 text-xs font-bold tracking-wide uppercase shadow-sm transition-all"
                    :class="
                        userPoints >= reward.points_required
                            ? 'bg-gray-900 text-white hover:bg-amber-500 hover:text-white hover:shadow-lg hover:shadow-amber-200'
                            : 'cursor-not-allowed bg-gray-100 text-gray-400'
                    "
                >
                    <Lock
                        v-if="userPoints < reward.points_required"
                        class="h-3 w-3"
                    />
                    {{
                        userPoints >= reward.points_required
                            ? 'Redeem Now'
                            : 'Not Enough Points'
                    }}
                    <ArrowRight
                        v-if="userPoints >= reward.points_required"
                        class="h-3 w-3 transition-transform group-hover/btn:translate-x-1"
                    />
                </button>
            </div>
        </div>
    </div>

    <div
        v-else
        class="rounded-3xl border-2 border-dashed border-gray-200 bg-gray-50/50 py-20 text-center"
    >
        <div
            class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-white shadow-sm"
        >
            <Ticket class="h-8 w-8 text-gray-300" />
        </div>
        <h3 class="font-bold text-gray-900">Catalog Empty</h3>
        <p class="mt-1 text-sm text-gray-500">
            No rewards available right now.
        </p>
    </div>
</template>

<style scoped>
.animate-fade-in {
    animation: fadeIn 0.5s ease-out;
}
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
