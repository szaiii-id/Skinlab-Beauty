import { router, useForm } from '@inertiajs/vue3';
import debounce from 'lodash/debounce';
import Swal from 'sweetalert2';
import { ref, watch } from 'vue';

export interface TaxonomyCrudMessages {
    updated: string;
    created: string;
    deleteTitle: string;
    deleteText: string;
    deleted: string;
}

export interface TaxonomyCrudRoutes {
    index: string;
    store: string;
    update: string;
    destroy: string;
}

/**
 * Shared CRUD behavior for the admin taxonomy pages
 * (Categories and Brands): debounced search sync, the
 * create/edit name modal, and confirmed deletion.
 * Page templates differ (columns/labels) and stay in their
 * page components; only behavior is shared here.
 */
export function useTaxonomyCrud(
    routes: TaxonomyCrudRoutes,
    messages: TaxonomyCrudMessages,
    initialSearch?: string | null,
) {
    const search = ref(initialSearch || '');
    const showModal = ref(false);
    const isEditing = ref(false);

    const form = useForm<{
        id: number | null;
        name: string;
    }>({
        id: null,
        name: '',
    });

    // --- SEARCH LOGIC ---
    watch(
        search,
        debounce((value: string) => {
            router.get(
                route(routes.index),
                { search: value },
                {
                    preserveState: true,
                    replace: true,
                },
            );
        }, 300),
    );

    // --- MODAL LOGIC ---
    const openCreateModal = () => {
        isEditing.value = false;
        form.reset();
        form.clearErrors();
        showModal.value = true;
    };

    const openEditModal = (item: { id: number; name: string }) => {
        isEditing.value = true;
        form.reset();
        form.clearErrors();
        form.id = item.id;
        form.name = item.name;
        showModal.value = true;
    };

    const closeModal = () => {
        showModal.value = false;
        form.reset();
    };

    const submit = () => {
        if (isEditing.value) {
            form.put(route(routes.update, form.id ?? ''), {
                onSuccess: () => {
                    closeModal();
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated!',
                        text: messages.updated,
                        timer: 1500,
                        showConfirmButton: false,
                        confirmButtonColor: '#4c7a5b',
                    });
                },
            });
        } else {
            form.post(route(routes.store), {
                onSuccess: () => {
                    closeModal();
                    Swal.fire({
                        icon: 'success',
                        title: 'Created!',
                        text: messages.created,
                        timer: 1500,
                        showConfirmButton: false,
                        confirmButtonColor: '#4c7a5b',
                    });
                },
            });
        }
    };

    // --- DELETE LOGIC (SWEETALERT2) ---
    const deleteItem = (id: number) => {
        Swal.fire({
            title: messages.deleteTitle,
            text: messages.deleteText,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4c7a5b',
            cancelButtonColor: '#9ca3af',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            reverseButtons: true,
            background: '#ffffff',
            customClass: {
                popup: 'rounded-2xl font-sans',
                confirmButton:
                    'px-5 py-2.5 rounded-xl font-bold shadow-lg shadow-brand-100',
                cancelButton:
                    'px-5 py-2.5 rounded-xl font-bold hover:bg-gray-100',
            },
        }).then((result) => {
            if (result.isConfirmed) {
                router.delete(route(routes.destroy, id), {
                    onSuccess: () => {
                        Swal.fire({
                            title: 'Deleted!',
                            text: messages.deleted,
                            icon: 'success',
                            confirmButtonColor: '#4c7a5b',
                            customClass: { popup: 'rounded-2xl font-sans' },
                        });
                    },
                });
            }
        });
    };

    return {
        search,
        showModal,
        isEditing,
        form,
        openCreateModal,
        openEditModal,
        closeModal,
        submit,
        deleteItem,
    };
}
