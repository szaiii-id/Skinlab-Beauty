import { onMounted, ref } from 'vue';

export interface AboutStats {
    products: number;
    customers: number;
    skin_analyses: number;
}

/**
 * Count-up animation and scroll-reveal observer for the public About page.
 *
 * Targets come from the controller (`AboutController`), never from constants,
 * so the page cannot claim numbers the database does not support.
 */
export function useAboutPage(stats: AboutStats) {
    const counters = ref<Record<string, number>>({
        products: 0,
        customers: 0,
        skin_analyses: 0,
    });

    const targetCounters: Record<string, number> = {
        products: Number(stats.products) || 0,
        customers: Number(stats.customers) || 0,
        skin_analyses: Number(stats.skin_analyses) || 0,
    };

    const animateCounters = () => {
        const duration = 1200;
        const steps = 40;
        const stepDuration = duration / steps;

        Object.entries(targetCounters).forEach(([key, target]) => {
            if (target <= 0) {
                counters.value[key] = 0;

                return;
            }

            let current = 0;
            const increment = target / steps;

            const timer = setInterval(() => {
                current += increment;

                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }

                counters.value[key] = Math.floor(current);
            }, stepDuration);
        });
    };

    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px',
    };

    onMounted(() => {
        const prefersReducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)',
        ).matches;

        if (prefersReducedMotion) {
            counters.value = { ...targetCounters };
        } else {
            animateCounters();
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in-up');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        document.querySelectorAll('.animate-on-scroll').forEach((el) => {
            observer.observe(el);
        });
    });

    return {
        counters,
    };
}
