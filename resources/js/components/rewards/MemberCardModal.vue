<script setup lang="ts">
import type { MemberCardUser } from '@/lib/reward-types';
import { CheckCircle2, Copy, Crown, Gem, Sparkles, X } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const props = defineProps<{
    show?: boolean;
    user: MemberCardUser;
    tier?: string;
}>();

defineEmits(['close']);

const copied = ref(false);

const copyId = () => {
    const memberId = props.user.id.toString().padStart(6, '0');
    const fullId = `MEM-${memberId}`;
    navigator.clipboard.writeText(fullId);
    copied.value = true;
    setTimeout(() => (copied.value = false), 2000);
};

// --- CARD DESIGN LOGIC ---
const cardDesign = computed(() => {
    switch (props.tier) {
        case 'Gold':
            return {
                bg: 'bg-gradient-to-br from-yellow-500 via-amber-300 to-yellow-600',
                text: 'text-yellow-950', // Teks gelap agar kontras dengan emas
                border: 'border-yellow-200',
                icon: Crown,
                label: 'VIP GOLD',
                shine: 'bg-white/30',
                pattern:
                    'radial-gradient(circle at 50% 0%, rgba(255,255,255,0.4) 0%, transparent 60%)',
            };
        case 'Silver':
            return {
                bg: 'bg-gradient-to-br from-slate-300 via-gray-100 to-slate-400',
                text: 'text-slate-800', // Teks gelap
                border: 'border-slate-200',
                icon: Gem,
                label: 'PLATINUM SILVER',
                shine: 'bg-white/40',
                pattern:
                    'linear-gradient(45deg, transparent 45%, rgba(255,255,255,0.5) 50%, transparent 55%)',
            };
        default: // Bronze (Rose Gold - Theme Standard)
            return {
                bg: 'bg-gradient-to-br from-rose-400 via-pink-500 to-rose-600',
                text: 'text-white', // Teks putih
                border: 'border-rose-300',
                icon: Sparkles,
                label: 'ROSE BRONZE',
                shine: 'bg-white/10',
                pattern:
                    'radial-gradient(circle at 100% 100%, rgba(255,255,255,0.2) 0%, transparent 50%)',
            };
    }
});
</script>

<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition ease-out duration-300"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition ease-in duration-200"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="show"
                class="fixed inset-0 z-[9999] flex items-center justify-center p-4"
            >
                <div
                    class="absolute inset-0 bg-black/70 backdrop-blur-md transition-opacity"
                    @click="$emit('close')"
                ></div>

                <div
                    class="relative flex w-full max-w-md scale-100 transform flex-col items-center transition-all"
                >
                    <button
                        @click="$emit('close')"
                        class="absolute -top-12 right-0 rounded-full bg-white/10 p-2 text-white/80 backdrop-blur-sm transition-colors hover:bg-white/20 hover:text-white md:-right-12"
                    >
                        <X class="h-6 w-6" />
                    </button>

                    <div
                        class="relative flex aspect-[1.58/1] w-full flex-col justify-between overflow-hidden rounded-3xl p-6 shadow-2xl transition-transform duration-500 select-none hover:scale-[1.02]"
                        :class="[cardDesign.bg, cardDesign.text]"
                    >
                        <div
                            class="pointer-events-none absolute inset-0"
                            :style="{ background: cardDesign.pattern }"
                        ></div>
                        <div
                            class="absolute -top-20 -right-20 h-60 w-60 rounded-full blur-3xl"
                            :class="cardDesign.shine"
                        ></div>

                        <div
                            class="relative z-10 flex items-start justify-between"
                        >
                            <div>
                                <h3
                                    class="text-lg font-extrabold tracking-widest uppercase opacity-90"
                                >
                                    SkinLab
                                </h3>
                                <p
                                    class="text-[10px] font-medium tracking-[0.3em] uppercase opacity-75"
                                >
                                    Beauty Club
                                </p>
                            </div>
                            <div class="flex flex-col items-end">
                                <component
                                    :is="cardDesign.icon"
                                    class="mb-1 h-8 w-8 opacity-90"
                                />
                                <span
                                    class="border-b-2 border-current pb-0.5 text-[10px] font-black tracking-wider uppercase opacity-80"
                                >
                                    {{ cardDesign.label }}
                                </span>
                            </div>
                        </div>

                        <div
                            class="relative z-10 mt-2 flex items-center justify-between"
                        >
                            <div
                                class="relative h-9 w-12 overflow-hidden rounded-lg border border-yellow-600 bg-gradient-to-tr from-yellow-200 to-yellow-500 opacity-90 shadow-inner"
                            >
                                <div
                                    class="absolute top-1/2 h-[1px] w-full bg-yellow-700 opacity-50"
                                ></div>
                                <div
                                    class="absolute left-1/3 h-full w-[1px] bg-yellow-700 opacity-50"
                                ></div>
                                <div
                                    class="absolute right-1/3 h-full w-[1px] bg-yellow-700 opacity-50"
                                ></div>
                            </div>

                            <div class="rounded-xl bg-white p-1.5 shadow-lg">
                                <img
                                    :src="`https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${user.email}`"
                                    class="h-20 w-20 object-contain"
                                    alt="QR"
                                />
                            </div>
                        </div>

                        <div class="relative z-10 mt-auto pt-4">
                            <div class="flex items-end justify-between">
                                <div>
                                    <p
                                        class="mb-1 text-[9px] tracking-widest uppercase opacity-60"
                                    >
                                        Card Holder
                                    </p>
                                    <p
                                        class="max-w-[200px] truncate font-mono text-xl font-bold tracking-wide drop-shadow-sm"
                                    >
                                        {{ user.name.toUpperCase() }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p
                                        class="mb-1 text-[9px] tracking-widest uppercase opacity-60"
                                    >
                                        Valid Thru
                                    </p>
                                    <p class="font-mono text-sm font-bold">
                                        12/30
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-8 flex w-full flex-col items-center gap-3">
                        <p
                            class="text-xs font-medium tracking-widest text-white/60 uppercase"
                        >
                            Membership ID
                        </p>

                        <button
                            @click="copyId"
                            class="group relative flex w-full max-w-xs items-center justify-between rounded-2xl border border-white/10 bg-white/10 p-1 pr-4 transition-all hover:bg-white/15"
                        >
                            <div
                                class="rounded-xl bg-white/10 px-4 py-2.5 font-mono text-lg font-bold tracking-widest text-white shadow-inner"
                            >
                                MEM-{{ user.id.toString().padStart(6, '0') }}
                            </div>

                            <div class="flex items-center gap-2">
                                <span
                                    class="text-xs font-medium text-white/50 transition-colors group-hover:text-white"
                                >
                                    {{ copied ? 'Copied!' : 'Copy' }}
                                </span>
                                <component
                                    :is="copied ? CheckCircle2 : Copy"
                                    class="h-5 w-5 transition-all"
                                    :class="
                                        copied
                                            ? 'scale-110 text-green-400'
                                            : 'text-white/70 group-hover:text-white'
                                    "
                                />
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
