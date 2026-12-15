<script setup lang="ts">
import type { OrderUser } from '@/lib/order-types';
import { Link } from '@inertiajs/vue3';
import { Star } from 'lucide-vue-next';

withDefaults(
    defineProps<{
        user?: OrderUser | null;
        points?: number;
    }>(),
    { user: null, points: 0 },
);
</script>

<template>
    <div
        class="relative mb-6 overflow-hidden rounded-2xl bg-gradient-to-br from-rose-600 to-pink-500 p-5 text-white shadow-xl shadow-rose-200/50 transition-all duration-300 md:mb-8 md:rounded-3xl md:p-8"
    >
        <div
            class="relative z-10 flex flex-col items-start justify-between gap-5 md:flex-row md:items-center md:gap-6"
        >
            <div class="w-full md:w-auto">
                <p class="mb-1 text-sm font-medium text-rose-100 md:text-base">
                    Welcome Back,
                </p>
                <h1
                    class="text-2xl leading-tight font-bold tracking-tight sm:text-3xl md:text-4xl"
                >
                    {{ user?.name }}! 👋
                </h1>
                <p
                    class="mt-2 max-w-md text-xs leading-relaxed font-light text-rose-100 opacity-95 sm:text-sm"
                >
                    Don't forget to check your skincare routine today to keep
                    your skin glowing.
                </p>
            </div>

            <div
                class="group flex w-full items-center justify-between gap-4 rounded-xl border border-white/20 bg-white/10 p-3 shadow-lg ring-1 ring-white/10 backdrop-blur-md transition-colors hover:bg-white/15 sm:p-4 md:w-auto md:rounded-2xl"
            >
                <div class="flex items-center gap-3">
                    <div
                        class="shrink-0 rounded-full bg-gradient-to-br from-amber-300 to-amber-500 p-2 shadow-lg sm:p-2.5"
                    >
                        <Star
                            class="h-5 w-5 fill-white text-white sm:h-6 sm:w-6"
                        />
                    </div>

                    <div class="flex flex-col">
                        <p
                            class="text-[9px] font-bold tracking-widest text-rose-100 uppercase sm:text-[10px]"
                        >
                            Beauty Points
                        </p>
                        <p
                            class="mt-0.5 text-xl leading-none font-bold sm:text-2xl"
                        >
                            {{ points }}
                        </p>
                    </div>
                </div>

                <Link
                    href="/rewards"
                    class="rounded-full bg-white px-4 py-2 text-[10px] font-bold whitespace-nowrap text-rose-600 transition-all duration-200 hover:bg-rose-50 hover:shadow-md active:scale-95 sm:text-xs"
                >
                    Redeem
                </Link>
            </div>
        </div>

        <div
            class="pointer-events-none absolute -right-24 -bottom-24 h-48 w-48 rounded-full bg-white opacity-10 blur-3xl md:h-64 md:w-64"
        ></div>
        <div
            class="pointer-events-none absolute -top-24 -left-24 h-32 w-32 rounded-full bg-rose-400 opacity-30 blur-2xl md:h-40 md:w-40"
        ></div>
    </div>
</template>
