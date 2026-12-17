<script setup lang="ts">
import AdminFooter from '@/components/Admin/AdminFooter.vue';
import AdminHeader from '@/components/Admin/AdminHeader.vue';
import AdminSidebar from '@/components/Admin/AdminSidebar.vue';
import {
    Sheet,
    SheetContent,
    SheetDescription,
    SheetTitle,
} from '@/components/ui/sheet';
import { Head, usePage } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

defineProps<{
    title?: string;
}>();

const sidebarOpen = ref(false);
const page = usePage();

watch(
    () => page.url,
    () => {
        sidebarOpen.value = false;
    },
);
</script>

<template>
    <Head :title="title ? `${title} - Skinlab Beauty` : 'Pusat Admin'" />

    <a
        href="#admin-main"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-brand-600 focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white"
    >
        Lewati ke konten utama
    </a>

    <div class="min-h-screen bg-surface-warm">
        <aside
            class="fixed inset-y-0 left-0 z-40 hidden w-72 lg:block"
            aria-label="Sidebar admin"
        >
            <AdminSidebar />
        </aside>

        <Sheet v-model:open="sidebarOpen">
            <SheetContent
                side="left"
                class="w-72 max-w-[85vw] border-line bg-surface p-0"
            >
                <SheetTitle class="sr-only">Navigasi admin</SheetTitle>
                <SheetDescription class="sr-only">
                    Pintasan menuju seluruh halaman pengelolaan toko.
                </SheetDescription>
                <AdminSidebar @navigate="sidebarOpen = false" />
            </SheetContent>
        </Sheet>

        <div class="flex min-h-screen min-w-0 flex-col lg:pl-72">
            <AdminHeader @toggle-sidebar="sidebarOpen = true" />

            <main
                id="admin-main"
                class="mx-auto w-full max-w-[1400px] flex-1 px-4 py-6 sm:px-6 lg:px-8"
            >
                <slot />
            </main>

            <AdminFooter />
        </div>
    </div>
</template>
