<script setup lang="ts">
import AppNavbarLayout from '@/layouts/app/AppNavbarLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { onMounted, onUnmounted, ref } from 'vue';

defineOptions({
    layout: AppNavbarLayout,
});

// --- AUTO REDIRECT LOGIC ---
const countdown = ref(5); // 5 Seconds delay
let intervalId: number | undefined;

const redirectToDashboard = () => {
    router.visit('/dashboard');
};

onMounted(() => {
    // Start countdown
    intervalId = setInterval(() => {
        if (countdown.value > 0) {
            countdown.value--;
        } else {
            // Stop timer and redirect
            clearInterval(intervalId);
            redirectToDashboard();
        }
    }, 1000);
});

// Cleanup timer if user clicks a link manually before time runs out
onUnmounted(() => {
    if (intervalId) clearInterval(intervalId);
});
</script>

<template>
    <Head title="Order Successful - SkinLab Beauty" />

    <div
        class="flex min-h-screen items-center justify-center bg-brand-50 px-4 py-12 font-sans sm:px-6 lg:px-8"
    >
        <div
            class="relative w-full max-w-md transform overflow-hidden rounded-2xl border border-brand-100 bg-white p-10 text-center shadow-xl transition-all"
        >
            <div
                class="animate-bounce-slow mx-auto mb-6 flex h-24 w-24 items-center justify-center rounded-full bg-green-100"
            >
                <svg
                    class="h-12 w-12 text-green-600"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="3"
                        d="M5 13l4 4L19 7"
                    ></path>
                </svg>
            </div>

            <h2 class="mb-2 text-3xl font-bold text-gray-900">
                Order Successful!
            </h2>

            <p class="mb-6 leading-relaxed text-gray-600">
                Thank you for shopping at
                <span class="font-semibold text-brand-600">SkinLab Beauty</span
                >.
                <br />
                Your order is being processed. Please check your dashboard for
                payment and shipping status.
            </p>

            <p class="mb-8 text-sm text-gray-400 italic">
                Redirecting to dashboard in {{ countdown }}s...
            </p>

            <div class="space-y-4">
                <button
                    @click="redirectToDashboard"
                    class="flex w-full items-center justify-center gap-2 rounded-xl border border-transparent bg-brand-600 px-4 py-3.5 text-base font-bold text-white shadow-lg shadow-brand-200 transition-all hover:bg-brand-700 hover:shadow-brand-300"
                >
                    View My Orders Now
                </button>

                <Link
                    href="/catalog"
                    class="flex w-full items-center justify-center gap-2 rounded-xl border-2 border-gray-200 bg-white px-4 py-3.5 text-base font-bold text-gray-700 transition-all hover:border-brand-200 hover:bg-gray-50 hover:text-brand-600"
                >
                    Continue Shopping
                </Link>
            </div>
        </div>
    </div>
</template>

<style scoped>
.animate-bounce-slow {
    animation: bounce 2s infinite;
}
@keyframes bounce {
    0%,
    100% {
        transform: translateY(-5%);
        animation-timing-function: cubic-bezier(0.8, 0, 1, 1);
    }
    50% {
        transform: translateY(0);
        animation-timing-function: cubic-bezier(0, 0, 0.2, 1);
    }
}
</style>
