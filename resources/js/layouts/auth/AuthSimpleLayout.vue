<script setup lang="ts">
import { home } from '@/routes';
import { Link } from '@inertiajs/vue3';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div
        class="flex min-h-svh flex-col items-center justify-center gap-6 bg-brand-50 p-6 md:p-10"
    >
        <div class="pointer-events-none absolute inset-0 overflow-hidden">
            <div
                class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-brand-100/20 to-transparent"
            ></div>
            <div
                class="absolute top-0 left-0 h-72 w-72 -translate-x-1/2 -translate-y-1/2 rounded-full bg-brand-200/30 blur-3xl"
            ></div>
            <div
                class="absolute right-0 bottom-0 h-72 w-72 translate-x-1/2 translate-y-1/2 rounded-full bg-brand-200/30 blur-3xl"
            ></div>
        </div>

        <div class="relative w-full max-w-2xl">
            <div class="flex flex-col gap-8">
                <div class="flex flex-col items-center gap-6">
                    <Link
                        :href="home()"
                        class="group flex flex-col items-center gap-4 font-medium"
                    >
                        <div class="space-y-4 text-center">
                            <div
                                class="text-brand-800 bg-gradient-to-r from-brand-700 to-brand-600 bg-clip-text text-5xl font-light tracking-wider text-transparent"
                            >
                                SkinLab
                            </div>
                            <div
                                class="letter-spacing-2 text-lg font-semibold tracking-widest text-brand-600/80 uppercase"
                            >
                                B E A U T Y
                            </div>
                            <div
                                class="mx-auto mt-4 h-1.5 w-24 rounded-full bg-gradient-to-r from-brand-400 to-brand-400"
                            ></div>
                        </div>
                    </Link>

                    <div class="space-y-4 text-center">
                        <h1
                            class="text-brand-800 text-3xl font-light tracking-wide"
                        >
                            {{ title }}
                        </h1>
                        <p
                            class="mx-auto max-w-md text-lg leading-relaxed text-brand-600/80"
                        >
                            {{ description }}
                        </p>
                    </div>
                </div>

                <div
                    class="w-full rounded-2xl border border-brand-100/80 bg-white p-10 shadow-2xl transition-all duration-300"
                >
                    <slot />
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.letter-spacing-2 {
    letter-spacing: 0.2em;
}
</style>
