<script setup lang="ts">
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import AddressList from '@/pages/Profile/AddressList.vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import {
    AlertCircle,
    CheckCircle2,
    Lock,
    Mail,
    Save,
    Trash2,
    User,
    X,
} from 'lucide-vue-next';
import { ref } from 'vue';

defineOptions({ layout: DashboardLayout });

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
</script>

<template>
    <Head title="My Profile" />

    <div
        class="mx-auto max-w-7xl px-4 py-6 pb-24 text-gray-800 sm:px-6 sm:py-8 sm:pb-8 lg:px-8"
    >
        <div class="mb-6 sm:mb-8">
            <h1 class="text-xl font-light text-gray-900 sm:text-2xl">
                Account <span class="font-bold text-rose-600">Settings</span>
            </h1>
            <p class="mt-1 text-xs text-gray-500 sm:text-sm">
                Manage your account information, addresses, and security.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:gap-8 lg:grid-cols-3">
            <div class="space-y-6 sm:space-y-8 lg:col-span-2">
                <div
                    class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm sm:p-6"
                >
                    <div
                        class="mb-5 flex items-center gap-3 border-b border-gray-100 pb-4 sm:mb-6"
                    >
                        <div class="rounded-lg bg-rose-100 p-2 text-rose-600">
                            <User class="h-5 w-5" />
                        </div>
                        <div>
                            <h2
                                class="text-base font-bold text-gray-900 sm:text-lg"
                            >
                                Personal Information
                            </h2>
                            <p class="text-[10px] text-gray-500 sm:text-xs">
                                Update your display name and contact details.
                            </p>
                        </div>
                    </div>

                    <form
                        @submit.prevent="updateProfileInformation"
                        class="space-y-5 sm:space-y-6"
                    >
                        <div>
                            <label
                                class="mb-1.5 block text-xs font-bold text-gray-700 sm:text-sm"
                                >Full Name</label
                            >
                            <div class="relative">
                                <User
                                    class="absolute top-3 left-3 h-5 w-5 text-gray-400"
                                />
                                <input
                                    v-model="formInfo.name"
                                    type="text"
                                    class="w-full rounded-xl border py-2.5 pr-4 pl-10 text-sm transition-all focus:outline-none"
                                    :class="
                                        formInfo.errors.name
                                            ? 'border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200'
                                            : 'border-gray-200 focus:border-rose-500 focus:ring-2 focus:ring-rose-100'
                                    "
                                    placeholder="Enter your full name"
                                    required
                                />
                            </div>
                            <p
                                v-if="formInfo.errors.name"
                                class="mt-1 text-xs font-medium text-red-600"
                            >
                                {{ formInfo.errors.name }}
                            </p>
                        </div>

                        <div>
                            <label
                                class="mb-1.5 block text-xs font-bold text-gray-700 sm:text-sm"
                                >Email Address</label
                            >
                            <div class="relative">
                                <Mail
                                    class="absolute top-3 left-3 h-5 w-5 text-gray-400"
                                />
                                <input
                                    v-model="formInfo.email"
                                    type="email"
                                    disabled
                                    class="w-full cursor-not-allowed rounded-xl border border-gray-200 bg-gray-50 py-2.5 pr-4 pl-10 text-sm text-gray-500 transition-colors focus:ring-0"
                                />
                            </div>
                            <div
                                class="mt-2 flex items-start gap-2 rounded-lg border border-gray-100 bg-gray-50 p-2 text-[10px] text-gray-500 sm:text-xs"
                            >
                                <AlertCircle
                                    class="h-4 w-4 shrink-0 text-gray-400"
                                />
                                <p>
                                    Email cannot be changed for security
                                    reasons.
                                </p>
                            </div>
                        </div>

                        <div
                            class="flex flex-col items-center gap-3 pt-2 sm:flex-row sm:gap-4"
                        >
                            <button
                                :disabled="formInfo.processing"
                                type="submit"
                                class="flex w-full items-center justify-center gap-2 rounded-xl bg-rose-600 px-6 py-2.5 text-sm font-bold text-white shadow-lg shadow-rose-200 transition-all hover:bg-rose-700 active:scale-95 disabled:opacity-50 sm:w-auto"
                            >
                                <Save class="h-4 w-4" />
                                <span>{{
                                    formInfo.processing
                                        ? 'Saving...'
                                        : 'Save Changes'
                                }}</span>
                            </button>

                            <Transition
                                enter-active-class="transition ease-in-out"
                                enter-from-class="opacity-0"
                                leave-active-class="transition ease-in-out"
                                leave-to-class="opacity-0"
                            >
                                <p
                                    v-if="formInfo.recentlySuccessful"
                                    class="flex items-center gap-1 rounded-full border border-green-100 bg-green-50 px-3 py-1 text-sm font-bold text-green-600"
                                >
                                    <CheckCircle2 class="h-4 w-4" /> Saved.
                                </p>
                            </Transition>
                        </div>
                    </form>
                </div>

                <AddressList />

                <div
                    class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm sm:p-6"
                >
                    <div
                        class="mb-5 flex items-center gap-3 border-b border-gray-100 pb-4 sm:mb-6"
                    >
                        <div class="rounded-lg bg-rose-100 p-2 text-rose-600">
                            <Lock class="h-5 w-5" />
                        </div>
                        <div>
                            <h2
                                class="text-base font-bold text-gray-900 sm:text-lg"
                            >
                                Change Password
                            </h2>
                            <p class="text-[10px] text-gray-500 sm:text-xs">
                                Ensure your account is using a long, random
                                password.
                            </p>
                        </div>
                    </div>

                    <form
                        @submit.prevent="updatePassword"
                        class="space-y-4 sm:space-y-5"
                    >
                        <div>
                            <label
                                class="mb-1.5 block text-xs font-bold text-gray-700 sm:text-sm"
                                >Current Password</label
                            >
                            <input
                                v-model="formPassword.current_password"
                                type="password"
                                class="w-full rounded-xl border px-4 py-2.5 text-sm transition-all focus:outline-none"
                                :class="
                                    formPassword.errors.current_password
                                        ? 'border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200'
                                        : 'border-gray-200 focus:border-rose-500 focus:ring-2 focus:ring-rose-100'
                                "
                                placeholder="Enter current password"
                            />
                            <p
                                v-if="formPassword.errors.current_password"
                                class="mt-1 text-xs font-medium text-red-600"
                            >
                                {{ formPassword.errors.current_password }}
                            </p>
                        </div>

                        <div>
                            <label
                                class="mb-1.5 block text-xs font-bold text-gray-700 sm:text-sm"
                                >New Password</label
                            >
                            <input
                                v-model="formPassword.password"
                                type="password"
                                class="w-full rounded-xl border px-4 py-2.5 text-sm transition-all focus:outline-none"
                                :class="
                                    formPassword.errors.password
                                        ? 'border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200'
                                        : 'border-gray-200 focus:border-rose-500 focus:ring-2 focus:ring-rose-100'
                                "
                                placeholder="Enter new password"
                            />
                            <p
                                v-if="formPassword.errors.password"
                                class="mt-1 text-xs font-medium text-red-600"
                            >
                                {{ formPassword.errors.password }}
                            </p>
                        </div>

                        <div>
                            <label
                                class="mb-1.5 block text-xs font-bold text-gray-700 sm:text-sm"
                                >Confirm Password</label
                            >
                            <input
                                v-model="formPassword.password_confirmation"
                                type="password"
                                class="w-full rounded-xl border px-4 py-2.5 text-sm transition-all focus:outline-none"
                                :class="
                                    formPassword.errors.password_confirmation
                                        ? 'border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200'
                                        : 'border-gray-200 focus:border-rose-500 focus:ring-2 focus:ring-rose-100'
                                "
                                placeholder="Retype new password"
                            />
                            <p
                                v-if="formPassword.errors.password_confirmation"
                                class="mt-1 text-xs font-medium text-red-600"
                            >
                                {{ formPassword.errors.password_confirmation }}
                            </p>
                        </div>

                        <div class="pt-2">
                            <button
                                :disabled="formPassword.processing"
                                type="submit"
                                class="flex w-full items-center justify-center gap-2 rounded-xl bg-gray-900 px-6 py-2.5 text-sm font-bold text-white shadow-md transition-all hover:bg-black active:scale-95 disabled:opacity-50 sm:w-auto"
                            >
                                <Save class="h-4 w-4" />
                                <span>{{
                                    formPassword.processing
                                        ? 'Updating...'
                                        : 'Update Password'
                                }}</span>
                            </button>

                            <Transition
                                enter-active-class="transition ease-in-out"
                                enter-from-class="opacity-0"
                                leave-active-class="transition ease-in-out"
                                leave-to-class="opacity-0"
                            >
                                <p
                                    v-if="formPassword.recentlySuccessful"
                                    class="mt-3 flex items-center gap-1 text-sm font-bold text-green-600"
                                >
                                    <CheckCircle2 class="h-4 w-4" /> Password
                                    updated successfully.
                                </p>
                            </Transition>
                        </div>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div
                    class="rounded-2xl border border-red-100 bg-red-50 p-5 sm:p-6 lg:sticky lg:top-8"
                >
                    <div class="mb-4 flex items-center gap-3">
                        <div class="rounded-lg bg-red-100 p-2 text-red-600">
                            <Trash2 class="h-5 w-5" />
                        </div>
                        <h2 class="text-base font-bold text-red-800 sm:text-lg">
                            Delete Account
                        </h2>
                    </div>

                    <p
                        class="mb-6 text-xs leading-relaxed text-red-600/80 sm:text-sm"
                    >
                        Once your account is deleted, all of its resources and
                        data will be permanently deleted.
                    </p>

                    <button
                        @click="confirmUserDeletion"
                        class="w-full rounded-xl border border-red-200 bg-white px-4 py-3 text-sm font-bold text-red-600 shadow-sm transition-all hover:bg-red-600 hover:text-white active:scale-95"
                    >
                        Delete My Account
                    </button>
                </div>
            </div>
        </div>

        <div v-if="confirmingUserDeletion">
            <div
                class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm transition-opacity"
                @click.self="closeModal"
            ></div>

            <div
                class="pointer-events-none fixed inset-0 z-50 hidden items-center justify-center p-4 sm:flex"
            >
                <div
                    class="animate-fade-in-up pointer-events-auto w-full max-w-md rounded-2xl border border-gray-100 bg-white p-6 shadow-2xl"
                >
                    <div class="mb-4 flex items-start justify-between">
                        <h2 class="text-lg font-bold text-gray-900">
                            Are you sure?
                        </h2>
                        <button
                            @click="closeModal"
                            class="text-gray-400 hover:text-gray-600"
                        >
                            <X class="h-5 w-5" />
                        </button>
                    </div>

                    <p class="mb-6 text-sm leading-relaxed text-gray-500">
                        Please enter your password to confirm deletion. This
                        action cannot be undone.
                    </p>

                    <div class="mb-6">
                        <input
                            ref="passwordInput"
                            v-model="formDelete.password"
                            type="password"
                            class="w-full rounded-xl border px-4 py-3 text-gray-900 placeholder-gray-400 transition-all focus:outline-none"
                            :class="
                                formDelete.errors.password
                                    ? 'border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200'
                                    : 'border-gray-300 focus:border-red-500 focus:ring-2 focus:ring-red-100'
                            "
                            placeholder="Enter your password"
                            @keyup.enter="deleteUser"
                        />
                        <p
                            v-if="formDelete.errors.password"
                            class="mt-2 text-xs font-bold text-red-600"
                        >
                            {{ formDelete.errors.password }}
                        </p>
                    </div>

                    <div class="flex justify-end gap-3">
                        <button
                            @click="closeModal"
                            class="rounded-xl bg-gray-100 px-5 py-2.5 text-sm font-bold text-gray-700 transition hover:bg-gray-200"
                        >
                            Cancel
                        </button>
                        <button
                            @click="deleteUser"
                            :disabled="formDelete.processing"
                            class="flex items-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-red-200 transition hover:bg-red-700 disabled:opacity-50"
                        >
                            <span v-if="formDelete.processing"
                                >Deleting...</span
                            >
                            <span v-else>Delete Account</span>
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
                        @click="closeModal"
                    >
                        <div class="h-1.5 w-12 rounded-full bg-gray-300"></div>
                    </div>

                    <h2 class="mb-2 text-xl font-bold text-gray-900">
                        Delete Account?
                    </h2>
                    <p class="mb-6 text-sm text-gray-500">
                        Enter password to confirm. This cannot be undone.
                    </p>

                    <div class="mb-6">
                        <input
                            v-model="formDelete.password"
                            type="password"
                            class="w-full rounded-xl border px-4 py-3.5 text-gray-900 transition-all focus:outline-none"
                            :class="
                                formDelete.errors.password
                                    ? 'border-red-500 focus:ring-2 focus:ring-red-200'
                                    : 'border-gray-200 focus:border-red-500 focus:ring-2 focus:ring-red-100'
                            "
                            placeholder="Password"
                        />
                        <p
                            v-if="formDelete.errors.password"
                            class="mt-2 text-xs font-bold text-red-600"
                        >
                            {{ formDelete.errors.password }}
                        </p>
                    </div>

                    <div class="flex flex-col gap-3">
                        <button
                            @click="deleteUser"
                            :disabled="formDelete.processing"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-red-600 py-3.5 font-bold text-white shadow-lg shadow-red-200 transition-transform active:scale-95"
                        >
                            <span v-if="formDelete.processing"
                                >Deleting...</span
                            >
                            <span v-else>Confirm Delete</span>
                        </button>
                        <button
                            @click="closeModal"
                            class="w-full rounded-xl bg-gray-100 py-3.5 font-bold text-gray-700 transition-transform active:scale-95"
                        >
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.animate-fade-in-up {
    animation: fadeInUp 0.3s ease-out forwards;
}
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
