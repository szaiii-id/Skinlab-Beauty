<script setup lang="ts">
import RegisterFormFields from '@/components/auth/RegisterFormFields.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import {
    useRegisterForm,
    type RegisterFormData,
} from '@/composables/useRegisterForm';
import AuthLayout from '@/layouts/AuthLayout.vue';
import { Head } from '@inertiajs/vue3';
import { AlertTriangle, CheckCircle2 } from 'lucide-vue-next';

const {
    flashSuccess,
    form,
    showPassword,
    showConfirmPassword,
    clientErrors,
    submit,
    togglePasswordVisibility,
    toggleConfirmPasswordVisibility,
} = useRegisterForm();

const setFormField = (
    field: keyof RegisterFormData,
    value: string | number | boolean,
) => {
    (form as unknown as Record<string, unknown>)[field] = value;
};
</script>

<template>
    <AuthLayout
        title="Create an account"
        description="Join our beauty community and discover your perfect skincare routine"
    >
        <Head title="Register" />

        <div
            v-if="flashSuccess"
            class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700 shadow-sm"
        >
            <p class="flex items-center gap-2 font-bold">
                <CheckCircle2 class="h-4 w-4" /> Success
            </p>
            {{ flashSuccess }}
        </div>

        <div
            v-if="Object.keys(form.errors).length > 0"
            class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 shadow-sm"
        >
            <p class="flex items-center gap-2 font-bold">
                <AlertTriangle class="inline h-4 w-4" /> Registration Failed
            </p>
            <p class="mb-2">Please fix the following errors:</p>
            <ul class="ml-1 list-inside list-disc space-y-1 text-xs">
                <li v-for="(error, key) in form.errors" :key="key">
                    {{ error }}
                </li>
            </ul>
        </div>

        <form
            @submit.prevent="submit"
            class="flex w-full flex-col gap-6"
            novalidate
        >
            <RegisterFormFields
                :form="form"
                :client-errors="clientErrors"
                :show-password="showPassword"
                :show-confirm-password="showConfirmPassword"
                @toggle-password="togglePasswordVisibility"
                @toggle-confirm-password="toggleConfirmPasswordVisibility"
                @update-field="setFormField"
            />
            <Button
                type="submit"
                class="mt-2 w-full rounded-xl border-0 bg-brand-600 px-4 py-3 text-base font-medium text-white shadow-lg transition-all duration-300 hover:bg-brand-700 hover:shadow-xl disabled:transform-none disabled:cursor-not-allowed disabled:opacity-70"
                :disabled="form.processing"
                size="lg"
            >
                <Spinner v-if="form.processing" class="mr-2 h-5 w-5" />
                {{ form.processing ? 'Creating Account...' : 'Create Account' }}
            </Button>

            <div
                class="border-t border-brand-100 pt-4 text-center text-sm text-brand-600"
            >
                Already have an account?
                <TextLink
                    href="/login"
                    class="ml-1 font-medium text-brand-500 underline transition-colors duration-200 hover:text-brand-700"
                >
                    Log in here
                </TextLink>
            </div>
        </form>
    </AuthLayout>
</template>
