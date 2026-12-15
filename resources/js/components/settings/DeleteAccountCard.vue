<script setup lang="ts">
import { Trash2 } from 'lucide-vue-next';

/**
 * Delete-account danger card of the profile settings page.
 * Extracted verbatim from pages/settings/Profile.vue.
 */
defineEmits<{
    confirm: [];
}>();
</script>

<template>
    <div
        class="rounded-2xl border border-red-100 bg-red-50 p-5 sm:p-6 lg:sticky lg:top-8"
    >
        <div class="mb-4 flex items-center gap-3">
            <div class="rounded-lg bg-red-100 p-2 text-red-600">
                <Trash2 class="h-5 w-5" />
            </div>
            <h2 class="text-base font-bold text-red-800 sm:text-lg">
                Delete Account
            </h2>
        </div>

        <p class="mb-6 text-xs leading-relaxed text-red-600/80 sm:text-sm">
            Once your account is deleted, all of its resources and data will be
            permanently deleted.
        </p>

        <button
            @click="$emit('confirm')"
            class="w-full rounded-xl border border-red-200 bg-white px-4 py-3 text-sm font-bold text-red-600 shadow-sm transition-all hover:bg-red-600 hover:text-white active:scale-95"
        >
            Delete My Account
        </button>
    </div>
</template>
