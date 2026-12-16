<script setup lang="ts">
import type { DeleteAccountForm } from '@/composables/useProfileSettings';
import { X } from 'lucide-vue-next';

/**
 * Delete-account confirmation modal: password re-entry
 * with focus management kept in the parent composable.
 * Extracted verbatim from pages/settings/Profile.vue.
 */
defineProps<{
    show: boolean;
    form: DeleteAccountForm;
}>();

const emit = defineEmits<{
    close: [];
    submit: [];
    'update:password': [value: string];
    'password-input-ref': [input: HTMLInputElement | null];
}>();
</script>

<template>
    <div v-if="show">
        <div
            class="fixed inset-0 z-50 bg-black/60 transition-opacity"
            @click.self="$emit('close')"
        ></div>

        <div
            class="pointer-events-none fixed inset-0 z-50 hidden items-center justify-center p-4 sm:flex"
        >
            <div
                class="animate-fade-in-up pointer-events-auto w-full max-w-md rounded-2xl border border-gray-100 bg-white p-6 shadow-2xl"
            >
                <div class="mb-4 flex items-start justify-between">
                    <h2 class="text-lg font-bold text-gray-900">
                        Yakin ingin melanjutkan?
                    </h2>
                    <button
                        @click="$emit('close')"
                        class="text-gray-400 hover:text-gray-600"
                    >
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <p class="mb-6 text-sm leading-relaxed text-gray-500">
                    Masukkan kata sandimu untuk mengonfirmasi penghapusan.
                    Tindakan ini tidak dapat dibatalkan.
                </p>

                <div class="mb-6">
                    <input
                        :ref="
                            (el) =>
                                emit(
                                    'password-input-ref',
                                    el as HTMLInputElement | null,
                                )
                        "
                        :value="form.password"
                        @input="
                            $emit(
                                'update:password',
                                ($event.target as HTMLInputElement).value,
                            )
                        "
                        type="password"
                        class="w-full rounded-xl border px-4 py-3 text-gray-900 placeholder-gray-400 transition-all focus:outline-none"
                        :class="
                            form.errors.password
                                ? 'border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200'
                                : 'border-gray-300 focus:border-red-500 focus:ring-2 focus:ring-red-100'
                        "
                        placeholder="Masukkan kata sandimu"
                        @keyup.enter="$emit('submit')"
                    />
                    <p
                        v-if="form.errors.password"
                        class="mt-2 text-xs font-bold text-red-600"
                    >
                        {{ form.errors.password }}
                    </p>
                </div>

                <div class="flex justify-end gap-3">
                    <button
                        @click="$emit('close')"
                        class="rounded-xl bg-gray-100 px-5 py-2.5 text-sm font-bold text-gray-700 transition hover:bg-gray-200"
                    >
                        Batal
                    </button>
                    <button
                        @click="$emit('submit')"
                        :disabled="form.processing"
                        class="flex items-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-red-200 transition hover:bg-red-700 disabled:opacity-50"
                    >
                        <span v-if="form.processing">Menghapus…</span>
                        <span v-else>Hapus Akun</span>
                    </button>
                </div>
            </div>
        </div>

        <div
            class="fixed inset-x-0 bottom-0 z-50 flex max-h-[90vh] animate-in flex-col duration-300 slide-in-from-bottom sm:hidden"
        >
            <div
                class="flex flex-1 flex-col rounded-t-[2rem] bg-white p-6 shadow-[0_-10px_40px_rgba(0,0,0,0.2)]"
            >
                <div
                    class="mb-6 flex w-full justify-center"
                    @click="$emit('close')"
                >
                    <div class="h-1.5 w-12 rounded-full bg-gray-300"></div>
                </div>

                <h2 class="mb-2 text-xl font-bold text-gray-900">
                    Hapus akun?
                </h2>
                <p class="mb-6 text-sm text-gray-500">
                    Masukkan kata sandi untuk konfirmasi. Tindakan ini tidak
                    dapat dibatalkan.
                </p>

                <div class="mb-6">
                    <input
                        :value="form.password"
                        @input="
                            $emit(
                                'update:password',
                                ($event.target as HTMLInputElement).value,
                            )
                        "
                        type="password"
                        class="w-full rounded-xl border px-4 py-3.5 text-gray-900 transition-all focus:outline-none"
                        :class="
                            form.errors.password
                                ? 'border-red-500 focus:ring-2 focus:ring-red-200'
                                : 'border-gray-200 focus:border-red-500 focus:ring-2 focus:ring-red-100'
                        "
                        placeholder="Kata sandi"
                    />
                    <p
                        v-if="form.errors.password"
                        class="mt-2 text-xs font-bold text-red-600"
                    >
                        {{ form.errors.password }}
                    </p>
                </div>

                <div class="flex flex-col gap-3">
                    <button
                        @click="$emit('submit')"
                        :disabled="form.processing"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-red-600 py-3.5 font-bold text-white shadow-lg shadow-red-200 active:scale-95"
                    >
                        <span v-if="form.processing">Menghapus…</span>
                        <span v-else>Konfirmasi Hapus</span>
                    </button>
                    <button
                        @click="$emit('close')"
                        class="w-full rounded-xl bg-gray-100 py-3.5 font-bold text-gray-700 active:scale-95"
                    >
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
