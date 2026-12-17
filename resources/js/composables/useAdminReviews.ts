import type { AdminReviewRow } from '@/lib/admin-types';
import { router, useForm, type InertiaForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { ref, watch } from 'vue';

export interface AdminReviewReplyFormData {
    reply: string;
}

export type AdminReviewReplyForm = InertiaForm<AdminReviewReplyFormData>;

/**
 * Search/filter state and moderation actions for the admin
 * reviews page (pages/Admin/Reviews/Index.vue): debounced
 * search & rating filter, image lightbox, hide/delete
 * moderation, and the admin reply flow.
 * Extracted verbatim from the page component.
 */
export function useAdminReviews(filters: {
    search?: string | null;
    rating?: string | number | null;
}) {
    // --- State Management ---
    const search = ref(filters.search || '');
    const ratingFilter = ref(filters.rating || 'all');

    // --- Modal State (Reply) ---
    const showReplyModal = ref(false);
    const selectedReview = ref<AdminReviewRow | null>(null);
    const replyForm = useForm({
        reply: '',
    });

    // --- LIGHTBOX STATE (POPUP GAMBAR) ---
    const showLightbox = ref(false);
    const activeImage = ref<string | null>(null);

    const openLightbox = (imageUrl: string) => {
        activeImage.value = imageUrl;
        showLightbox.value = true;
        // Mencegah scroll pada body background saat popup terbuka
        document.body.style.overflow = 'hidden';
    };

    const closeLightbox = () => {
        showLightbox.value = false;
        activeImage.value = null;
        // Mengaktifkan kembali scroll
        document.body.style.overflow = 'auto';
    };

    // --- Search & Filter Watcher ---
    let timeout: ReturnType<typeof setTimeout> | undefined;
    watch([search, ratingFilter], () => {
        clearTimeout(timeout);
        timeout = setTimeout(() => {
            router.get(
                route('admin.reviews.index'),
                {
                    search: search.value,
                    rating: ratingFilter.value,
                },
                { preserveState: true, replace: true },
            );
        }, 300);
    });

    // --- Actions ---

    const toggleHidden = (review: AdminReviewRow) => {
        router.patch(
            route('admin.reviews.toggle', review.id),
            {},
            { preserveScroll: true },
        );
    };

    const deleteReview = (id: number) => {
        Swal.fire({
            title: 'Hapus ulasan?',
            text: 'Tindakan ini permanen. Gunakan Sembunyikan untuk penghapusan sementara.',
            icon: 'warning',
            showCancelButton: true,
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-2xl',
                confirmButton:
                    'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                cancelButton:
                    'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
            },
            confirmButtonText: 'Ya, hapus',
        }).then((result) => {
            if (result.isConfirmed) {
                router.delete(route('admin.reviews.destroy', id));
            }
        });
    };

    // Open Modal & Pre-fill Data
    const openReplyModal = (review: AdminReviewRow) => {
        selectedReview.value = review;
        replyForm.reply = review.admin_reply || '';
        showReplyModal.value = true;
    };

    // Submit Reply Form
    const submitReply = () => {
        if (!replyForm.reply.trim() || !selectedReview.value) return;

        replyForm.post(route('admin.reviews.reply', selectedReview.value.id), {
            preserveScroll: true,
            onSuccess: () => {
                showReplyModal.value = false;
                replyForm.reset();
                Swal.fire({
                    icon: 'success',
                    title: 'Terkirim',
                    text: 'Balasan berhasil dikirim.',
                    timer: 1500,
                    showConfirmButton: false,
                });
            },
        });
    };

    const formatDate = (date: string) =>
        new Date(date).toLocaleDateString('en-GB', {
            day: 'numeric',
            month: 'short',
            year: 'numeric',
        });

    return {
        search,
        ratingFilter,
        showReplyModal,
        selectedReview,
        replyForm,
        showLightbox,
        activeImage,
        openLightbox,
        closeLightbox,
        toggleHidden,
        deleteReview,
        openReplyModal,
        submitReply,
        formatDate,
    };
}
