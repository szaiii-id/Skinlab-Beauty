<script setup lang="ts">
import { requestPermission } from '@/firebase';
import { Link, router } from '@inertiajs/vue3';
import { Home, LogOut, Sparkles } from 'lucide-vue-next';
import { onMounted } from 'vue';

// IMPORT KOMPONEN NOTIFIKASI PINTAR
import NotificationDropdown from '@/components/NotificationDropdown.vue';

const logout = () => {
    router.post('/logout');
};

onMounted(() => {
    // Minta izin notifikasi browser
    requestPermission();
});
</script>

<template>
    <header
        class="sticky top-0 z-30 h-16 w-full shrink-0 border-b border-brand-100 bg-white/80 shadow-sm transition-all duration-300 sm:h-20"
    >
        <div
            class="flex h-full w-full items-center justify-between px-4 sm:px-6"
        >
            <div class="flex items-center gap-4 sm:gap-6">
                <Link
                    href="/"
                    class="group/logo flex flex-col items-start leading-none transition-opacity hover:opacity-80"
                >
                    <span
                        class="text-lg font-black tracking-tight text-brand-600 sm:text-xl"
                        >SkinLab</span
                    >
                    <span
                        class="text-[0.55rem] font-bold tracking-[0.3em] text-brand-600 uppercase sm:text-[0.65rem]"
                        >Beauty</span
                    >
                </Link>

                <div class="hidden h-8 w-px bg-gray-200 sm:block"></div>

                <Link
                    href="/dashboard"
                    aria-label="Ke dashboard"
                    class="group flex cursor-pointer flex-col justify-center"
                >
                    <div class="flex items-center gap-2">
                        <div
                            class="hidden rounded-lg bg-brand-50 p-1.5 shadow-sm transition-colors group-hover:bg-brand-100 sm:block"
                        >
                            <Sparkles class="h-4 w-4 text-brand-500" />
                        </div>
                    </div>
                    <p
                        class="mt-0.5 ml-0 hidden text-xs font-medium text-gray-500 sm:ml-8 sm:block"
                    >
                        Kelola perjalanan perawatanmu
                    </p>
                </Link>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                <Link
                    href="/"
                    aria-label="Ke halaman utama"
                    class="rounded-full p-2 text-gray-500 transition-all hover:bg-brand-50 hover:text-brand-600"
                    title="Ke halaman utama"
                >
                    <Home class="h-5 w-5 sm:h-5.5 sm:w-5.5" />
                </Link>

                <div class="mx-1 hidden h-6 w-px bg-gray-200 sm:block"></div>

                <div class="relative flex items-center">
                    <NotificationDropdown />
                </div>

                <button
                    aria-label="Keluar"
                    @click="logout"
                    class="group ml-1 flex items-center gap-2 rounded-full border border-brand-100 bg-white px-3 py-2 text-xs font-bold tracking-wide text-brand-600 uppercase shadow-sm transition-all hover:border-brand-600 hover:bg-brand-600 hover:text-white hover:shadow-md sm:px-4"
                >
                    <span class="hidden sm:inline">Keluar</span>
                    <LogOut
                        class="h-4 w-4 group-hover:translate-x-1 sm:h-3.5 sm:w-3.5"
                    />
                </button>
            </div>
        </div>
    </header>
</template>
