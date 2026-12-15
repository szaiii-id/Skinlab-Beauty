<script setup lang="ts">
import { X } from 'lucide-vue-next';

/**
 * Full-screen review image lightbox (tap outside to close).
 * Extracted verbatim from pages/Admin/Reviews/Index.vue.
 */
defineProps<{
    show: boolean;
    image: string | null;
}>();

defineEmits<{
    close: [];
}>();
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-[9999] flex animate-in items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm duration-200 fade-in"
        @click="$emit('close')"
    >
        <button
            class="absolute top-6 right-6 z-50 rounded-full bg-white/10 p-2 text-white/70 backdrop-blur-md transition-all hover:bg-white/20 hover:text-white"
            @click="$emit('close')"
        >
            <X class="h-8 w-8" />
        </button>

        <img
            :src="image ?? undefined"
            class="max-h-[85vh] max-w-full animate-in rounded-lg object-contain shadow-2xl duration-300 select-none zoom-in-95"
            @click.stop
        />

        <p
            class="absolute bottom-6 text-xs font-bold tracking-widest text-white/60 uppercase"
        >
            Tap outside to close
        </p>
    </div>
</template>
