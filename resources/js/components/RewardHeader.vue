<script setup lang="ts">
import { Crown, Star, Trophy } from 'lucide-vue-next';
import { computed } from 'vue';

const props = defineProps({
    points: { type: Number, required: true },
    tierName: { type: String, default: 'Bronze' }, // Default ke Bronze
});

const formatNumber = (num) => new Intl.NumberFormat('en-US').format(num);

// --- LOGIC WARNA DINAMIS ---
const themeClasses = computed(() => {
    const tier = props.tierName.toLowerCase();

    if (tier.includes('gold')) {
        return {
            bg: 'from-yellow-400 via-amber-500 to-yellow-600',
            shadow: 'shadow-amber-200',
            icon: 'text-yellow-100',
            badge: 'bg-yellow-900/20 border-yellow-200/30 text-white',
        };
    } else if (tier.includes('silver')) {
        return {
            bg: 'from-slate-300 via-slate-400 to-slate-500',
            shadow: 'shadow-slate-200',
            icon: 'text-slate-100',
            badge: 'bg-slate-800/20 border-slate-200/30 text-white',
        };
    } else {
        // Default (Bronze / Classic)
        return {
            bg: 'from-orange-400 via-rose-400 to-rose-500',
            shadow: 'shadow-rose-200',
            icon: 'text-orange-100',
            badge: 'bg-white/20 border-white/20 text-white',
        };
    }
});
</script>

<template>
    <div
        class="group relative mb-10 overflow-hidden rounded-3xl bg-gradient-to-br p-8 text-white shadow-xl transition-all duration-500 md:p-10"
        :class="[themeClasses.bg, themeClasses.shadow]"
    >
        <div class="relative z-10">
            <div class="mb-2 flex items-center justify-between">
                <p
                    class="text-[10px] font-bold tracking-widest uppercase opacity-90"
                >
                    Total Balance
                </p>
                <Crown class="h-6 w-6 opacity-30" />
            </div>

            <h1
                class="flex items-baseline gap-2 text-5xl font-black tracking-tighter drop-shadow-sm md:text-7xl"
            >
                {{ formatNumber(points) }}
                <span class="text-2xl font-bold opacity-70">pts</span>
            </h1>

            <div class="mt-8 flex flex-wrap items-center gap-4">
                <span
                    class="flex items-center gap-2 rounded-full border px-4 py-1.5 text-xs font-bold tracking-wider uppercase shadow-sm backdrop-blur-md"
                    :class="themeClasses.badge"
                >
                    <Trophy class="h-3.5 w-3.5" :class="themeClasses.icon" />
                    {{ tierName }} Member
                </span>

                <p
                    class="flex items-center gap-1 text-xs font-medium opacity-80"
                >
                    <Star class="h-3 w-3 fill-current" />
                    Earn 1 pt / IDR 1,000 spent
                </p>
            </div>
        </div>

        <div
            class="absolute top-[-20%] right-[-10%] h-64 w-64 rounded-full bg-white opacity-10 blur-3xl"
        ></div>
        <div
            class="absolute bottom-[-20%] left-[-10%] h-48 w-48 rounded-full bg-black opacity-5 blur-3xl"
        ></div>

        <Star
            class="absolute -right-6 -bottom-6 h-56 w-56 rotate-12 text-white opacity-10 transition-all duration-1000 ease-in-out group-hover:scale-110 group-hover:rotate-45"
        />

        <div
            class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMiIgY3k9IjIiIHI9IjEiIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4xIi8+PC9zdmc+')] opacity-30"
        ></div>
    </div>
</template>
