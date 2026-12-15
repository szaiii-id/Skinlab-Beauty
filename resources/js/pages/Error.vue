<script setup lang="ts">
import AppNavbarLayout from '@/layouts/app/AppNavbarLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, House, RefreshCw } from 'lucide-vue-next';
import { computed } from 'vue';

defineOptions({
    layout: AppNavbarLayout,
});

const props = defineProps<{
    status: number;
    message: string;
    requestId?: string | null;
}>();

const detail = computed(() => {
    return (
        {
            403: 'Halaman ini hanya tersedia untuk akun dengan akses yang sesuai.',
            404: 'Alamat yang Anda buka mungkin sudah berubah atau tidak pernah ada.',
            405: 'Permintaan ini tidak didukung oleh halaman tersebut.',
            419: 'Halaman sudah terlalu lama dibuka. Muat ulang untuk melanjutkan.',
            429: 'Anda mencoba terlalu sering dalam waktu singkat.',
            503: 'Kami sedang melakukan pemeliharaan singkat.',
        }[props.status] ??
        'Silakan coba lagi. Jika masalah berlanjut, hubungi tim dukungan.'
    );
});

const reload = () => window.location.reload();
</script>

<template>
    <Head :title="`Kesalahan ${status}`" />

    <main
        class="mx-auto flex min-h-[70vh] w-full max-w-2xl flex-col justify-center px-6 py-16"
    >
        <p class="text-sm font-medium tracking-wide text-muted-foreground">
            Kesalahan {{ status }}
        </p>

        <h1
            class="mt-3 text-3xl font-semibold tracking-tight text-foreground sm:text-4xl"
        >
            {{ message }}
        </h1>

        <p
            class="mt-4 max-w-prose text-base leading-relaxed text-muted-foreground"
        >
            {{ detail }}
        </p>

        <p v-if="requestId" class="mt-4 text-sm text-muted-foreground">
            Kode permintaan:
            <span class="font-mono text-foreground">{{ requestId }}</span>
        </p>

        <div class="mt-8 flex flex-wrap gap-3">
            <Link
                :href="route('home')"
                class="inline-flex min-h-11 items-center gap-2 rounded-md bg-primary px-5 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
            >
                <House class="size-4" aria-hidden="true" />
                Kembali ke beranda
            </Link>

            <button
                type="button"
                class="inline-flex min-h-11 items-center gap-2 rounded-md border border-border px-5 text-sm font-medium text-foreground transition-colors hover:bg-muted focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                @click="reload"
            >
                <RefreshCw class="size-4" aria-hidden="true" />
                Muat ulang
            </button>

            <button
                type="button"
                class="inline-flex min-h-11 items-center gap-2 rounded-md px-5 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                @click="$inertia.visit(route('home'))"
            >
                <ArrowLeft class="size-4" aria-hidden="true" />
                Batalkan
            </button>
        </div>
    </main>
</template>
