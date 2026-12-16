<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';
import { ArrowUp } from 'lucide-vue-next';

const isVisible = ref(false);

const checkScroll = () => {
    isVisible.value = window.scrollY > 300;
};

const scrollToTop = () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
};

onMounted(() => {
    window.addEventListener('scroll', checkScroll);
});

onUnmounted(() => {
    window.removeEventListener('scroll', checkScroll);
});
</script>

<template>
    <Transition name="fade">
        <button
            v-if="isVisible"
            @click="scrollToTop"
            aria-label="Scroll to top"
            class="/* --- POSISI --- */ /* Mobile: Lebih tinggi (biar gak ketutup Bottom Nav) */ /* Desktop: Posisi standar di pojok bawah */ /* --- UKURAN --- */ /* Mobile: Padding agak kecil */ /* Desktop: Padding normal */ /* --- STYLE --- */ /* --- INTERAKSI --- */ fixed right-4 bottom-20 z-40 rounded-full border border-white/20 bg-brand-600/90 p-2.5 text-white shadow-lg shadow-brand-200/50 backdrop-blur-sm transition-all duration-300 hover:-translate-y-1 hover:bg-brand-700 hover:shadow-xl focus:ring-2 focus:ring-brand-400 focus:ring-offset-2 focus:outline-none md:right-8 md:bottom-8 md:p-3"
        >
            <ArrowUp class="h-5 w-5 md:h-6 md:w-6" stroke-width="2.5" />
        </button>
    </Transition>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
    transform: translateY(20px); /* Efek muncul dari bawah */
}
</style>
