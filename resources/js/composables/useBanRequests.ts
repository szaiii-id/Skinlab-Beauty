import type { BanRequestRow } from '@/lib/admin-types';
import { router } from '@inertiajs/vue3';
import axios from 'axios';
import { CheckCircle2, Clock, XCircle } from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { ref } from 'vue';

/**
 * All state and actions for the admin ban-requests page
 * (pages/Admin/BanRequests/Index.vue): status tabs, detail
 * modal, approve, and reject-with-reason flows.
 * Extracted verbatim from the page component.
 */
export function useBanRequests(initialStatus?: string | null) {
    const activeTab = ref(initialStatus || 'pending');
    const showRejectModal = ref(false);
    const showDetailModal = ref(false);
    const selectedRequest = ref<BanRequestRow | null>(null);
    const rejectReason = ref('');
    const isProcessing = ref(false);

    // Formatters
    const formatDate = (dateString?: string | null) => {
        if (!dateString) return '-';
        return new Date(dateString).toLocaleDateString('en-GB', {
            day: 'numeric',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
        });
    };

    const getReasonLabel = (reason?: string | null) => {
        if (!reason) return '-';
        const labels: Record<string, string> = {
            return_abuse: 'Return Abuse',
            fraud: 'Fraud / Scam',
            toxic_behavior: 'Toxic Behavior',
            payment_issue: 'Payment Issue',
            policy_violation: 'Policy Violation',
            other: 'Other',
        };
        return labels[reason] || reason;
    };

    // Filter Logic
    const tabs = [
        { id: 'pending', label: 'Menunggu Tinjauan', icon: Clock },
        { id: 'approved', label: 'Disetujui (Diblokir)', icon: CheckCircle2 },
        { id: 'rejected', label: 'Ditolak', icon: XCircle },
    ];

    const changeTab = (tabId: string) => {
        activeTab.value = tabId;
        router.get(
            route('admin.ban-requests.index'),
            { status: tabId },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            },
        );
    };

    // Actions
    const openDetail = (req: BanRequestRow) => {
        selectedRequest.value = req;
        showDetailModal.value = true;
    };

    // --- FUNGSI APPROVE ---
    const approveRequest = async (req: BanRequestRow) => {
        const result = await Swal.fire({
            title: 'Setujui & blokir pengguna?',
            html: `
                <div class="text-left">
                    <p class="text-gray-900 font-medium mb-2">Kamu akan memblokir <strong>${req.user?.name}</strong>.</p>
                    <p class="text-sm text-red-600 font-bold bg-red-50 p-2 rounded border border-red-100">
                        Pengguna ini akan langsung diblokir.
                    </p>
                </div>
            `,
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
            confirmButtonText: 'Ya, blokir pengguna',
        });

        if (result.isConfirmed) {
            isProcessing.value = true;
            try {
                await axios.post(route('admin.ban-requests.approve', req.id));
                showDetailModal.value = false;

                Swal.fire({
                    title: 'Terblokir',
                    text: 'Pengguna berhasil diblokir.',
                    icon: 'success',
                });

                router.reload({ only: ['requests'] });
            } catch (error) {
                console.error(error);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Persetujuan blokir gagal. Coba lagi sebentar.',
                    confirmButtonText: 'Mengerti',
                });
            } finally {
                isProcessing.value = false;
            }
        }
    };

    // --- FUNGSI REJECT ---
    const openRejectModal = (req: BanRequestRow) => {
        selectedRequest.value = req;
        rejectReason.value = '';
        showRejectModal.value = true;
    };

    const submitReject = async () => {
        if (!rejectReason.value.trim() || !selectedRequest.value) return;

        isProcessing.value = true;
        try {
            await axios.post(
                route('admin.ban-requests.reject', selectedRequest.value.id),
                {
                    notes: rejectReason.value,
                },
            );
            showRejectModal.value = false;
            showDetailModal.value = false;
            Swal.fire({
                icon: 'success',
                title: 'Ditolak',
                text: 'Permintaan blokir ditolak.',
                confirmButtonText: 'Mengerti',
            });
            router.reload({ only: ['requests'] });
        } catch (error) {
            console.error(error);
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: 'Penolakan permintaan gagal. Coba lagi sebentar.',
                confirmButtonText: 'Mengerti',
            });
        } finally {
            isProcessing.value = false;
        }
    };

    return {
        activeTab,
        showRejectModal,
        showDetailModal,
        selectedRequest,
        rejectReason,
        isProcessing,
        formatDate,
        getReasonLabel,
        tabs,
        changeTab,
        openDetail,
        approveRequest,
        openRejectModal,
        submitReject,
    };
}
