<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { RegisterForm } from '@/composables/useRegisterForm';

/**
 * Registration form fields: name, email, password (with
 * visibility toggles), confirmation, and terms agreement.
 * Extracted verbatim from pages/auth/Register.vue; the
 * submit button and login link stay in the page shell.
 */
defineProps<{
    form: RegisterForm;
    clientErrors: {
        name: string;
        email: string;
        password: string;
        password_confirmation: string;
        terms: string;
    };
    showPassword: boolean;
    showConfirmPassword: boolean;
}>();

defineEmits<{
    'toggle-password': [];
    'toggle-confirm-password': [];
    'update-field': [
        field:
            | 'name'
            | 'email'
            | 'password'
            | 'password_confirmation'
            | 'terms',
        value: string | number | boolean,
    ];
}>();
</script>

<template>
    <div class="grid gap-6">
        <div class="grid gap-2">
            <Label for="name" class="text-base font-medium text-brand-700">
                Nama Lengkap
            </Label>
            <Input
                id="name"
                type="text"
                autofocus
                autocomplete="name"
                :model-value="form.name"
                @update:model-value="$emit('update-field', 'name', $event)"
                placeholder="Nama lengkap kamu"
                class="transition-all duration-200"
                :class="{
                    'border-red-500 bg-red-50/10 focus:border-red-500 focus:ring-red-500':
                        form.errors.name || clientErrors.name,
                    'border-gray-300 focus:border-brand-500 focus:ring-brand-500':
                        !form.errors.name && !clientErrors.name,
                }"
            />
            <InputError :message="form.errors.name || clientErrors.name" />
        </div>

        <div class="grid gap-2">
            <Label for="email" class="text-base font-medium text-brand-700">
                Alamat Email
            </Label>
            <Input
                id="email"
                type="email"
                autocomplete="email"
                :model-value="form.email"
                @update:model-value="$emit('update-field', 'email', $event)"
                placeholder="email@contoh.com"
                class="transition-all duration-200"
                :class="{
                    'border-red-500 bg-red-50/10 focus:border-red-500 focus:ring-red-500':
                        form.errors.email || clientErrors.email,
                    'border-gray-300 focus:border-brand-500 focus:ring-brand-500':
                        !form.errors.email && !clientErrors.email,
                }"
            />
            <InputError :message="form.errors.email || clientErrors.email" />
        </div>

        <div class="grid gap-2">
            <Label for="password" class="text-base font-medium text-brand-700">
                Kata Sandi
            </Label>
            <div class="relative">
                <Input
                    id="password"
                    :type="showPassword ? 'text' : 'password'"
                    autocomplete="new-password"
                    :model-value="form.password"
                    @update:model-value="
                        $emit('update-field', 'password', $event)
                    "
                    placeholder="Buat kata sandi yang kuat"
                    class="pr-10 transition-all duration-200"
                    :class="{
                        'border-red-500 bg-red-50/10 focus:border-red-500 focus:ring-red-500':
                            form.errors.password || clientErrors.password,
                        'border-gray-300 focus:border-brand-500 focus:ring-brand-500':
                            !form.errors.password && !clientErrors.password,
                    }"
                />
                <button
                    type="button"
                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-brand-400 transition-colors duration-200 hover:text-brand-600 focus:outline-none"
                    @click="$emit('toggle-password')"
                    tabindex="-1"
                >
                    <span class="sr-only">
                        {{
                            showPassword
                                ? 'Sembunyikan kata sandi'
                                : 'Tampilkan kata sandi'
                        }}
                    </span>
                    <svg
                        v-if="showPassword"
                        class="h-5 w-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L7.757 7.757M9.878 9.878l2.121-2.121"
                        />
                    </svg>
                    <svg
                        v-else
                        class="h-5 w-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                        />
                    </svg>
                </button>
            </div>
            <InputError
                :message="form.errors.password || clientErrors.password"
            />
            <p
                class="mt-1 text-xs transition-colors duration-200"
                :class="
                    form.errors.password || clientErrors.password
                        ? 'font-medium text-red-500'
                        : 'text-brand-700'
                "
            >
                Kata sandi minimal 8 karakter
            </p>
        </div>

        <div class="grid gap-2">
            <Label
                for="password_confirmation"
                class="text-base font-medium text-brand-700"
            >
                Konfirmasi Kata Sandi
            </Label>
            <div class="relative">
                <Input
                    id="password_confirmation"
                    :type="showConfirmPassword ? 'text' : 'password'"
                    autocomplete="new-password"
                    :model-value="form.password_confirmation"
                    @update:model-value="
                        $emit('update-field', 'password_confirmation', $event)
                    "
                    placeholder="Konfirmasi kata sandimu"
                    class="pr-10 transition-all duration-200"
                    :class="{
                        'border-red-500 bg-red-50/10 focus:border-red-500 focus:ring-red-500':
                            form.errors.password_confirmation ||
                            clientErrors.password_confirmation,
                        'border-gray-300 focus:border-brand-500 focus:ring-brand-500':
                            !form.errors.password_confirmation &&
                            !clientErrors.password_confirmation,
                    }"
                />
                <button
                    type="button"
                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-brand-400 transition-colors duration-200 hover:text-brand-600 focus:outline-none"
                    @click="$emit('toggle-confirm-password')"
                    tabindex="-1"
                >
                    <span class="sr-only">
                        {{
                            showConfirmPassword
                                ? 'Hide password'
                                : 'Show password'
                        }}
                    </span>
                    <svg
                        v-if="showConfirmPassword"
                        class="h-5 w-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L7.757 7.757M9.878 9.878l2.121-2.121"
                        />
                    </svg>
                    <svg
                        v-else
                        class="h-5 w-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                        />
                    </svg>
                </button>
            </div>
            <InputError
                :message="
                    form.errors.password_confirmation ||
                    clientErrors.password_confirmation
                "
            />
        </div>

        <div class="space-y-4">
            <div
                class="flex items-start gap-4 rounded-xl border p-4 transition-all duration-200"
                :class="{
                    'border-red-300 bg-red-50':
                        form.errors.terms || clientErrors.terms,
                    'border-brand-200 bg-brand-50/50 hover:border-brand-300':
                        !form.errors.terms && !clientErrors.terms,
                }"
            >
                <div class="mt-0.5 flex h-5 items-center">
                    <input
                        id="terms"
                        type="checkbox"
                        class="h-5 w-5 cursor-pointer rounded border-brand-300 text-brand-500 transition-colors duration-200 focus:ring-brand-400"
                        :checked="form.terms"
                        @change="
                            $emit(
                                'update-field',
                                'terms',
                                ($event.target as HTMLInputElement).checked,
                            )
                        "
                    />
                </div>
                <div class="min-w-0 flex-1">
                    <Label
                        for="terms"
                        class="mb-1 block cursor-pointer text-sm leading-relaxed font-medium text-brand-700"
                    >
                        Persetujuan Syarat & Kebijakan
                    </Label>
                    <p class="text-xs leading-snug text-brand-600">
                        Dengan membuat akun, kamu menyetujui
                        <a
                            href="/terms-of-service"
                            class="font-medium text-brand-500 underline transition-colors duration-200 hover:text-brand-700"
                            target="_blank"
                        >
                            Syarat Layanan
                        </a>
                        dan memahami bahwa kamu telah membaca
                        <a
                            href="/privacy-policy"
                            class="font-medium text-brand-500 underline transition-colors duration-200 hover:text-brand-700"
                            target="_blank"
                        >
                            Kebijakan Privasi</a
                        >.
                    </p>
                </div>
            </div>
            <InputError
                :message="form.errors.terms || clientErrors.terms"
                class="text-center"
            />
        </div>
    </div>
</template>
