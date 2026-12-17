<script setup lang="ts">
import type { ProfileInfoForm } from '@/composables/useProfileSettings';
import { AlertCircle, CheckCircle2, Mail, Save, User } from 'lucide-vue-next';

/**
 * Personal information card of the profile settings page.
 * Extracted verbatim from pages/settings/Profile.vue.
 */
defineProps<{
    form: ProfileInfoForm;
}>();

defineEmits<{
    submit: [];
    'update-field': [field: 'name', value: string];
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
                <User class="h-5 w-5" />
            </div>
            <div>
                <h2 class="text-base font-bold text-gray-900 sm:text-lg">
                    Personal Information
                </h2>
                <p class="text-xs text-gray-500 sm:text-xs">
                    Update your display name and contact details.
                </p>
            </div>
        </div>

        <form @submit.prevent="$emit('submit')" class="space-y-5 sm:space-y-6">
            <div>
                <label
                    class="mb-1.5 block text-xs font-bold text-gray-700 sm:text-sm"
                    >Full Name</label
                >
                <div class="relative">
                    <User class="absolute top-3 left-3 h-5 w-5 text-gray-400" />
                    <input
                        :value="form.name"
                        @input="
                            $emit(
                                'update-field',
                                'name',
                                ($event.target as HTMLInputElement).value,
                            )
                        "
                        type="text"
                        class="w-full rounded-xl border py-2.5 pr-4 pl-10 text-sm transition-all focus:outline-none"
                        :class="
                            form.errors.name
                                ? 'border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200'
                                : 'border-gray-200 focus:border-brand-500 focus:ring-2 focus:ring-brand-100'
                        "
                        placeholder="Enter your full name"
                        required
                    />
                </div>
                <p
                    v-if="form.errors.name"
                    class="mt-1 text-xs font-medium text-red-600"
                >
                    {{ form.errors.name }}
                </p>
            </div>

            <div>
                <label
                    class="mb-1.5 block text-xs font-bold text-gray-700 sm:text-sm"
                    >Email Address</label
                >
                <div class="relative">
                    <Mail class="absolute top-3 left-3 h-5 w-5 text-gray-400" />
                    <input
                        :value="form.email"
                        type="email"
                        disabled
                        class="w-full cursor-not-allowed rounded-xl border border-gray-200 bg-gray-50 py-2.5 pr-4 pl-10 text-sm text-gray-500 transition-colors focus:ring-0"
                    />
                </div>
                <div
                    class="mt-2 flex items-start gap-2 rounded-lg border border-gray-100 bg-gray-50 p-2 text-xs text-gray-500 sm:text-xs"
                >
                    <AlertCircle class="h-4 w-4 shrink-0 text-gray-400" />
                    <p>Email cannot be changed for security reasons.</p>
                </div>
            </div>

            <div
                class="flex flex-col items-center gap-3 pt-2 sm:flex-row sm:gap-4"
            >
                <button
                    :disabled="form.processing"
                    type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-600 px-6 py-2.5 text-sm font-bold text-white shadow-lg shadow-brand-200 transition-all hover:bg-brand-700 active:scale-95 disabled:opacity-50 sm:w-auto"
                >
                    <Save class="h-4 w-4" />
                    <span>{{
                        form.processing ? 'Saving...' : 'Save Changes'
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
                        class="flex items-center gap-1 rounded-full border border-emerald-100 bg-emerald-50 px-3 py-1 text-sm font-bold text-emerald-600"
                    >
                        <CheckCircle2 class="h-4 w-4" /> Saved.
                    </p>
                </Transition>
            </div>
        </form>
    </div>
</template>
