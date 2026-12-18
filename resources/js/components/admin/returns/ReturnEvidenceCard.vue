<script setup lang="ts">
import { Download, ImageIcon, Video } from 'lucide-vue-next';
import { ref } from 'vue';

/**
 * Evidence proof card of the admin return detail page:
 * video or image preview of the customer's uploaded proof
 * with a download-original action.
 * Extracted verbatim from pages/Admin/Returns/Show.vue.
 */
defineProps<{
    evidenceFile: string;
}>();

const imgError = ref(false);

// Detect whether the evidence file is a playable video.
const isVideo = (path?: string | null) => {
    if (!path) return false;
    const ext = (path.split('.').pop() ?? '').toLowerCase();
    return ['mp4', 'mov', 'avi', 'webm'].includes(ext);
};
</script>

<template>
    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
        <h3
            class="mb-4 flex items-center gap-2 text-lg font-bold text-gray-900"
        >
            <ImageIcon
                v-if="!isVideo(evidenceFile)"
                class="h-5 w-5 text-amber-600"
            />
            <Video v-else class="h-5 w-5 text-amber-600" />
            Bukti Retur
        </h3>

        <div
            class="group relative flex min-h-[300px] items-center justify-center overflow-hidden rounded-xl border border-gray-200 bg-gray-50"
        >
            <div v-if="isVideo(evidenceFile)" class="w-full">
                <video controls class="max-h-[500px] w-full rounded-lg">
                    <source
                        :src="`/storage/${evidenceFile}`"
                        type="video/mp4"
                    />
                    Perambanmu tidak mendukung tag video.
                </video>
            </div>

            <div v-else class="w-full p-2">
                <img
                    v-if="!imgError"
                    :src="`/storage/${evidenceFile}`"
                    class="h-auto max-h-[500px] w-full rounded-lg object-contain"
                    alt="Bukti retur dari pelanggan"
                    @error="imgError = true"
                />
                <div
                    v-else
                    class="flex min-h-[280px] flex-col items-center justify-center gap-2 rounded-lg bg-gray-50 p-6 text-center"
                >
                    <ImageIcon class="h-8 w-8 text-gray-300" />
                    <p class="text-sm font-semibold text-gray-500">
                        Gambar bukti tidak tersedia
                    </p>
                    <p class="text-xs text-gray-400">
                        Berkas tidak ditemukan di penyimpanan.
                    </p>
                </div>
            </div>
        </div>

        <div class="mt-4 flex justify-end">
            <a
                :href="`/storage/${evidenceFile}`"
                download
                target="_blank"
                class="inline-flex items-center gap-2 rounded-lg bg-gray-100 px-4 py-2 text-sm font-bold text-gray-700 transition-colors hover:bg-gray-200"
            >
                <Download class="h-4 w-4" /> Unduh Berkas Asli
            </a>
        </div>
    </div>
</template>
