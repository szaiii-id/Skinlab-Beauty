import type { Paginator } from '@/lib/catalog-types';
import type { SkinProfileRow } from '@/lib/skin-types';
import { router } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { ref, watch } from 'vue';

/**
 * Search/filter state, bulk selection, AI bulk-recommend,
 * and gift-modal state for the admin skin-analysis list page
 * (pages/Admin/SkinAnalysis/Index.vue).
 * Extracted verbatim from the page component; `getProfiles`
 * reads the current Inertia profiles prop.
 */
export function useAdminSkinAnalysisList(
    getProfiles: () => Paginator<SkinProfileRow>,
    filters: { search?: string | null; type?: string | null },
) {
    // State
    const search = ref(filters.search || '');
    const typeFilter = ref(filters.type || 'all');
    const searchDebounce = ref<number | undefined>(undefined);

    // Bulk Action State
    const selectedIds = ref<Set<number>>(new Set()); // We use Set for efficient toggling
    const isProcessingBulk = ref(false);
    const showGiftModal = ref(false);

    // Watchers for Search & Filter
    watch([search, typeFilter], () => {
        clearTimeout(searchDebounce.value);
        searchDebounce.value = setTimeout(() => {
            router.get(
                route('admin.skin-analysis.index'),
                {
                    search: search.value,
                    type: typeFilter.value,
                },
                {
                    preserveState: true,
                    replace: true,
                    onBefore: () => selectedIds.value.clear(),
                },
            );
        }, 300);
    });

    // Checkbox Logic
    const toggleSelectAll = () => {
        if (selectedIds.value.size === getProfiles().data.length) {
            selectedIds.value.clear();
        } else {
            getProfiles().data.forEach((p) => selectedIds.value.add(p.id));
        }
    };

    const toggleSelect = (id: number) => {
        if (selectedIds.value.has(id)) selectedIds.value.delete(id);
        else selectedIds.value.add(id);
    };

    // Bulk Recommend Logic (AI Recommendation)
    const submitBulkRecommend = () => {
        Swal.fire({
            title: `Auto-Recommend to ${selectedIds.value.size} Users?`,
            html: `<p class="text-sm text-slate-600">The system will automatically select the <b>Best Product</b> matching each user's Skin Type and send a notification.</p>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Run AI!',
            confirmButtonColor: '#e11d48',
            cancelButtonText: 'Cancel',
        }).then((result) => {
            if (result.isConfirmed) {
                isProcessingBulk.value = true;
                router.post(
                    route('admin.skin-analysis.bulk-recommend'),
                    {
                        ids: Array.from(selectedIds.value), // Convert Set to Array
                    },
                    {
                        onSuccess: () => {
                            selectedIds.value.clear();
                            Swal.fire(
                                'Success!',
                                'Bulk recommendations have been sent.',
                                'success',
                            );
                        },
                        onError: () =>
                            Swal.fire(
                                'Error',
                                'Failed to process request.',
                                'error',
                            ),
                        onFinish: () => (isProcessingBulk.value = false),
                    },
                );
            }
        });
    };

    // Helper: Skin Type Colors
    const getSkinTypeClass = (type?: string | null) => {
        switch (type) {
            case 'Oily Skin':
                return 'bg-amber-50 text-amber-700 border-amber-100 ring-1 ring-amber-500/10';
            case 'Dry Skin':
                return 'bg-sky-50 text-sky-700 border-sky-100 ring-1 ring-sky-500/10';
            case 'Combination Skin':
                return 'bg-violet-50 text-violet-700 border-violet-100 ring-1 ring-violet-500/10';
            case 'Normal Skin':
                return 'bg-emerald-50 text-emerald-700 border-emerald-100 ring-1 ring-emerald-500/10';
            default:
                return 'bg-slate-50 text-slate-600 border-slate-100 ring-1 ring-slate-500/10';
        }
    };

    const formatDate = (date: string) =>
        new Date(date).toLocaleDateString('en-GB', {
            day: 'numeric',
            month: 'short',
            year: 'numeric',
        });

    return {
        search,
        typeFilter,
        selectedIds,
        isProcessingBulk,
        showGiftModal,
        toggleSelectAll,
        toggleSelect,
        submitBulkRecommend,
        getSkinTypeClass,
        formatDate,
    };
}
