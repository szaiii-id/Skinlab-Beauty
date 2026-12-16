import { useForm, type InertiaForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2';

export interface ReturnOrderFormData {
    reason: string;
    description: string;
    solution: string;
    evidence: File | null;
}

export type ReturnOrderForm = InertiaForm<ReturnOrderFormData>;

/**
 * Form state and submission for the customer return-order
 * modal (components/orders/ReturnOrderModal.vue): evidence
 * requirement validation, order guard, and the forced
 * FormData submit. Extracted verbatim from the modal.
 */
export function useReturnOrderForm(
    getOrderId: () => number | null | undefined,
    onClose: () => void,
    onSuccess: () => void,
) {
    const form = useForm<{
        reason: string;
        description: string;
        solution: string;
        evidence: File | null;
    }>({
        reason: 'Damaged / Not Working',
        description: '',
        solution: 'refund',
        evidence: null,
    });

    const handleFileChange = (event: Event) => {
        const input = event.target as HTMLInputElement | null;
        form.evidence = input?.files?.[0] ?? null;
    };

    const submitReturn = () => {
        // 1. Validate Evidence
        if (!form.evidence) {
            Swal.fire({
                icon: 'warning',
                title: 'Bukti belum diunggah',
                text: 'Unggah foto atau video bukti pengembalian terlebih dahulu.',
                confirmButtonText: 'Mengerti',
                customClass: {
                    confirmButton:
                        'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                    cancelButton:
                        'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                },
            });
            return;
        }

        // 2. Validate Order ID
        const orderId = getOrderId();
        if (!orderId) {
            Swal.fire({
                icon: 'error',
                title: 'Data pesanan tidak ditemukan',
                text: 'Muat ulang halaman ini lalu coba lagi.',
                confirmButtonText: 'Mengerti',
            });
            return;
        }

        // 3. Send Request
        const url = route('orders.return', orderId);

        form.post(url, {
            preserveScroll: true,
            forceFormData: true,
            onSuccess: () => {
                onSuccess();
                onClose();
                form.reset();
                Swal.fire({
                    icon: 'success',
                    title: 'Pengembalian diajukan',
                    text: 'Permintaan pengembalianmu sudah terkirim dan sedang ditinjau tim kami.',
                    confirmButtonText: 'Mengerti',
                    customClass: {
                        confirmButton:
                            'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                        cancelButton:
                            'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                    },
                });
            },
            onError: (errors) => {
                console.error('Validation Errors:', errors);
                const firstError = Object.values(errors)[0];
                Swal.fire({
                    icon: 'error',
                    title: 'Pengajuan gagal',
                    text:
                        firstError || 'Periksa kembali isianmu lalu coba lagi.',
                    confirmButtonText: 'Mengerti',
                    customClass: {
                        confirmButton:
                            'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                        cancelButton:
                            'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                    },
                });
            },
        });
    };

    return {
        form,
        handleFileChange,
        submitReturn,
    };
}
