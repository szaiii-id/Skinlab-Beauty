<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Heart, HelpCircle } from 'lucide-vue-next';

// Mendapatkan tahun saat ini secara otomatis
const currentYear = new Date().getFullYear();
</script>

<template>
    <footer class="mt-auto border-t border-rose-100 bg-white px-8 py-6">
        <div
            class="flex flex-col items-center justify-between gap-4 text-sm md:flex-row"
        >
            <div class="flex items-center gap-1 font-medium text-gray-500">
                <span
                    >&copy; {{ currentYear }}
                    <span class="font-bold text-rose-600">SkinLab Beauty</span
                    >.</span
                >
                <span class="hidden sm:inline">Made with</span>
                <Heart
                    class="hidden h-3 w-3 fill-rose-500 text-rose-500 sm:block"
                />
                <span class="hidden sm:inline">for your glow.</span>
            </div>

            <div class="flex items-center gap-6">
                <Link
                    href="/contact"
                    class="group flex items-center gap-2 font-medium text-gray-500 transition-colors hover:text-rose-600"
                >
                    <HelpCircle
                        class="h-4 w-4 text-gray-400 transition-colors group-hover:text-rose-500"
                    />
                    <span>Need Help?</span>
                </Link>

                <div class="flex items-center gap-4 text-gray-400">
                    <Link
                        href="/terms-of-service"
                        class="transition-colors hover:text-gray-600"
                        >Terms</Link
                    >
                    <Link
                        href="/privacy-policy"
                        class="transition-colors hover:text-gray-600"
                        >Privacy</Link
                    >
                </div>
            </div>
        </div>
    </footer>
</template>
