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
                title: 'Missing Evidence',
                text: 'Please upload a photo or video proof.',
                confirmButtonColor: '#ea580c',
            });
            return;
        }

        // 2. Validate Order ID
        const orderId = getOrderId();
        if (!orderId) {
            Swal.fire(
                'Error',
                'Order data is missing. Please refresh.',
                'error',
            );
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
                    title: 'Request Submitted',
                    text: 'Your return request has been sent for approval.',
                    confirmButtonColor: '#ea580c',
                });
            },
            onError: (errors) => {
                console.error('Validation Errors:', errors);
                const firstError = Object.values(errors)[0];
                Swal.fire({
                    icon: 'error',
                    title: 'Submission Failed',
                    text: firstError || 'Please check your input.',
                    confirmButtonColor: '#ef4444',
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
