import { useForm, usePage, type InertiaForm } from '@inertiajs/vue3';
import { ref } from 'vue';

export interface ProfileInfoFormData {
    name: string;
    email: string;
}

export interface PasswordFormData {
    current_password: string;
    password: string;
    password_confirmation: string;
}

export interface DeleteAccountFormData {
    password: string;
}

export type ProfileInfoForm = InertiaForm<ProfileInfoFormData>;
export type PasswordForm = InertiaForm<PasswordFormData>;
export type DeleteAccountForm = InertiaForm<DeleteAccountFormData>;

/**
 * All forms and actions for the customer profile settings
 * page (pages/settings/Profile.vue): profile info update,
 * password change, and the delete-account confirmation flow.
 * Extracted verbatim from the page component.
 */
export function useProfileSettings() {
    const user = usePage().props.auth.user;

    // --- FORM 1: UPDATE PROFILE INFO ---
    const formInfo = useForm({
        name: user.name,
        email: user.email,
    });

    const updateProfileInformation = () => {
        formInfo.patch(route('profile.update'), {
            preserveScroll: true,
        });
    };

    // --- FORM 2: UPDATE PASSWORD ---
    const formPassword = useForm({
        current_password: '',
        password: '',
        password_confirmation: '',
    });

    const updatePassword = () => {
        formPassword.put(route('user-password.update'), {
            preserveScroll: true,
            onSuccess: () => formPassword.reset(),
            onError: () => {
                if (formPassword.errors.password) {
                    formPassword.reset('password', 'password_confirmation');
                }
                if (formPassword.errors.current_password) {
                    formPassword.reset('current_password');
                }
            },
        });
    };

    // --- FORM 3: DELETE ACCOUNT ---
    const confirmingUserDeletion = ref(false);
    const passwordInput = ref<HTMLInputElement | null>(null);
    const formDelete = useForm({ password: '' });

    const confirmUserDeletion = () => {
        confirmingUserDeletion.value = true;
        setTimeout(() => {
            if (passwordInput.value) passwordInput.value.focus();
        }, 250);
    };

    const deleteUser = () => {
        formDelete.delete(route('profile.destroy'), {
            preserveScroll: true,
            onSuccess: () => closeModal(),
            onError: () => passwordInput.value?.focus(),
        });
    };

    const closeModal = () => {
        confirmingUserDeletion.value = false;
        formDelete.reset();
    };

    return {
        user,
        formInfo,
        updateProfileInformation,
        formPassword,
        updatePassword,
        confirmingUserDeletion,
        passwordInput,
        formDelete,
        confirmUserDeletion,
        deleteUser,
        closeModal,
    };
}
