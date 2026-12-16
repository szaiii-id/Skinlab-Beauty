<script setup lang="ts">
import { ChevronDown } from 'lucide-vue-next';
import type { Swiper as SwiperType } from 'swiper';
import 'swiper/css';
import 'swiper/css/effect-fade';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import { EffectFade, Navigation, Pagination } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/vue';

defineProps<{
    images: { src: string; id: string | number }[];
    productName: string;
    isOutOfStock: boolean;
    onSwiper: (swiper: SwiperType) => void;
}>();

defineEmits<{
    back: [];
}>();

const modules = [Pagination, Navigation, EffectFade];
</script>

<template>
    <div class="relative flex h-fit flex-col md:sticky md:top-6 md:w-5/12">
        <button
            @click="$emit('back')"
            class="group mb-6 inline-flex items-center gap-2 self-start text-xs font-bold tracking-widest text-gray-400 uppercase transition-colors duration-300 hover:text-gray-800"
        >
            <span
                class="flex h-8 w-8 items-center justify-center rounded-full border border-gray-100 bg-white shadow-sm transition-all group-hover:border-gray-300"
                ><ChevronDown class="h-4 w-4 rotate-90"
            /></span>
            Back
        </button>

        <div
            class="group relative aspect-square w-full overflow-hidden rounded-3xl border border-gray-100 bg-white shadow-sm"
        >
            <Swiper
                :modules="modules"
                :slides-per-view="1"
                :space-between="0"
                :effect="'fade'"
                :fadeEffect="{ crossFade: true }"
                :pagination="{
                    clickable: true,
                    dynamicBullets: true,
                }"
                :navigation="true"
                :loop="images.length > 1"
                @swiper="onSwiper"
                class="h-full w-full"
            >
                <SwiperSlide v-for="(img, index) in images" :key="index">
                    <div
                        class="relative flex h-full w-full cursor-zoom-in items-center justify-center p-8"
                    >
                        <img
                            :src="img.src"
                            :alt="productName"
                            :loading="index === 0 ? 'eager' : 'lazy'"
                            :fetchpriority="index === 0 ? 'high' : 'auto'"
                            decoding="async"
                            class="h-full w-auto max-w-full object-contain mix-blend-multiply drop-shadow-xl transition-transform duration-700 hover:scale-110"
                            :class="{
                                'opacity-50 grayscale': isOutOfStock,
                            }"
                        />
                        <div
                            v-if="isOutOfStock"
                            class="absolute inset-0 z-20 flex items-center justify-center bg-white/60 backdrop-blur-[2px]"
                        >
                            <span
                                class="rounded-full border border-white/20 bg-gray-900 px-6 py-2.5 text-sm font-black tracking-[0.2em] text-white uppercase shadow-xl"
                                >Sold Out</span
                            >
                        </div>
                    </div>
                </SwiperSlide>
            </Swiper>
        </div>
    </div>
</template>

<style>
.swiper-button-next,
.swiper-button-prev {
    color: #111827 !important;
    background: rgba(255, 255, 255, 0.7);
    width: 44px;
    height: 44px;
    border-radius: 50%;
    backdrop-filter: blur(8px);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.5);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.swiper-button-next:hover,
.swiper-button-prev:hover {
    background: #fff;
    transform: scale(1.1);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    color: #e11d48 !important;
}
.swiper-button-next:after,
.swiper-button-prev:after {
    font-size: 18px !important;
    font-weight: 800;
}
.swiper-pagination-bullet-active {
    background-color: #e11d48 !important;
    transform: scale(1.2);
}
.pb-safe {
    padding-bottom: env(safe-area-inset-bottom, 20px);
}
</style>
