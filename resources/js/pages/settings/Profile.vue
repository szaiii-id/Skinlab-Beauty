<script setup lang="ts">
import DeleteAccountCard from '@/components/settings/DeleteAccountCard.vue';
import DeleteAccountModal from '@/components/settings/DeleteAccountModal.vue';
import PasswordCard from '@/components/settings/PasswordCard.vue';
import ProfileInfoCard from '@/components/settings/ProfileInfoCard.vue';
import { useProfileSettings } from '@/composables/useProfileSettings';
import AddressList from '@/pages/Profile/AddressList.vue';
import { Head } from '@inertiajs/vue3';

const {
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
} = useProfileSettings();

const setInfoField = (field: 'name', value: string) => {
    formInfo[field] = value;
};

const setPasswordField = (
    field: 'current_password' | 'password' | 'password_confirmation',
    value: string,
) => {
    formPassword[field] = value;
};
</script>

<template>
    <Head title="My Profile" />

    <div
        class="mx-auto max-w-7xl px-4 py-6 pb-24 text-gray-800 sm:px-6 sm:py-8 sm:pb-8 lg:px-8"
    >
        <div class="mb-6 sm:mb-8">
            <h1 class="text-xl font-light text-gray-900 sm:text-2xl">
                Account <span class="font-bold text-brand-600">Settings</span>
            </h1>
            <p class="mt-1 text-xs text-gray-500 sm:text-sm">
                Manage your account information, addresses, and security.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:gap-8 lg:grid-cols-3">
            <div class="space-y-6 sm:space-y-8 lg:col-span-2">
                <ProfileInfoCard
                    :form="formInfo"
                    @submit="updateProfileInformation"
                    @update-field="setInfoField"
                />

                <AddressList />
            </div>

            <div class="space-y-6 sm:space-y-8">
                <PasswordCard
                    :form="formPassword"
                    @submit="updatePassword"
                    @update-field="setPasswordField"
                />

                <DeleteAccountCard @confirm="confirmUserDeletion" />
            </div>
        </div>

        <DeleteAccountModal
            :show="confirmingUserDeletion"
            :form="formDelete"
            @close="closeModal"
            @submit="deleteUser"
            @update:password="(v) => (formDelete.password = v)"
            @password-input-ref="(el) => (passwordInput = el)"
        />
    </div>
</template>
