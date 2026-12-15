import { onMounted, ref } from 'vue';

/**
 * Animated counters and scroll-reveal observer for the
 * public About page (pages/About.vue).
 * Extracted verbatim from the page component.
 */
export function useAboutPage() {
    // State untuk animasi counter
    const counters = ref<Record<string, number>>({
        products: 0,
        customers: 0,
        years: 0,
    });

    const targetCounters: Record<string, number> = {
        products: 150,
        customers: 10000,
        years: 2,
    };

    // Animasi counter
    const animateCounters = () => {
        const duration = 2000; // 2 detik
        const steps = 60;
        const stepDuration = duration / steps;

        Object.keys(targetCounters).forEach((key) => {
            let current = 0;
            const increment = targetCounters[key] / steps;

            const timer = setInterval(() => {
                current += increment;
                if (current >= targetCounters[key]) {
                    current = targetCounters[key];
                    clearInterval(timer);
                }
                counters.value[key] = Math.floor(current);
            }, stepDuration);
        });
    };

    // Intersection Observer untuk animasi scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px',
    };

    onMounted(() => {
        // Start counter animation
        animateCounters();

        // Setup intersection observer untuk animasi scroll
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in-up');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Observe semua elements dengan class animate-on-scroll
        document.querySelectorAll('.animate-on-scroll').forEach((el) => {
            observer.observe(el);
        });
    });

    return {
        counters,
    };
}
