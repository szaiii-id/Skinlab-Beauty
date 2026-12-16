<script setup lang="ts">
import type { StaffRow } from '@/lib/admin-types';
import { Check, Copy, Crown, Flower2, Gem, Sparkles, X } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const props = defineProps<{
    show?: boolean;
    staff?: StaffRow | null;
}>();

defineEmits<{
    close: [];
}>();
const copied = ref(false);

const copyId = () => {
    if (!props.staff) return;
    const fullId = `STF-${props.staff.id.toString().padStart(6, '0')}`;
    navigator.clipboard.writeText(fullId);
    copied.value = true;
    setTimeout(() => (copied.value = false), 2000);
};

const initials = computed(() => {
    if (!props.staff?.name) return 'SL';
    return props.staff.name
        .split(' ')
        .map((n) => n[0])
        .join('')
        .toUpperCase()
        .substring(0, 2);
});

// --- THEME LOGIC (LIGHT & ELEGANT VERSION) ---
const cardTheme = computed(() => {
    if (!props.staff) return {};
    switch (props.staff.role) {
        case 'super_admin':
            return {
                // THEME: Champagne Gold (Luxury & Bright)
                // Terang, Bersih, Mahal.
                wrapper: 'bg-[#FDFAF6]', // Cream sangat muda
                gradient: 'from-amber-50 via-orange-50/40 to-yellow-50/60',

                // Text (High Contrast Dark Brown/Bronze)
                textMain: 'text-amber-950',
                textSub: 'text-amber-900/60',
                textBrand: 'text-amber-900',

                border: 'border-amber-900/10', // Garis tipis elegan

                icon: Crown,
                iconColor: 'text-amber-600',

                labelBg: 'bg-amber-100/80 border border-amber-200',
                labelText: 'text-amber-800',
                roleName: 'DIRECTOR',

                glow: 'bg-amber-300/20', // Aura emas lembut
                divider: 'bg-amber-900/10',
            };
        case 'warehouse':
            return {
                // THEME: Sage Green (Fresh & Clean)
                wrapper: 'bg-[#F4F9F6]',
                gradient: 'from-emerald-50/60 via-teal-50/30 to-emerald-50/40',

                textMain: 'text-emerald-950',
                textSub: 'text-emerald-900/60',
                textBrand: 'text-emerald-800',

                border: 'border-emerald-900/10',

                icon: Gem,
                iconColor: 'text-emerald-600',

                labelBg: 'bg-emerald-100/80 border border-emerald-200',
                labelText: 'text-emerald-800',
                roleName: 'LOGISTICS',

                glow: 'bg-emerald-400/10',
                divider: 'bg-emerald-900/10',
            };
        default: // Marketing
            return {
                // THEME: Soft Rose (Feminine & Sweet)
                wrapper: 'bg-[#FFF5F8]',
                gradient: 'from-brand-50 via-brand-50/40 to-brand-50/60',

                textMain: 'text-brand-950',
                textSub: 'text-brand-900/60',
                textBrand: 'text-brand-800',

                border: 'border-brand-900/10',

                icon: Sparkles,
                iconColor: 'text-brand-500',

                labelBg: 'bg-brand-100/80 border border-brand-200',
                labelText: 'text-brand-800',
                roleName: 'CREATIVE',

                glow: 'bg-brand-400/10',
                divider: 'bg-brand-900/10',
            };
    }
});
</script>

