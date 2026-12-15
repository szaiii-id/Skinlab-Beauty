import { useForm, usePage, type InertiaForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

/**
 * Registration form state and submission for the auth
 * register page (pages/auth/Register.vue): Inertia form,
 * password visibility toggles, client-side validation
 * mirroring server rules, and submit with scroll-to-top
 * on validation failure.
 * Extracted verbatim from the page component.
 */
export interface RegisterFormData {
    name: string;
    email: string;
    password: string;
    password_confirmation: string;
    terms: boolean;
}

export type RegisterForm = InertiaForm<RegisterFormData>;

export function useRegisterForm() {
    const page = usePage();
    const flashSuccess = computed(
        () => (page.props.flash as { success?: string } | undefined)?.success,
    );

    // 1. Initialize Form
    const form = useForm<RegisterFormData>({
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
        terms: false,
    });

    // 2. Local State
    const showPassword = ref(false);
    const showConfirmPassword = ref(false);

    // [NEW] Client-side Error State
    const clientErrors = ref({
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
        terms: '',
    });

    // 3. Validation Logic (Client Side)
    const validateForm = () => {
        let isValid = true;

        // Reset errors
        clientErrors.value = {
            name: '',
            email: '',
            password: '',
            password_confirmation: '',
            terms: '',
        };

        // Name
        if (!form.name.trim()) {
            clientErrors.value.name = 'Full Name is required.';
            isValid = false;
        }

        // Email
        if (!form.email) {
            clientErrors.value.email = 'Email Address is required.';
            isValid = false;
        } else if (!/^\S+@\S+\.\S+$/.test(form.email)) {
            clientErrors.value.email = 'Please enter a valid email address.';
            isValid = false;
        }

        // Password
        if (!form.password) {
            clientErrors.value.password = 'Password is required.';
            isValid = false;
        } else if (form.password.length < 8) {
            clientErrors.value.password =
                'Password must be at least 8 characters.';
            isValid = false;
        }

        // Confirm Password
        if (!form.password_confirmation) {
            clientErrors.value.password_confirmation =
                'Please confirm your password.';
            isValid = false;
        } else if (form.password !== form.password_confirmation) {
            clientErrors.value.password_confirmation =
                'Passwords do not match.';
            isValid = false;
        }

        // Terms
        if (!form.terms) {
            clientErrors.value.terms =
                'You must agree to the Terms & Policies.';
            isValid = false;
        }

        return isValid;
    };

    // 4. Submit Handler
    const submit = () => {
        // Run client validation first
        if (!validateForm()) {
            window.scrollTo({ top: 0, behavior: 'smooth' });
            return;
        }

        form.post('/register', {
            onSuccess: () => {
                window.location.href = '/email/verify';
            },
            onError: (errors) => {
                console.error('Registration errors:', errors);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            },
            onFinish: () => {
                form.reset('password', 'password_confirmation');
            },
        });
    };

    const togglePasswordVisibility = () => {
        showPassword.value = !showPassword.value;
    };

    const toggleConfirmPasswordVisibility = () => {
        showConfirmPassword.value = !showConfirmPassword.value;
    };

    return {
        flashSuccess,
        form,
        showPassword,
        showConfirmPassword,
        clientErrors,
        submit,
        togglePasswordVisibility,
        toggleConfirmPasswordVisibility,
    };
}
