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
    <section
        class="mb-6 rounded-2xl bg-brand-600 p-5 text-white md:mb-8 md:p-7"
        aria-labelledby="dashboard-greeting"
    >
        <div
            class="flex flex-col items-start justify-between gap-5 md:flex-row md:items-center"
        >
            <div class="w-full min-w-0 md:w-auto">
                <p class="mb-1 text-sm text-white">Selamat datang kembali,</p>
                <h1
                    id="dashboard-greeting"
                    class="truncate text-2xl font-semibold tracking-tight sm:text-3xl"
                >
                    {{ user?.name }}
                </h1>
                <p class="mt-2 max-w-md text-sm leading-relaxed text-white">
                    Cek rutinitas kulitmu hari ini agar hasilnya tetap terjaga.
                </p>
            </div>

            <div
                class="flex w-full items-center justify-between gap-4 rounded-xl border border-white/25 bg-brand-700 p-3 sm:p-4 md:w-auto"
            >
                <div class="flex items-center gap-3">
                    <div
                        class="shrink-0 rounded-full bg-brand-50 p-2 text-brand-700 sm:p-2.5"
                    >
                        <Star
                            class="h-5 w-5 fill-brand-600 text-brand-600 sm:h-6 sm:w-6"
                        />
                    </div>

                    <div class="flex flex-col">
                        <p
                            class="text-xs font-semibold tracking-wide text-brand-100 uppercase"
                        >
                            Poin Beauty
                        </p>
                        <p
                            class="mt-0.5 text-xl leading-none font-semibold text-white tabular-nums sm:text-2xl"
                        >
                            {{ points }}
                        </p>
                    </div>
                </div>

                <Link
                    href="/rewards"
                    class="rounded-full bg-white px-4 py-2 text-xs font-semibold whitespace-nowrap text-brand-700 transition-colors hover:bg-brand-50"
                >
                    Tukar poin
                </Link>
            </div>
        </div>
    </section>
</template>