<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition ease-out duration-500"
            enter-from-class="opacity-0 translate-y-4"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition ease-in duration-300"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 translate-y-4"
        >
            <div
                v-if="show && staff"
                class="fixed inset-0 z-[9999] flex items-center justify-center overflow-y-auto p-6 font-sans"
            >
                <div
                    class="fixed inset-0 bg-[#3f3f46]/40 backdrop-blur-md transition-opacity"
                    @click="$emit('close')"
                ></div>

                <div
                    class="relative flex w-full max-w-[340px] flex-col items-center"
                >
                    <button
                        @click="$emit('close')"
                        class="absolute -top-14 right-0 rounded-full bg-white/10 p-3 text-white/80 backdrop-blur-md transition-colors hover:bg-white/20 hover:text-white"
                    >
                        <X class="h-5 w-5" />
                    </button>

                    <div
                        class="relative flex aspect-[9/15] w-full flex-col items-center overflow-hidden rounded-[3rem] border-[1.5px] shadow-2xl transition-transform duration-700 hover:scale-[1.01]"
                        :class="[cardTheme.wrapper, cardTheme.border]"
                    >
                        <div
                            class="absolute inset-0 bg-gradient-to-b opacity-100"
                            :class="cardTheme.gradient"
                        ></div>

                        <div
                            class="absolute -top-20 -left-20 h-64 w-64 rounded-full mix-blend-multiply blur-[80px]"
                            :class="cardTheme.glow"
                        ></div>
                        <div
                            class="absolute -right-20 -bottom-20 h-64 w-64 rounded-full mix-blend-multiply blur-[80px]"
                            :class="cardTheme.glow"
                        ></div>

                        <div
                            class="relative z-10 flex h-full w-full flex-col p-8"
                        >
                            <div class="mt-2 flex flex-col items-center gap-1">
                                <div class="flex items-center gap-2 opacity-90">
                                    <Flower2
                                        stroke-width="2"
                                        class="h-4 w-4"
                                        :class="cardTheme.textBrand"
                                    />
                                    <span
                                        class="text-xs font-bold tracking-[0.25em] uppercase"
                                        :class="cardTheme.textBrand"
                                        >SkinLab Beauty</span
                                    >
                                </div>
                            </div>

                            <div
                                class="relative mt-10 mb-6 flex justify-center"
                            >
                                <div
                                    class="h-36 w-36 rounded-full border border-white/60 bg-white/40 p-1.5 shadow-xl backdrop-blur-md"
                                >
                                    <div
                                        class="relative flex h-full w-full items-center justify-center overflow-hidden rounded-full bg-white shadow-inner"
                                    >
                                        <span
                                            class="font-serif text-4xl font-medium text-slate-800 opacity-50 select-none"
                                        >
                                            {{ initials }}
                                        </span>

                                        <div
                                            v-if="staff.is_active"
                                            class="absolute right-3 bottom-3 h-4 w-4 rounded-full border-[3px] border-white bg-emerald-400 shadow-sm"
                                        ></div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex-1 text-center">
                                <div
                                    class="mb-5 inline-flex items-center gap-1.5 rounded-full px-4 py-1.5 shadow-sm backdrop-blur-md"
                                    :class="cardTheme.labelBg"
                                >
                                    <component
                                        :is="cardTheme.icon"
                                        class="h-3 w-3"
                                        :class="cardTheme.iconColor"
                                    />
                                    <span
                                        class="text-xs font-bold tracking-[0.15em] uppercase"
                                        :class="cardTheme.labelText"
                                    >
                                        {{ cardTheme.roleName }}
                                    </span>
                                </div>

                                <h2
                                    class="mb-2 font-serif text-3xl leading-tight"
                                    :class="cardTheme.textMain"
                                >
                                    {{ staff.name }}
                                </h2>

                                <p
                                    class="font-mono text-xs font-medium tracking-wide uppercase"
                                    :class="cardTheme.textSub"
                                >
                                    {{ staff.email }}
                                </p>
                            </div>

                            <div class="mt-auto w-full">
                                <div
                                    class="mx-auto mb-6 h-[1px] w-12"
                                    :class="cardTheme.divider"
                                ></div>

                                <div class="flex items-end justify-between">
                                    <div class="text-left">
                                        <p
                                            class="mb-1 text-xs font-bold tracking-widest uppercase opacity-60"
                                            :class="cardTheme.textMain"
                                        >
                                            ID No.
                                        </p>
                                        <p
                                            class="font-mono text-sm font-bold tracking-wider"
                                            :class="cardTheme.textMain"
                                        >
                                            {{
                                                staff.id
                                                    .toString()
                                                    .padStart(6, '0')
                                            }}
                                        </p>
                                    </div>

                                    <div
                                        class="rounded-xl border border-white/60 bg-white/80 p-1.5 shadow-sm"
                                    >
                                        <img
                                            :src="`https://api.qrserver.com/v1/create-qr-code/?size=100x100&color=333&data=STF:${staff.id}`"
                                            class="h-12 w-12 object-contain opacity-80 mix-blend-multiply"
                                            alt="QR"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button
                        @click="copyId"
                        class="group mt-8 flex items-center gap-3 rounded-full bg-white px-6 py-3 shadow-xl shadow-slate-200/50 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-2xl"
                    >
                        <div
                            class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-50 text-slate-400 transition-colors group-hover:text-brand-500"
                        >
                            <component
                                :is="copied ? Check : Copy"
                                class="h-4 w-4"
                            />
                        </div>
                        <span
                            class="text-xs font-bold tracking-wider text-slate-500 uppercase transition-colors group-hover:text-slate-800"
                        >
                            {{ copied ? 'ID Copied' : 'Copy ID Number' }}
                        </span>
                    </button>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
