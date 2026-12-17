import { router } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { ref } from 'vue';

/**
 * Approve/reject submission for an admin return request:
 * SweetAlert dialogs (restock checkbox + note on approve,
 * required reason on reject) driving the returns update
 * endpoint. Extracted verbatim from
 * pages/Admin/Returns/Show.vue.
 */
export function useReturnRequestAction(getReturnId: () => number | undefined) {
    const isProcessing = ref(false);
    // Action Handler (Approve/Reject) with Manual Restock Checkbox
    const handleAction = (action: string) => {
        const isApprove = action === 'approve';

        // HTML for Approve (With Restock Checkbox)
        const approveHtml = `
            <div class="text-left">
                <p class="mb-4 text-sm text-gray-600">
                    Periksa hasil inspeksi gudang.
                </p>
            
                <div class="flex items-center gap-3 mb-4 p-3 bg-gray-50 rounded-lg border border-gray-200 hover:border-emerald-300 transition-colors">
                    <input type="checkbox" id="swal-restock" class="w-5 h-5 text-emerald-600 rounded focus:ring-emerald-500 border-gray-300 cursor-pointer">
                    <label for="swal-restock" class="text-sm font-bold text-gray-800 cursor-pointer select-none flex-1">
                        Kembalikan ke Stok?
                        <span class="block text-xs font-normal text-gray-500 mt-0.5">Centang HANYA jika barang dalam kondisi baik & dapat dijual kembali.</span>
                    </label>
                </div>

                <label class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1 block">Catatan Admin (Opsional)</label>
                <textarea id="swal-note" class="w-full border-gray-300 rounded-lg text-sm focus:ring-emerald-500 focus:border-emerald-500 p-2.5" rows="2" placeholder="cth. Barang tersegel, kondisi baik…"></textarea>
            </div>
        `;

        // HTML for Reject
        const rejectHtml = `
            <div class="text-left">
                <p class="mb-3 text-sm text-red-600 font-medium bg-red-50 p-2 rounded">
                    Tindakan ini akan menolak pengembalian dana/penukaran dan menyelesaikan pesanan.
                </p>
                <label class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1 block">Alasan Penolakan (Wajib)</label>
                <textarea id="swal-note" class="w-full border-gray-300 rounded-lg text-sm focus:ring-red-500 focus:border-red-500 p-2.5" rows="3" placeholder="Jelaskan alasannya (cth. tidak ada bukti video)…"></textarea>
            </div>
        `;

        Swal.fire({
            title: isApprove
                ? 'Setujui Permintaan Pengembalian'
                : 'Tolak Permintaan Pengembalian',
            html: isApprove ? approveHtml : rejectHtml,
            icon: isApprove ? 'question' : 'warning',
            showCancelButton: true,
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-2xl',
                confirmButton:
                    'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                cancelButton:
                    'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
            },
            confirmButtonText: isApprove
                ? 'Konfirmasi Persetujuan'
                : 'Konfirmasi Penolakan',
            reverseButtons: true,
            focusConfirm: false,
            preConfirm: () => {
                const note =
                    (
                        document.getElementById(
                            'swal-note',
                        ) as HTMLTextAreaElement | null
                    )?.value ?? '';

                // Validate Note for Rejection
                if (!isApprove && !note) {
                    Swal.showValidationMessage('Tulis alasan penolakan.');
                    return false;
                }

                return {
                    note: note,
                    restock:
                        (
                            document.getElementById(
                                'swal-restock',
                            ) as HTMLInputElement | null
                        )?.checked ?? false,
                };
            },
        }).then((result) => {
            if (result.isConfirmed) {
                const data = result.value;
                isProcessing.value = true;

                router.put(
                    route('admin.returns.update', getReturnId()),
                    {
                        action: action,
                        admin_note: data.note,
                        restock: data.restock, // Send checkbox status
                    },
                    {
                        onFinish: () => (isProcessing.value = false),
                    },
                );
            }
        });
    };

    return {
        isProcessing,
        handleAction,
    };
}
