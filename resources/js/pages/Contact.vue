<script setup lang="ts">
import AppNavbarLayout from '@/layouts/app/AppNavbarLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Mail, MapPin, Phone, Send } from 'lucide-vue-next';

defineOptions({
    layout: AppNavbarLayout,
});

// Form handling
const form = useForm({
    name: '',
    email: '',
    message: '',
});

const submitContactForm = () => {
    // Simulasi submit
    alert('Message sent (simulation)!');
    form.reset();
};
</script>

<template>
    <Head title="Contact Us" />

    <div class="min-h-screen bg-brand-50/30 py-10 font-sans md:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <section class="mb-12 text-center md:mb-16">
                <span
                    class="mb-2 block text-xs font-bold tracking-widest text-brand-600 uppercase md:text-sm"
                >
                    We're here for you
                </span>
                <h1
                    class="mb-4 text-2xl font-extrabold tracking-tight text-gray-900 md:text-4xl"
                >
                    Get in Touch
                </h1>
                <p
                    class="mx-auto max-w-2xl text-base leading-relaxed text-gray-600 md:text-lg"
                >
                    Have a question about your skin type or our products? Our
                    beauty experts are ready to help you glow.
                </p>
            </section>

            <section class="mb-12 md:mb-20">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-3 md:gap-8">
                    <div
                        class="rounded-2xl border border-brand-100 bg-white p-6 text-center shadow-sm transition-shadow hover:shadow-md md:p-8"
                    >
                        <div
                            class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-brand-50 text-brand-600"
                        >
                            <Mail class="h-6 w-6" />
                        </div>
                        <h3 class="text-lg font-bold text-gray-900">
                            Email Us
                        </h3>
                        <p class="mt-1 mb-3 text-sm text-gray-500">
                            For general inquiries & support
                        </p>
                        <a
                            href="mailto:support@skinlab.test"
                            class="font-medium break-all text-brand-600 hover:underline"
                        >
                            support@skinlab.test
                        </a>
                    </div>

                    <div
                        class="rounded-2xl border border-brand-100 bg-white p-6 text-center shadow-sm transition-shadow hover:shadow-md md:p-8"
                    >
                        <div
                            class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-brand-50 text-brand-600"
                        >
                            <Phone class="h-6 w-6" />
                        </div>
                        <h3 class="text-lg font-bold text-gray-900">Call Us</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Mon - Sat, 09:00 - 17:00
                        </p>
                        <a
                            href="tel:+62123456789"
                            class="mt-2 block font-medium text-brand-600 hover:underline"
                        >
                            +62 123 456 789
                        </a>
                    </div>

                    <div
                        class="rounded-2xl border border-brand-100 bg-white p-6 text-center shadow-sm transition-shadow hover:shadow-md md:p-8"
                    >
                        <div
                            class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-brand-50 text-brand-600"
                        >
                            <MapPin class="h-6 w-6" />
                        </div>
                        <h3 class="text-lg font-bold text-gray-900">
                            Visit HQ
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Come say hello at our office
                        </p>
                        <p class="mt-2 text-sm font-medium text-gray-800">
                            123 Beauty St, Jakarta
                        </p>
                    </div>
                </div>
            </section>

            <section class="mx-auto max-w-3xl">
                <div
                    class="overflow-hidden rounded-2xl border border-brand-100 bg-white shadow-xl shadow-brand-100/50 md:rounded-3xl"
                >
                    <div class="p-6 md:p-10">
                        <div class="mb-8 text-center">
                            <h2 class="text-2xl font-bold text-gray-900">
                                Send us a message
                            </h2>
                            <p class="mt-1 text-sm text-gray-500">
                                We usually reply within 24 hours.
                            </p>
                        </div>

                        <form
                            @submit.prevent="submitContactForm"
                            class="space-y-5 md:space-y-6"
                        >
                            <div
                                class="grid grid-cols-1 gap-5 md:grid-cols-2 md:gap-6"
                            >
                                <div>
                                    <label
                                        for="name"
                                        class="mb-1 block text-sm font-medium text-gray-700"
                                        >Your Name</label
                                    >
                                    <input
                                        v-model="form.name"
                                        type="text"
                                        id="name"
                                        required
                                        placeholder="John Doe"
                                        class="block w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-900 shadow-sm transition-all focus:border-brand-500 focus:bg-white focus:ring-brand-500"
                                    />
                                </div>
                                <div>
                                    <label
                                        for="email"
                                        class="mb-1 block text-sm font-medium text-gray-700"
                                        >Your Email</label
                                    >
                                    <input
                                        v-model="form.email"
                                        type="email"
                                        id="email"
                                        required
                                        placeholder="john@example.com"
                                        class="block w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-900 shadow-sm transition-all focus:border-brand-500 focus:bg-white focus:ring-brand-500"
                                    />
                                </div>
                            </div>

                            <div>
                                <label
                                    for="message"
                                    class="mb-1 block text-sm font-medium text-gray-700"
                                    >Message</label
                                >
                                <textarea
                                    v-model="form.message"
                                    id="message"
                                    rows="5"
                                    required
                                    placeholder="How can we help you today?"
                                    class="block w-full resize-none rounded-xl border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-900 shadow-sm transition-all focus:border-brand-500 focus:bg-white focus:ring-brand-500"
                                ></textarea>
                            </div>

                            <div>
                                <button
                                    type="submit"
                                    class="flex w-full transform items-center justify-center gap-2 rounded-xl bg-brand-600 px-6 py-3.5 font-bold text-white shadow-lg shadow-brand-200 transition-all duration-300 hover:bg-brand-700 hover:shadow-xl active:scale-95"
                                >
                                    <span>Send Message</span>
                                    <Send class="h-4 w-4" />
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
        </div>
    </div>
</template>
