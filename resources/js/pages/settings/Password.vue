<script setup lang="ts">
import PasswordCard from '@/components/settings/PasswordCard.vue';
import { useProfileSettings } from '@/composables/useProfileSettings';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: SettingsLayout });

const { formPassword, updatePassword } = useProfileSettings();

const setPasswordField = (
    field: 'current_password' | 'password' | 'password_confirmation',
    value: string,
) => {
    formPassword[field] = value;
};
</script>

<template>
    <Head title="Kata Sandi" />

    <div class="space-y-6">
        <header>
            <h2 class="text-lg font-semibold text-foreground">Kata Sandi</h2>
            <p class="mt-1 max-w-prose text-sm text-muted-foreground">
                Pastikan akun Anda menggunakan password yang panjang dan acak
                agar tetap aman.
            </p>
        </header>

        <PasswordCard
            :form="formPassword"
            @submit="updatePassword"
            @update-field="setPasswordField"
        />
    </div>
</template>
