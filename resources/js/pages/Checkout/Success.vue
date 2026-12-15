<script setup lang="ts">
import AppNavbarLayout from '@/layouts/app/AppNavbarLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineOptions({
    layout: AppNavbarLayout,
});
</script>

<template>
    <Head title="Order Successful - SkinLab Beauty" />

    <div class="min-h-screen bg-rose-50 py-12">
        <div class="mx-auto max-w-2xl px-4 text-center sm:px-6 lg:px-8">
            <div
                class="rounded-2xl border border-gray-200 bg-white p-12 shadow-sm"
            >
                <div
                    class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-green-100"
                >
                    <svg
                        class="h-10 w-10 text-green-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M5 13l4 4L19 7"
                        />
                    </svg>
                </div>

                <h1 class="mb-4 text-3xl font-light text-gray-900">
                    Order Successful!
                </h1>
                <p class="mb-2 text-gray-600">Thank you for your purchase</p>
                <p class="mb-8 text-sm text-gray-500">
                    Your order has been received and is being processed
                </p>

                <div class="space-y-4">
                    <Link
                        href="/orders"
                        class="inline-flex items-center rounded-lg bg-rose-600 px-6 py-3 font-semibold text-white transition-colors hover:bg-rose-700"
                    >
                        View My Orders
                    </Link>

                    <Link
                        href="/catalog"
                        class="ml-4 inline-flex items-center rounded-lg border border-rose-600 px-6 py-3 font-semibold text-rose-600 transition-colors hover:bg-rose-50"
                    >
                        Continue Shopping
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>
