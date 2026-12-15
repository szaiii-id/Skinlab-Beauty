import type { AdminCustomerRow, AdminSummaryUser } from '@/lib/admin-types';
import type { Paginator } from '@/lib/catalog-types';
import { router } from '@inertiajs/vue3';
import axios from 'axios';
import {
    Bed,
    Crown,
    ShieldAlert,
    ShoppingBag,
    TrendingUp,
} from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { computed, ref, watch, type Component } from 'vue';

/**
 * All state and actions for the admin customers page
 * (pages/Admin/Customers/Index.vue): search/filter sync,
 * bulk selection, ban-request submission, unban, and the
 * gift-voucher modal trigger. Extracted verbatim from the
 * page component; `getUsers` reads the current Inertia prop.
 */
export function useAdminCustomers(
    getUsers: () => Paginator<AdminCustomerRow>,
    filters: { search?: string | null; filter?: string | null },
    currentAdmin: AdminSummaryUser,
) {
    const search = ref(filters.search || '');
    const filter = ref(filters.filter ?? 'all');

    const selectedUsers = ref<Set<number>>(new Set());
    const isSelectAllPage = ref(false);
    const searchDebounce = ref<number | undefined>(undefined);

    // Gift Modal State (Boolean only, logic is in component)
    const showGiftModal = ref(false);

    // Ban & Unban State
    const showBanModal = ref(false);
    const isSubmittingBan = ref(false);
    const isSubmittingUnban = ref(false);
    const banReason = ref('return_abuse');
    const banDescription = ref('');
    const banEvidence = ref('');

    // Computed Filters
    const filterInfo = computed(() => {
        const infos: Record<
            string,
            { label: string; icon: Component; desc: string }
        > = {
            all: {
                label: 'All Customers',
                icon: TrendingUp,
                desc: 'Active customers sorted by last activity',
            },
            sleeping_beauty: {
                label: 'Sleeping Beauty',
                icon: Bed,
                desc: 'No order in 90+ days',
            },
            loyal_queen: {
                label: 'Loyal Queen',
                icon: Crown,
                desc: 'Spent ≥ 2M OR 5+ orders',
            },
            first_time_buyers: {
                label: 'First Time Buyers',
                icon: ShoppingBag,
                desc: 'First purchase within 30 days',
            },
            banned: {
                label: 'Banned Users',
                icon: ShieldAlert,
                desc: 'Users blocked from access',
            },
        };
        return infos[filter.value] || infos.all;
    });

    const isSuperAdmin = computed(() => {
        return (
            currentAdmin?.is_super_admin ||
            currentAdmin?.role === 'super_admin' ||
            false
        );
    });

    const adminRole = computed(() => currentAdmin?.role || 'marketing');

    const canRequestBan = computed(
        () => currentAdmin?.can_request_ban || currentAdmin?.is_active || true,
    );

    // Formatter

    const formatDate = (dateString?: string | null) => {
        if (!dateString) return 'Never';
        const date = new Date(dateString);
        const now = new Date();
        const diffDays = Math.floor(
            (now.getTime() - date.getTime()) / (1000 * 60 * 60 * 24),
        );
        if (diffDays === 0) return 'Today';
        if (diffDays === 1) return 'Yesterday';
        if (diffDays < 7) return `${diffDays} days ago`;
        if (diffDays < 30) return `${Math.floor(diffDays / 7)} weeks ago`;
        return date.toLocaleDateString('en-GB', {
            day: 'numeric',
            month: 'short',
            year: 'numeric',
        });
    };

    // Watchers
    watch([search, filter], () => {
        clearTimeout(searchDebounce.value);
        searchDebounce.value = setTimeout(() => {
            router.get(
                route('admin.customers.index'),
                { search: search.value, filter: filter.value },
                {
                    preserveState: true,
                    replace: true,
                    onBefore: () => {
                        selectedUsers.value.clear();
                        isSelectAllPage.value = false;
                    },
                },
            );
        }, 300);
    });

    // Selection Logic
    const toggleSelectUser = (id: number) => {
        if (selectedUsers.value.has(id)) selectedUsers.value.delete(id);
        else selectedUsers.value.add(id);
        updateSelectAllState();
    };

    const toggleSelectAllPage = () => {
        if (isSelectAllPage.value) selectedUsers.value.clear();
        else getUsers().data.forEach((u) => selectedUsers.value.add(u.id));
        isSelectAllPage.value = !isSelectAllPage.value;
    };

    const updateSelectAllState = () => {
        if (getUsers().data.length === 0) {
            isSelectAllPage.value = false;
            return;
        }
        isSelectAllPage.value = getUsers().data.every((u) =>
            selectedUsers.value.has(u.id),
        );
    };

    // ============ BAN LOGIC ============
    const openBanModal = () => {
        if (selectedUsers.value.size === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'No Users Selected',
                text: 'Please select at least one user.',
            });
            return;
        }
        banReason.value = 'return_abuse';
        banDescription.value = '';
        banEvidence.value = '';
        showBanModal.value = true;
    };

    const submitBanRequest = async () => {
        if (
            !banDescription.value.trim() ||
            banDescription.value.trim().length < 5
        ) {
            Swal.fire({
                icon: 'warning',
                title: 'Description Required',
                text: 'Please provide a valid description (min 5 chars).',
            });
            return;
        }

        const actionText = isSuperAdmin.value ? 'Ban' : 'Request Ban for';
        const confirmResult = await Swal.fire({
            title: `${actionText} ${selectedUsers.value.size} Users?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: isSuperAdmin.value
                ? 'Yes, Ban Them!'
                : 'Yes, Submit Request',
        });

        if (confirmResult.isConfirmed) {
            isSubmittingBan.value = true;
            try {
                const response = await axios.post(
                    route('admin.customers.request-ban'),
                    {
                        user_ids: Array.from(selectedUsers.value),
                        reason: banReason.value,
                        description: banDescription.value.trim(),
                        evidence_notes: banEvidence.value.trim() || null,
                    },
                );

                if (response.data.success) {
                    showBanModal.value = false;
                    selectedUsers.value.clear();
                    isSelectAllPage.value = false;
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.data.message,
                        confirmButtonColor: '#10b981',
                    });
                    router.reload({ only: ['users'] });
                }
            } catch (error) {
                let errorMsg = 'Something went wrong';
                const axiosError = error as {
                    response?: { data?: { message?: string } };
                };
                if (axiosError.response?.data?.message)
                    errorMsg = axiosError.response.data.message;
                Swal.fire({ icon: 'error', title: 'Failed', text: errorMsg });
            } finally {
                isSubmittingBan.value = false;
            }
        }
    };

    // ============ UNBAN LOGIC ============
    const submitUnban = async () => {
        if (selectedUsers.value.size === 0) return;

        const result = await Swal.fire({
            title: `Reactivate ${selectedUsers.value.size} Users?`,
            text: 'These users will be able to login and order again.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Reactivate!',
        });

        if (result.isConfirmed) {
            isSubmittingUnban.value = true;
            try {
                router.post(
                    route('admin.customers.unban'),
                    {
                        user_ids: Array.from(selectedUsers.value),
                    },
                    {
                        onSuccess: () => {
                            selectedUsers.value.clear();
                            isSelectAllPage.value = false;
                            Swal.fire(
                                'Reactivated!',
                                'Users have been unbanned.',
                                'success',
                            );
                        },
                        onError: (err) => {
                            Swal.fire(
                                'Error',
                                err.message || 'Failed to unban users.',
                                'error',
                            );
                        },
                        onFinish: () => (isSubmittingUnban.value = false),
                    },
                );
            } catch {
                isSubmittingUnban.value = false;
            }
        }
    };

    // ============ GIFT LOGIC (Using Component) ============
    const openGiftModal = () => {
        if (selectedUsers.value.size === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'No Users Selected',
                text: 'Please select users.',
            });
            return;
        }
        showGiftModal.value = true;
    };

    return {
        search,
        filter,
        selectedUsers,
        isSelectAllPage,
        showGiftModal,
        showBanModal,
        isSubmittingBan,
        isSubmittingUnban,
        banReason,
        banDescription,
        banEvidence,
        filterInfo,
        isSuperAdmin,
        adminRole,
        canRequestBan,
        formatDate,
        toggleSelectUser,
        toggleSelectAllPage,
        openBanModal,
        submitBanRequest,
        submitUnban,
        openGiftModal,
    };
}
