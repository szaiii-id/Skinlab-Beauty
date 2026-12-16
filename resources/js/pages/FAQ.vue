<script setup lang="ts">
import {
    Accordion,
    AccordionContent,
    AccordionItem,
    AccordionTrigger,
} from '@/components/ui/accordion';
import AppNavbarLayout from '@/layouts/app/AppNavbarLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { HelpCircle, MessageCircle } from 'lucide-vue-next';

defineOptions({
    layout: AppNavbarLayout,
});

// Daftar Q&A
const faqs = [
    {
        value: 'item-1',
        question: 'What is your shipping policy?',
        answer: 'We offer free shipping on all orders over $50. For orders under $50, a flat rate of $5 applies. Most orders are processed within 1-2 business days.',
    },
    {
        value: 'item-2',
        question: 'What is your return policy?',
        answer: 'We accept returns within 30 days of purchase, provided the product is unused and in its original packaging. Please visit our "Shipping & Returns" page for full details.',
    },
    {
        value: 'item-3',
        question: 'Are your products cruelty-free?',
        answer: 'Yes! We are 100% committed to cruelty-free beauty. None of our products or the ingredients we use are tested on animals. This is a core part of our brand philosophy.',
    },
    {
        value: 'item-4',
        question: 'How do I track my order?',
        answer: 'Once your order has shipped, you will receive an email with a tracking number and a link to the carrier\'s website. You can also track your order status from your "My Account" page if you were logged in during checkout.',
    },
    {
        value: 'item-5',
        question: 'Do you offer international shipping?',
        answer: 'Currently, we only ship within [Your Country/Region]. We are working on expanding our shipping options, so please subscribe to our newsletter for updates!',
    },
];
</script>

<template>
    <Head title="FAQ" />

    <div class="min-h-screen bg-brand-50/30 py-10 font-sans md:py-20">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <section class="mb-10 text-center md:mb-16">
                <div
                    class="mb-4 inline-flex items-center justify-center rounded-full bg-brand-100 p-3 text-brand-600"
                >
                    <HelpCircle class="h-6 w-6" />
                </div>
                <h1
                    class="mb-3 text-2xl font-extrabold tracking-tight text-gray-900 md:text-4xl"
                >
                    Frequently Asked Questions
                </h1>
                <p
                    class="mx-auto max-w-xl text-base leading-relaxed text-gray-600 md:text-lg"
                >
                    Everything you need to know about our products and billing.
                    Can’t find the answer? Chat to our friendly team.
                </p>
            </section>

            <section
                class="overflow-hidden rounded-2xl border border-brand-100 bg-white shadow-xl shadow-brand-100/50 md:rounded-3xl"
            >
                <Accordion
                    type="single"
                    collapsible
                    class="w-full divide-y divide-brand-50"
                >
                    <AccordionItem
                        v-for="faq in faqs"
                        :key="faq.value"
                        :value="faq.value"
                        class="border-b-0"
                    >
                        <AccordionTrigger
                            class="px-5 py-4 text-left text-base font-bold text-gray-800 transition-colors hover:bg-brand-50/30 hover:text-brand-600 md:px-8 md:py-5 md:text-lg [&[data-state=open]]:text-brand-600"
                        >
                            {{ faq.question }}
                        </AccordionTrigger>

                        <AccordionContent
                            class="prose max-w-none px-5 pt-0 pb-5 text-sm leading-relaxed text-gray-600 md:px-8 md:text-base"
                        >
                            {{ faq.answer }}
                        </AccordionContent>
                    </AccordionItem>
                </Accordion>
            </section>

            <section class="mt-10 text-center md:mt-16">
                <div
                    class="inline-block rounded-2xl border border-dashed border-brand-200 bg-white p-6 shadow-sm"
                >
                    <div class="flex flex-col items-center gap-4 md:flex-row">
                        <div
                            class="rounded-full bg-brand-50 p-3 text-brand-600"
                        >
                            <MessageCircle class="h-5 w-5" />
                        </div>
                        <div class="text-left">
                            <h4 class="text-sm font-bold text-gray-900">
                                Still have questions?
                            </h4>
                            <p class="text-xs text-gray-500">
                                Can’t find the answer you’re looking for? Please
                                chat to our friendly team.
                            </p>
                        </div>
                        <Link
                            href="/contact"
                            class="w-full rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-200 transition-colors hover:bg-brand-700 md:w-auto"
                        >
                            Contact Us
                        </Link>
                    </div>
                </div>
            </section>
        </div>
    </div>
</template>
