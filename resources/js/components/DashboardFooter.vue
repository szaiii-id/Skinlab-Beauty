<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Heart, HelpCircle } from 'lucide-vue-next';

// Mendapatkan tahun saat ini secara otomatis
const currentYear = new Date().getFullYear();
</script>

<template>
    <footer class="mt-auto border-t border-brand-100 bg-white px-8 py-6">
        <div
            class="flex flex-col items-center justify-between gap-4 text-sm md:flex-row"
        >
            <div class="flex items-center gap-1 font-medium text-gray-500">
                <span
                    >&copy; {{ currentYear }}
                    <span class="font-bold text-brand-600">SkinLab Beauty</span
                    >.</span
                >
                <span class="hidden sm:inline">Dibuat dengan</span>
                <Heart
                    class="hidden h-3 w-3 fill-brand-500 text-brand-500 sm:block"
                />
                <span class="hidden sm:inline">untuk kulit bercahayamu.</span>
            </div>

            <div class="flex items-center gap-6">
                <Link
                    href="/contact"
                    class="group flex items-center gap-2 font-medium text-gray-500 transition-colors hover:text-brand-600"
                >
                    <HelpCircle
                        class="h-4 w-4 text-gray-400 transition-colors group-hover:text-brand-500"
                    />
                    <span>Butuh bantuan?</span>
                </Link>

                <div class="flex items-center gap-4 text-gray-400">
                    <Link
                        href="/terms-of-service"
                        class="transition-colors hover:text-gray-600"
                        >Syarat Layanan</Link
                    >
                    <Link
                        href="/privacy-policy"
                        class="transition-colors hover:text-gray-600"
                        >Kebijakan Privasi</Link
                    >
                </div>
            </div>
        </div>
    </footer>
</template>
