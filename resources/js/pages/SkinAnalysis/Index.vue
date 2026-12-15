<script setup lang="ts">
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import type { CatalogProduct } from '@/lib/catalog-types';
import type { SkinProfileRow } from '@/lib/skin-types';
import { Head } from '@inertiajs/vue3';
import { ChevronRight, ScanFace, Sparkles } from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { ref } from 'vue';

// Components
import SkinQuiz from '@/components/skin/SkinQuiz.vue';
import SkinResult from '@/components/skin/SkinResult.vue';

defineOptions({ layout: DashboardLayout });

const props = withDefaults(
    defineProps<{
        existingProfile?: SkinProfileRow | null;
        recommendedProducts?: CatalogProduct[];
    }>(),
    { existingProfile: null, recommendedProducts: () => [] },
);

// State
const mode = ref(props.existingProfile ? 'result' : 'welcome');

// Actions
const startQuiz = () => {
    mode.value = 'quiz';
};

const handleCompletion = () => {
    mode.value = 'result';
};

// Retake with Beautiful Popup
const retakeTest = () => {
    Swal.fire({
        title: '<span class="text-gray-900 font-bold text-xl">Retake Analysis?</span>',
        html: '<p class="text-gray-600 text-sm">Your previous skin profile data will be <b>overwritten</b>.</p>',
        icon: 'question',
        iconColor: '#e11d48', // Rose-600
        showCancelButton: true,
        confirmButtonText: 'Yes, Start Over',
        cancelButtonText: 'Cancel',
        buttonsStyling: false,
        customClass: {
            popup: 'rounded-2xl border border-rose-100 shadow-2xl p-6',
            confirmButton:
                'bg-gradient-to-r from-rose-500 to-pink-600 text-white font-bold py-3 px-6 rounded-xl hover:shadow-lg hover:scale-105 transition-all duration-200 mx-2',
            cancelButton:
                'bg-white text-gray-500 font-medium py-3 px-6 rounded-xl border border-gray-200 hover:bg-gray-50 hover:text-gray-700 transition-colors duration-200 mx-2',
        },
    }).then((result) => {
        if (result.isConfirmed) {
            mode.value = 'quiz';
        }
    });
};
</script>

<template>
    <Head title="Skin Analysis" />

    <div
        class="min-h-screen bg-gradient-to-br from-rose-50 to-pink-50 py-6 pb-24 sm:py-8 sm:pb-8"
    >
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="mb-6 text-center sm:mb-8 sm:text-left">
                <h1
                    class="mb-1 flex items-center justify-center gap-2 text-2xl font-light text-gray-900 sm:mb-2 sm:justify-start sm:text-3xl"
                >
                    Skin Analysis
                    <Sparkles class="h-5 w-5 text-rose-400 sm:hidden" />
                </h1>
                <p class="text-sm text-gray-600 sm:text-base">
                    Discover your skin type and get personalized product
                    recommendations.
                </p>
            </div>

            <div v-if="mode === 'welcome'">
                <div
                    class="animate-fade-in block flex min-h-[50vh] flex-col items-center justify-center rounded-[2rem] border border-gray-100 bg-white p-8 text-center shadow-sm sm:hidden"
                >
                    <div class="relative mb-6">
                        <div
                            class="absolute inset-0 rounded-full bg-rose-200 opacity-30 blur-xl"
                        ></div>
                        <div
                            class="relative inline-flex h-20 w-20 items-center justify-center rounded-full border border-rose-100 bg-gradient-to-br from-rose-50 to-white shadow-sm"
                        >
                            <ScanFace class="h-10 w-10 text-rose-500" />
                        </div>
                    </div>

                    <h3 class="mb-2 text-xl font-bold text-gray-900">
                        No Skin Profile
                    </h3>
                    <p
                        class="mx-auto mb-8 max-w-xs text-sm leading-relaxed text-gray-500"
                    >
                        You haven't analyzed your skin yet. It only takes
                        <span class="font-bold text-rose-500">2 minutes</span>
                        to find your perfect match.
                    </p>

                    <button
                        @click="startQuiz"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-rose-500 to-pink-600 py-3.5 font-bold text-white transition-all duration-300 hover:shadow-lg hover:shadow-rose-200 active:scale-95"
                    >
                        Start Analysis <ChevronRight class="h-4 w-4" />
                    </button>
                </div>

                <div
                    class="animate-fade-in hidden rounded-2xl border border-gray-100 bg-white p-12 text-center shadow sm:block"
                >
                    <div
                        class="mb-6 inline-flex h-24 w-24 items-center justify-center rounded-full bg-rose-50"
                    >
                        <ScanFace class="h-12 w-12 text-rose-500" />
                    </div>
                    <h3 class="mb-2 text-xl font-semibold text-gray-900">
                        No Skin Profile Yet
                    </h3>
                    <p class="mx-auto mb-8 max-w-lg text-gray-600">
                        You haven't analyzed your skin yet. It only takes 2
                        minutes.
                    </p>
                    <button
                        @click="startQuiz"
                        class="inline-flex items-center rounded-lg bg-rose-600 px-6 py-3 font-semibold text-white shadow-lg shadow-rose-200 transition-colors hover:bg-rose-700"
                    >
                        Start Analysis <ChevronRight class="ml-2 h-4 w-4" />
                    </button>
                </div>
            </div>

            <div v-else-if="mode === 'quiz'" class="animate-fade-in">
                <SkinQuiz @completed="handleCompletion" />
            </div>

            <div v-else-if="mode === 'result'" class="animate-fade-in">
                <SkinResult
                    :profile="existingProfile"
                    :products="recommendedProducts"
                    @retake="retakeTest"
                />
            </div>
        </div>
    </div>
</template>

<style scoped>
.animate-fade-in {
    animation: fadeIn 0.4s ease-out;
}
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
