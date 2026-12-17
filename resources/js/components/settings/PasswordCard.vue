<script setup lang="ts">
import type { PasswordForm } from '@/composables/useProfileSettings';
import { CheckCircle2, Lock, Save } from 'lucide-vue-next';

/**
 * Change-password card of the profile settings page.
 * Extracted verbatim from pages/settings/Profile.vue.
 */
defineProps<{
    form: PasswordForm;
}>();

defineEmits<{
    submit: [];
    'update-field': [
        field: 'current_password' | 'password' | 'password_confirmation',
        value: string,
    ];
}>();
</script>

<template>
    <div
        class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm sm:p-6"
    >
        <div
            class="mb-5 flex items-center gap-3 border-b border-gray-100 pb-4 sm:mb-6"
        >
            <div class="rounded-lg bg-brand-100 p-2 text-brand-600">
                <Lock class="h-5 w-5" />
            </div>
            <div>
                <h2 class="text-base font-bold text-gray-900 sm:text-lg">
                    Ubah Kata Sandi
                </h2>
                <p class="text-xs text-gray-500 sm:text-xs">
                    Pastikan akunmu memakai kata sandi yang panjang dan acak.
                </p>
            </div>
        </div>

        <form @submit.prevent="$emit('submit')" class="space-y-4 sm:space-y-5">
            <div>
                <label
                    class="mb-1.5 block text-xs font-bold text-gray-700 sm:text-sm"
                    >Kata Sandi Saat Ini</label
                >
                <input
                    :value="form.current_password"
                    @input="
                        $emit(
                            'update-field',
                            'current_password',
                            ($event.target as HTMLInputElement).value,
                        )
                    "
                    type="password"
                    class="w-full rounded-xl border px-4 py-2.5 text-sm transition-all focus:outline-none"
                    :class="
                        form.errors.current_password
                            ? 'border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200'
                            : 'border-gray-200 focus:border-brand-500 focus:ring-2 focus:ring-brand-100'
                    "
                    placeholder="Kata sandi saat ini"
                />
                <p
                    v-if="form.errors.current_password"
                    class="mt-1 text-xs font-medium text-red-600"
                >
                    {{ form.errors.current_password }}
                </p>
            </div>

            <div>
                <label
                    class="mb-1.5 block text-xs font-bold text-gray-700 sm:text-sm"
                    >Kata Sandi Baru</label
                >
                <input
                    :value="form.password"
                    @input="
                        $emit(
                            'update-field',
                            'password',
                            ($event.target as HTMLInputElement).value,
                        )
                    "
                    type="password"
                    class="w-full rounded-xl border px-4 py-2.5 text-sm transition-all focus:outline-none"
                    :class="
                        form.errors.password
                            ? 'border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200'
                            : 'border-gray-200 focus:border-brand-500 focus:ring-2 focus:ring-brand-100'
                    "
                    placeholder="Kata sandi baru"
                />
                <p
                    v-if="form.errors.password"
                    class="mt-1 text-xs font-medium text-red-600"
                >
                    {{ form.errors.password }}
                </p>
            </div>

            <div>
                <label
                    class="mb-1.5 block text-xs font-bold text-gray-700 sm:text-sm"
                    >Konfirmasi Kata Sandi</label
                >
                <input
                    :value="form.password_confirmation"
                    @input="
                        $emit(
                            'update-field',
                            'password_confirmation',
                            ($event.target as HTMLInputElement).value,
                        )
                    "
                    type="password"
                    class="w-full rounded-xl border px-4 py-2.5 text-sm transition-all focus:outline-none"
                    :class="
                        form.errors.password_confirmation
                            ? 'border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200'
                            : 'border-gray-200 focus:border-brand-500 focus:ring-2 focus:ring-brand-100'
                    "
                    placeholder="Ketik ulang kata sandi baru"
                />
                <p
                    v-if="form.errors.password_confirmation"
                    class="mt-1 text-xs font-medium text-red-600"
                >
                    {{ form.errors.password_confirmation }}
                </p>
            </div>

            <div class="pt-2">
                <button
                    :disabled="form.processing"
                    type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-gray-900 px-6 py-2.5 text-sm font-bold text-white shadow-md transition-all hover:bg-black active:scale-95 disabled:opacity-50 sm:w-auto"
                >
                    <Save class="h-4 w-4" />
                    <span>{{
                        form.processing ? 'Memperbarui…' : 'Perbarui Kata Sandi'
                    }}</span>
                </button>

                <Transition
                    enter-active-class="transition ease-in-out"
                    enter-from-class="opacity-0"
                    leave-active-class="transition ease-in-out"
                    leave-to-class="opacity-0"
                >
                    <p
                        v-if="form.recentlySuccessful"
                        class="mt-3 flex items-center gap-1 text-sm font-bold text-emerald-600"
                    >
                        <CheckCircle2 class="h-4 w-4" /> Kata sandi berhasil
                        diperbarui.
                    </p>
                </Transition>
            </div>
        </form>
    </div>
</template>
