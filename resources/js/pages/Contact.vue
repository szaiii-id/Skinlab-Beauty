<script setup lang="ts">
import AppNavbarLayout from '@/layouts/app/AppNavbarLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Loader2, Mail, MapPin, Phone, Send } from 'lucide-vue-next';
import Swal from 'sweetalert2';

defineOptions({
    layout: AppNavbarLayout,
});

const form = useForm({
    name: '',
    email: '',
    subject: '',
    message: '',
    // Honeypot: diisi bot, dibiarkan kosong oleh manusia.
    website: '',
});

const submitContactForm = () => {
    form.post(route('contact.store'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            Swal.fire({
                icon: 'success',
                title: 'Pesan terkirim',
                text: 'Terima kasih sudah menghubungi kami. Kami balas dalam 1×24 jam kerja.',
                confirmButtonText: 'Mengerti',
            });
        },
    });
};
</script>

<template>
    <Head title="Hubungi Kami" />

    <div class="min-h-screen bg-brand-50/30 py-10 md:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <section class="mb-12 text-center md:mb-16">
                <span
                    class="mb-2 block text-xs font-semibold tracking-widest text-brand-700 uppercase md:text-sm"
                >
                    Kami siap membantu
                </span>
                <h1
                    class="mb-4 font-serif text-3xl tracking-tight text-ink md:text-4xl"
                >
                    Hubungi kami
                </h1>
                <p
                    class="mx-auto max-w-2xl text-base leading-relaxed text-ink-soft md:text-lg"
                >
                    Punya pertanyaan tentang produk atau pesananmu? Kirim pesan
                    lewat formulir di bawah — tim kami membalas dalam 1×24 jam
                    kerja.
                </p>
            </section>

            <section class="mb-12 md:mb-20">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-3 md:gap-8">
                    <div
                        class="rounded-2xl border border-line bg-surface p-6 text-center md:p-8"
                    >
                        <div
                            class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-brand-50 text-brand-600"
                            aria-hidden="true"
                        >
                            <Mail class="h-6 w-6" />
                        </div>
                        <h2 class="text-lg font-semibold text-ink">Email</h2>
                        <p class="mt-1 mb-3 text-sm text-ink-soft">
                            Untuk pertanyaan umum dan bantuan pesanan
                        </p>
                        <a
                            href="mailto:support@skinlab.test"
                            class="font-medium break-all text-brand-700 hover:underline"
                        >
                            support@skinlab.test
                        </a>
                    </div>

                    <div
                        class="rounded-2xl border border-line bg-surface p-6 text-center md:p-8"
                    >
                        <div
                            class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-brand-50 text-brand-600"
                            aria-hidden="true"
                        >
                            <Phone class="h-6 w-6" />
                        </div>
                        <h2 class="text-lg font-semibold text-ink">Telepon</h2>
                        <p class="mt-1 mb-3 text-sm text-ink-soft">
                            Senin–Sabtu, 09.00–17.00 WIB
                        </p>
                        <a
                            href="tel:+62123456789"
                            class="mt-2 block font-medium text-brand-700 hover:underline"
                        >
                            +62 123 456 789
                        </a>
                    </div>

                    <div
                        class="rounded-2xl border border-line bg-surface p-6 text-center md:p-8"
                    >
                        <div
                            class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-brand-50 text-brand-600"
                            aria-hidden="true"
                        >
                            <MapPin class="h-6 w-6" />
                        </div>
                        <h2 class="text-lg font-semibold text-ink">Kantor</h2>
                        <p class="mt-1 mb-3 text-sm text-ink-soft">
                            Singgah dan sapa kami di kantor
                        </p>
                        <p class="mt-2 text-sm font-medium text-ink">
                            123 Beauty St, Jakarta
                        </p>
                    </div>
                </div>
            </section>

            <section class="mx-auto max-w-3xl">
                <div
                    class="overflow-hidden rounded-2xl border border-line bg-surface"
                >
                    <div class="p-6 md:p-10">
                        <div class="mb-8 text-center">
                            <h2 class="font-serif text-2xl text-ink">
                                Kirim pesan
                            </h2>
                            <p class="mt-1 text-sm text-ink-soft">
                                Kami biasanya membalas dalam 1×24 jam kerja.
                            </p>
                        </div>

                        <form
                            class="space-y-5 md:space-y-6"
                            @submit.prevent="submitContactForm"
                        >
                            <div
                                class="grid grid-cols-1 gap-5 md:grid-cols-2 md:gap-6"
                            >
                                <div>
                                    <label
                                        for="name"
                                        class="mb-1 block text-sm font-medium text-ink"
                                        >Nama kamu</label
                                    >
                                    <input
                                        id="name"
                                        v-model="form.name"
                                        type="text"
                                        autocomplete="name"
                                        placeholder="Nama lengkap"
                                        class="block w-full rounded-xl border-line bg-surface-warm px-4 py-3 text-sm text-ink shadow-sm transition-colors placeholder:text-ink-soft focus:border-brand-600 focus:bg-surface focus:ring-2 focus:ring-brand-600/30 focus:outline-none"
                                    />
                                    <p
                                        v-if="form.errors.name"
                                        class="mt-1 text-sm text-red-600"
                                        role="alert"
                                    >
                                        {{ form.errors.name }}
                                    </p>
                                </div>
                                <div>
                                    <label
                                        for="email"
                                        class="mb-1 block text-sm font-medium text-ink"
                                        >Email</label
                                    >
                                    <input
                                        id="email"
                                        v-model="form.email"
                                        type="email"
                                        autocomplete="email"
                                        placeholder="nama@email.com"
                                        class="block w-full rounded-xl border-line bg-surface-warm px-4 py-3 text-sm text-ink shadow-sm transition-colors placeholder:text-ink-soft focus:border-brand-600 focus:bg-surface focus:ring-2 focus:ring-brand-600/30 focus:outline-none"
                                    />
                                    <p
                                        v-if="form.errors.email"
                                        class="mt-1 text-sm text-red-600"
                                        role="alert"
                                    >
                                        {{ form.errors.email }}
                                    </p>
                                </div>
                            </div>

                            <div>
                                <label
                                    for="subject"
                                    class="mb-1 block text-sm font-medium text-ink"
                                    >Subjek
                                    <span class="font-normal text-ink-soft"
                                        >(opsional)</span
                                    ></label
                                >
                                <input
                                    id="subject"
                                    v-model="form.subject"
                                    type="text"
                                    placeholder="Contoh: pertanyaan soal pesanan"
                                    class="block w-full rounded-xl border-line bg-surface-warm px-4 py-3 text-sm text-ink shadow-sm transition-colors placeholder:text-ink-soft focus:border-brand-600 focus:bg-surface focus:ring-2 focus:ring-brand-600/30 focus:outline-none"
                                />
                                <p
                                    v-if="form.errors.subject"
                                    class="mt-1 text-sm text-red-600"
                                    role="alert"
                                >
                                    {{ form.errors.subject }}
                                </p>
                            </div>

                            <div>
                                <label
                                    for="message"
                                    class="mb-1 block text-sm font-medium text-ink"
                                    >Pesan</label
                                >
                                <textarea
                                    id="message"
                                    v-model="form.message"
                                    rows="5"
                                    placeholder="Tulis pesanmu di sini…"
                                    class="block w-full resize-none rounded-xl border-line bg-surface-warm px-4 py-3 text-sm text-ink shadow-sm transition-colors placeholder:text-ink-soft focus:border-brand-600 focus:bg-surface focus:ring-2 focus:ring-brand-600/30 focus:outline-none"
                                ></textarea>
                                <p
                                    v-if="form.errors.message"
                                    class="mt-1 text-sm text-red-600"
                                    role="alert"
                                >
                                    {{ form.errors.message }}
                                </p>
                            </div>

                            <!-- Honeypot (diisi bot, manusia melewatkannya) -->
                            <div
                                class="absolute -left-[9999px]"
                                aria-hidden="true"
                            >
                                <label for="website">Website</label>
                                <input
                                    id="website"
                                    v-model="form.website"
                                    type="text"
                                    tabindex="-1"
                                    autocomplete="off"
                                />
                            </div>

                            <div>
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-600 px-6 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-brand-700 disabled:cursor-not-allowed disabled:opacity-60"
                                >
                                    <Loader2
                                        v-if="form.processing"
                                        class="h-4 w-4 animate-spin"
                                        aria-hidden="true"
                                    />
                                    {{
                                        form.processing
                                            ? 'Mengirim…'
                                            : 'Kirim pesan'
                                    }}
                                    <Send
                                        v-if="!form.processing"
                                        class="h-4 w-4"
                                        aria-hidden="true"
                                    />
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
        </div>
    </div>
</template>
