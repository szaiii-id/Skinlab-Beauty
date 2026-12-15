import { useForm, type InertiaForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { computed, ref, watch } from 'vue';

export interface ReviewFormData {
    product_id: number | string;
    order_id: number | string;
    rating: number;
    comment: string;
    image: File | null;
}

export type ReviewForm = InertiaForm<ReviewFormData>;

/**
 * Form state and submission for the customer review modal
 * (components/RiviewModal.vue): reset-on-open initialization,
 * star rating, optional photo evidence, and submit.
 * Extracted verbatim from the modal component. Getter
 * functions keep the watcher reactive to prop changes.
 */
export function useReviewForm(
    getShow: () => boolean | undefined,
    product: () =>
        | { id: number; name: string; image?: string | null }
        | null
        | undefined,
    orderId: () => number | null | undefined,
    onClose: () => void,
) {
    const form = useForm<{
        product_id: number | string;
        order_id: number | string;
        rating: number;
        comment: string;
        image: File | null;
    }>({
        product_id: '',
        order_id: '',
        rating: 0,
        comment: '',
        image: null,
    });

    const imagePreview = ref<string | null>(null);

    // Dynamic Helper Text
    const ratingText = computed(() => {
        const texts = [
            'Tap a Star',
            'Terrible',
            'Bad',
            'Average',
            'Good',
            'Perfect!',
        ];
        return texts[form.rating];
    });

    // Reset form on open
    watch(getShow, (newVal) => {
        const currentProduct = product();
        if (newVal && currentProduct) {
            form.reset();
            form.product_id = currentProduct.id;
            form.order_id = orderId() ?? '';
            form.rating = 0;
            imagePreview.value = null;
        }
    });

    const setRating = (star: number) => (form.rating = star);

    const handleImageUpload = (event: Event) => {
        const file = (event.target as HTMLInputElement).files?.[0];
        if (file) {
            form.image = file;
            imagePreview.value = URL.createObjectURL(file);
        }
    };

    const removeImage = () => {
        form.image = null;
        imagePreview.value = null;
    };

    const submitReview = () => {
        if (form.rating === 0) return;

        form.post(route('reviews.store'), {
            preserveScroll: true,
            forceFormData: true,
            onSuccess: () => {
                onClose();
                Swal.fire({
                    icon: 'success',
                    title: 'Review Submitted',
                    text: 'Thanks for your feedback!',
                    confirmButtonColor: '#e11d48',
                });
            },
        });
    };

    return {
        form,
        imagePreview,
        ratingText,
        setRating,
        handleImageUpload,
        removeImage,
        submitReview,
    };
}
