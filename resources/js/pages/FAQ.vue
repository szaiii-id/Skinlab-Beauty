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

defineProps<{
    faqs: Array<{ question: string; answer: string }>;
}>();
</script>

<template>
    <Head title="FAQ" />

    <div class="min-h-screen bg-brand-50/30 py-10 md:py-20">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <section class="mb-10 text-center md:mb-16">
                <div
                    class="mb-4 inline-flex items-center justify-center rounded-full bg-brand-100 p-3 text-brand-600"
                    aria-hidden="true"
                >
                    <HelpCircle class="h-6 w-6" />
                </div>
                <h1
                    class="mb-3 font-serif text-3xl tracking-tight text-ink md:text-4xl"
                >
                    Pertanyaan yang sering diajukan
                </h1>
                <p
                    class="mx-auto max-w-xl text-base leading-relaxed text-ink-soft md:text-lg"
                >
                    Semua yang perlu kamu tahu tentang belanja, pembayaran, dan
                    pengiriman di SkinLab Beauty. Tidak menemukan jawabanmu?
                    Hubungi tim kami.
                </p>
            </section>

            <section
                class="overflow-hidden rounded-2xl border border-line bg-surface"
            >
                <Accordion
                    type="single"
                    collapsible
                    class="w-full divide-y divide-line"
                >
                    <AccordionItem
                        v-for="(faq, index) in faqs"
                        :key="faq.question"
                        :value="`item-${index + 1}`"
                        class="border-b-0"
                    >
                        <AccordionTrigger
                            class="px-5 py-4 text-left text-base font-semibold text-ink transition-colors hover:bg-brand-50/50 hover:text-brand-700 md:px-8 md:py-5 md:text-lg [&[data-state=open]]:text-brand-700"
                        >
                            {{ faq.question }}
                        </AccordionTrigger>

                        <AccordionContent
                            class="max-w-none px-5 pt-0 pb-5 text-sm leading-relaxed text-ink-soft md:px-8 md:text-base"
                        >
                            {{ faq.answer }}
                        </AccordionContent>
                    </AccordionItem>
                </Accordion>
            </section>

            <section class="mt-10 text-center md:mt-16">
                <div
                    class="inline-block rounded-2xl border border-dashed border-brand-200 bg-surface p-6"
                >
                    <div class="flex flex-col items-center gap-4 md:flex-row">
                        <div
                            class="rounded-full bg-brand-50 p-3 text-brand-600"
                            aria-hidden="true"
                        >
                            <MessageCircle class="h-5 w-5" />
                        </div>
                        <div class="text-left">
                            <h2 class="text-sm font-semibold text-ink">
                                Masih ada pertanyaan?
                            </h2>
                            <p class="text-xs text-ink-soft">
                                Kirim pesan lewat halaman Hubungi Kami — kami
                                balas dalam 1×24 jam kerja.
                            </p>
                        </div>
                        <Link
                            href="/contact"
                            class="w-full rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-brand-700 md:w-auto"
                        >
                            Hubungi kami
                        </Link>
                    </div>
                </div>
            </section>
        </div>
    </div>
</template>
