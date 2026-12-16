<script setup lang="ts">
import type { PromoBannerSlide } from '@/lib/admin-types';
import { Link, usePage } from '@inertiajs/vue3';
import { Autoplay, Navigation, Pagination } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { computed, onMounted } from 'vue';

// Import CSS Swiper
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';

const page = usePage();

const slides = computed<PromoBannerSlide[]>(() => {
    const banners = page.props.promoBanners as
        | PromoBannerSlide[]
        | { data?: PromoBannerSlide[] }
        | undefined;
    if (banners && !Array.isArray(banners) && banners.data) return banners.data;
    if (Array.isArray(banners)) return banners;
    return [];
});

const modules = [Autoplay, Pagination, Navigation];

onMounted(() => {
    // console.log("Data Banner:", slides.value); // Debugging optional
});
</script>

<template>
    <div
        v-if="slides && slides.length > 0"
        class="group relative w-full overflow-hidden rounded-xl shadow-sm md:rounded-2xl md:shadow-md"
    >
        <Swiper
            :key="slides.length"
            :modules="modules"
            :slides-per-view="1"
            :space-between="0"
            :loop="true"
            :autoplay="{
                delay: 5000,
                disableOnInteraction: false,
            }"
            :pagination="{ clickable: true }"
            :navigation="true"
            class="h-full w-full"
        >
            <SwiperSlide
                v-for="(slide, index) in slides"
                :key="slide.id"
                class="relative"
            >
                <Link
                    :href="route('products.promo', slide.id)"
                    class="block h-full w-full"
                >
                    <div
                        class="relative flex min-h-[220px] w-full items-center justify-center overflow-hidden bg-gray-100 sm:min-h-[300px] md:min-h-[400px]"
                    >
                        <img
                            :src="slide.image ?? undefined"
                            :alt="slide.title ?? undefined"
                            :loading="index === 0 ? 'eager' : 'lazy'"
                            decoding="async"
                            class="absolute top-0 left-0 h-full w-full object-cover transition-transform duration-1000 group-hover:scale-105"
                        />

                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"
                        ></div>
                    </div>

                    <div
                        class="absolute inset-0 flex items-end justify-start p-6 pb-10 md:items-center md:justify-center md:p-12"
                    >
                        <div class="w-full max-w-2xl text-left md:text-center">
                            <h2
                                class="mb-1 text-2xl leading-tight font-black text-white drop-shadow-lg sm:text-3xl md:mb-3 md:text-4xl"
                            >
                                {{ slide.title }}
                            </h2>
                            <p
                                class="mb-4 line-clamp-2 text-sm font-medium text-white/90 drop-shadow-md sm:text-base md:mb-6 md:line-clamp-none md:text-xl"
                            >
                                {{ slide.subtitle }}
                            </p>

                            <button
                                class="hidden rounded-full bg-white px-5 py-2 text-xs font-bold tracking-widest text-brand-600 uppercase shadow-lg transition-all hover:scale-105 hover:bg-brand-50 sm:inline-block md:px-8 md:py-3 md:text-sm"
                            >
                                Shop Collection
                            </button>
                        </div>
                    </div>
                </Link>
            </SwiperSlide>
        </Swiper>
    </div>
</template>

<style>
/* Custom Pagination Swiper agar warna Pink */
.swiper-pagination-bullet {
    background: #fff !important;
    opacity: 0.5;
    width: 8px;
    height: 8px;
    transition: all 0.3s;
}
.swiper-pagination-bullet-active {
    background: #f43f5e !important; /* Rose-500 */
    opacity: 1;
    width: 20px;
    border-radius: 4px;
}

/* Navigasi Panah: Hanya muncul saat hover di desktop */
.swiper-button-next,
.swiper-button-prev {
    color: #fff !important;
    background-color: rgba(0, 0, 0, 0.3);
    backdrop-filter: blur(4px);
    border-radius: 50%;
    width: 32px !important;
    height: 32px !important;
    opacity: 0; /* Hidden default */
    transition: opacity 0.3s;
}

/* Muncul saat parent di-hover (Hanya Desktop) */
@media (min-width: 768px) {
    .group:hover .swiper-button-next,
    .group:hover .swiper-button-prev {
        opacity: 1;
    }
}

.swiper-button-next:after,
.swiper-button-prev:after {
    font-size: 14px !important;
    font-weight: bold;
}
</style>
