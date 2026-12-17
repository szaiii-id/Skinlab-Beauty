<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import AuthLayout from '@/layouts/AuthLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Mail } from 'lucide-vue-next';
import { ref } from 'vue';

defineProps<{
    status?: string;
}>();

// 1. Initialize Form
const form = useForm({
    email: '',
});

// [NEW] Client-side Error State
const clientErrors = ref({
    email: '',
});

// 2. Validation Logic
const validateForm = () => {
    let isValid = true;
    clientErrors.value.email = '';

    if (!form.email) {
        clientErrors.value.email = 'Alamat email wajib diisi.';
        isValid = false;
    } else if (!/^\S+@\S+\.\S+$/.test(form.email)) {
        clientErrors.value.email = 'Masukkan alamat email yang valid.';
        isValid = false;
    }

    return isValid;
};

// 3. Submit Handler
const submit = () => {
    // Run client validation first
    if (!validateForm()) {
        return;
    }

    form.post('/forgot-password', {
        onFinish: () => {
            // Optional: You can clear the email or keep it
            // form.reset();
        },
    });
};
</script>

<template>
    <AuthLayout
        title="Lupa kata sandi?"
        description="Tenang saja — masukkan emailmu dan kami kirimkan tautan atur ulang."
    >
        <Head title="Lupa Kata Sandi" />

        <div
            v-if="status"
            class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700 shadow-sm"
        >
            <Mail class="h-5 w-5 shrink-0" />
            <div>
                <p class="font-bold">Email terkirim!</p>
                <p>{{ status }}</p>
            </div>
        </div>

        <form @submit.prevent="submit" class="space-y-6" novalidate>
            <div class="grid gap-2">
                <Label for="email" class="text-base font-medium text-brand-700">
                    Alamat Email
                </Label>
                <Input
                    id="email"
                    type="email"
                    name="email"
                    v-model="form.email"
                    autofocus
                    autocomplete="username"
                    placeholder="name@example.com"
                    class="transition-all duration-200"
                    :class="{
                        'border-red-500 bg-red-50/10 focus:border-red-500 focus:ring-red-500':
                            form.errors.email || clientErrors.email,
                        'border-gray-300 focus:border-brand-500 focus:ring-brand-500':
                            !form.errors.email && !clientErrors.email,
                    }"
                />
                <InputError
                    :message="form.errors.email || clientErrors.email"
                />
            </div>

            <div class="flex items-center justify-center pt-2">
                <Button
                    class="w-full rounded-xl border-0 bg-brand-600 px-4 py-3 font-medium text-white shadow-lg transition-all duration-300 hover:bg-brand-700 hover:shadow-xl disabled:cursor-not-allowed disabled:opacity-70"
                    :disabled="form.processing"
                    type="submit"
                >
                    <Spinner v-if="form.processing" class="mr-2 h-5 w-5" />
                    {{
                        form.processing
                            ? 'Mengirim tautan…'
                            : 'Email Password Reset Link'
                    }}
                </Button>
            </div>

            <div
                class="border-t border-brand-100 pt-4 text-center text-sm text-gray-600"
            >
                Ingat kata sandimu?
                <TextLink
                    href="/login"
                    class="hover:text-brand-800 ml-1 font-bold text-brand-600 hover:underline"
                >
                    Log in
                </TextLink>
            </div>
        </form>
    </AuthLayout>
</template>
