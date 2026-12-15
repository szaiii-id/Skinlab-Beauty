<script setup lang="ts">
import AppearanceTabs from '@/components/AppearanceTabs.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: SettingsLayout });
</script>

<template>
    <Head title="Tampilan" />

    <div class="space-y-6">
        <header>
            <h2 class="text-lg font-semibold text-foreground">Tampilan</h2>
            <p class="mt-1 max-w-prose text-sm text-muted-foreground">
                Pilih tema yang paling nyaman untuk mata Anda. Pengaturan ini
                berlaku di perangkat ini saja.
            </p>
        </header>

        <AppearanceTabs />
    </div>
</template>
