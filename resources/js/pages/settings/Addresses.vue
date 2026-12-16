<script setup lang="ts">
import SettingsLayout from '@/layouts/settings/Layout.vue';
import AddressList from '@/pages/Profile/AddressList.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: SettingsLayout });
</script>

<template>
    <Head title="Alamat" />

    <div class="space-y-6">
        <header>
            <h2 class="text-lg font-semibold text-foreground">Alamat</h2>
            <p class="mt-1 max-w-prose text-sm text-muted-foreground">
                Kelola alamat pengiriman Anda. Pilih titik di peta untuk mengisi
                kode pos secara otomatis.
            </p>
        </header>

        <AddressList />
    </div>
</template>
