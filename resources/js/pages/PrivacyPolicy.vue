<script setup lang="ts">
import AppNavbarLayout from '@/layouts/app/AppNavbarLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ChevronDown, Lock, ShieldCheck } from 'lucide-vue-next';
import { ref } from 'vue';

defineOptions({
    layout: AppNavbarLayout,
});

const openItem = ref<string | null>('item-1');

// Data Privacy
const privacyPoints = [
    {
        value: 'item-1',
        title: '1. Information We Collect',
        summary:
            'We collect information you provide (like name & email) and log data (like your IP address) when you use our site.',
        details:
            'Log data: When you visit our website, our servers may automatically log the standard data provided by your web browser. It may include your computer’s Internet Protocol (IP) address, your browser type and version, the pages you visit, the time and date of your visit, the time spent on each page, and other details. We also collect information you provide when you register, purchase, or contact us.',
    },
    {
        value: 'item-2',
        title: '2. Use of Your Information',
        summary:
            'We use your information to process transactions, personalize your experience, and improve our website.',
        details:
            'We may use information to: <ul class="list-disc pl-5 mt-2 space-y-1"><li>Operate and maintain our website;</li><li>Improve, personalize, and expand our website;</li><li>Understand and analyze how you use our website;</li><li>Process your transactions and manage your orders.</li></ul>',
    },
    {
        value: 'item-3',
        title: '3. Data Security',
        summary:
            'We take reasonable steps to protect your information. However, no method of internet transmission is 100% secure.',
        details:
            'We use commercially acceptable means to protect your personal information, but we cannot guarantee its absolute security. We do not sell, trade, or otherwise transfer to outside parties your Personally Identifiable Information unless we provide users with advance notice.',
    },
];
</script>

<template>
    <Head title="Privacy Policy" />

    <div class="min-h-screen bg-brand-50/30 py-10 font-sans md:py-20">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <section class="mb-10 text-center md:mb-16">
                <div
                    class="mb-5 inline-flex items-center justify-center rounded-2xl border border-brand-100 bg-white p-3 text-brand-600 shadow-sm"
                >
                    <ShieldCheck class="h-8 w-8" />
                </div>
                <h1
                    class="mb-4 text-2xl font-extrabold tracking-tight text-gray-900 md:text-4xl"
                >
                    Privacy Policy
                </h1>
                <p
                    class="mx-auto max-w-2xl text-base leading-relaxed text-gray-600 md:text-lg"
                >
                    Your privacy is critically important to us. We are committed
                    to protecting the personal information you share with us.
                </p>
                <p
                    class="mt-4 text-xs font-semibold tracking-widest text-gray-400 uppercase"
                >
                    Last Updated: January 2025
                </p>
            </section>

            <section
                class="overflow-hidden rounded-2xl border border-brand-100 bg-white shadow-xl shadow-brand-100/50 md:rounded-3xl"
            >
                <div class="divide-y divide-gray-100">
                    <div
                        v-for="point in privacyPoints"
                        :key="point.value"
                        class="group"
                    >
                        <button
                            @click="
                                openItem =
                                    openItem === point.value
                                        ? null
                                        : point.value
                            "
                            class="flex w-full items-center justify-between px-6 py-5 text-left transition-all duration-300 hover:bg-gray-50 focus:outline-none md:px-8 md:py-6"
                            :class="
                                openItem === point.value
                                    ? 'bg-brand-50/30'
                                    : 'bg-white'
                            "
                        >
                            <span
                                class="text-lg font-bold transition-colors duration-300 md:text-xl"
                                :class="
                                    openItem === point.value
                                        ? 'text-brand-600'
                                        : 'text-gray-800 group-hover:text-brand-600'
                                "
                            >
                                {{ point.title }}
                            </span>

                            <span
                                class="ml-4 rounded-full p-2 transition-all duration-300"
                                :class="
                                    openItem === point.value
                                        ? 'rotate-180 bg-brand-100 text-brand-600'
                                        : 'bg-gray-100 text-gray-400 group-hover:bg-brand-50 group-hover:text-brand-500'
                                "
                            >
                                <ChevronDown class="h-5 w-5" />
                            </span>
                        </button>

                        <Transition
                            enter-active-class="transition-all duration-300 ease-out"
                            enter-from-class="max-h-0 opacity-0"
                            enter-to-class="max-h-[500px] opacity-100"
                            leave-active-class="transition-all duration-200 ease-in"
                            leave-from-class="max-h-[500px] opacity-100"
                            leave-to-class="max-h-0 opacity-0"
                        >
                            <div
                                v-if="openItem === point.value"
                                class="overflow-hidden"
                            >
                                <div class="px-6 pt-0 pb-6 md:px-8 md:pb-8">
                                    <div
                                        class="mb-4 rounded-xl border border-brand-100 bg-brand-50 p-4 md:p-5"
                                    >
                                        <div class="flex gap-3">
                                            <Lock
                                                class="mt-0.5 h-5 w-5 shrink-0 text-brand-500"
                                            />
                                            <p
                                                class="text-sm font-medium text-gray-800 italic md:text-base"
                                            >
                                                "{{ point.summary }}"
                                            </p>
                                        </div>
                                    </div>

                                    <div
                                        class="prose prose-sm md:prose-base max-w-none border-l-2 border-gray-100 pl-2 leading-relaxed text-gray-600 md:pl-4"
                                        v-html="point.details"
                                    ></div>
                                </div>
                            </div>
                        </Transition>
                    </div>
                </div>
            </section>

            <div class="mt-8 text-center">
                <p class="text-sm text-gray-500">
                    If you have any questions about this policy, please
                    <Link
                        href="/contact"
                        class="font-semibold text-brand-600 decoration-2 hover:underline"
                        >contact us</Link
                    >.
                </p>
            </div>
        </div>
    </div>
</template>
