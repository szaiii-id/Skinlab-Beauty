<script setup lang="ts">
import { AlertTriangle, Loader2 } from 'lucide-vue-next';

/**
 * Ban-request modal (super admins ban immediately, other
 * roles submit a request for approval).
 * Extracted verbatim from pages/Admin/Customers/Index.vue.
 */
defineProps<{
    show: boolean;
    isSuperAdmin: boolean;
    isSubmittingBan: boolean;
    banReason: string;
    banDescription: string;
    banEvidence: string;
    selectedUsers: Set<number>;
}>();

defineEmits<{
    close: [];
    submit: [];
    'update:banReason': [value: string];
    'update:banDescription': [value: string];
    'update:banEvidence': [value: string];
}>();
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-[100] flex items-center justify-center bg-black/60 p-4 backdrop-blur-sm"
    >
        <div
            class="w-full max-w-md animate-in rounded-2xl bg-white p-6 shadow-2xl fade-in zoom-in"
        >
            <div class="mb-6 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-full bg-red-100"
                    >
                        <AlertTriangle class="h-5 w-5 text-red-600" />
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">
                            {{
                                isSuperAdmin
                                    ? 'Quick Ban Users'
                                    : 'Submit Ban Request'
                            }}
                        </h3>
                        <p class="text-sm text-gray-500">
                            {{
                                isSuperAdmin
                                    ? 'Users will be banned immediately.'
                                    : 'Requires super admin approval'
                            }}
                        </p>
                    </div>
                </div>
                <button
                    @click="$emit('close')"
                    class="text-gray-400 hover:text-gray-600"
                >
                    ✕
                </button>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Ban Reason *
                    </label>
                    <select
                        :value="banReason"
                        @input="
                            $emit(
                                'update:banReason',
                                ($event.target as HTMLSelectElement).value,
                            )
                        "
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-red-500 focus:ring-2 focus:ring-red-500"
                    >
                        <option value="return_abuse">
                            Return Abuse (≥3 invalid returns)
                        </option>
                        <option value="fraud">Fraud / Fake Claims</option>
                        <option value="toxic_behavior">Toxic Behavior</option>
                        <option value="payment_issue">Payment Issue</option>
                        <option value="policy_violation">
                            Policy Violation
                        </option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Description *
                    </label>
                    <textarea
                        :value="banDescription"
                        @input="
                            $emit(
                                'update:banDescription',
                                ($event.target as HTMLTextAreaElement).value,
                            )
                        "
                        rows="4"
                        :placeholder="
                            isSuperAdmin
                                ? 'Provide reason for immediate ban...'
                                : 'Provide detailed explanation for the ban request. Include specific incidents, dates, order numbers if available...'
                        "
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder-gray-400 focus:border-red-500 focus:ring-2 focus:ring-red-500"
                    ></textarea>
                    <p class="mt-1 text-xs text-gray-500">
                        Minimum 5 characters.
                        {{
                            isSuperAdmin
                                ? ''
                                : 'This will be reviewed by super admin.'
                        }}
                    </p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Evidence / Notes (Optional)
                    </label>
                    <textarea
                        :value="banEvidence"
                        @input="
                            $emit(
                                'update:banEvidence',
                                ($event.target as HTMLTextAreaElement).value,
                            )
                        "
                        rows="2"
                        placeholder="Screenshot references, chat logs, order IDs, etc..."
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder-gray-400 focus:border-red-500 focus:ring-2 focus:ring-red-500"
                    ></textarea>
                </div>

                <div class="rounded-lg border border-gray-200 bg-gray-50 p-3">
                    <p class="mb-2 text-sm font-medium text-gray-700">
                        Users to
                        {{ isSuperAdmin ? 'ban' : 'request ban for' }} ({{
                            selectedUsers.size
                        }})
                    </p>
                    <div
                        class="max-h-32 space-y-1 overflow-y-auto text-xs text-gray-600"
                    >
                        <div
                            v-for="userId in Array.from(selectedUsers)"
                            :key="userId"
                            class="flex items-center justify-between rounded px-2 py-1 hover:bg-gray-100"
                        >
                            <span>User ID: {{ userId }}</span>
                            <button
                                @click="selectedUsers.delete(userId)"
                                class="text-xs font-medium text-red-500 hover:text-red-700"
                            >
                                Remove
                            </button>
                        </div>
                    </div>
                </div>

                <div
                    class="rounded-lg border border-yellow-200 bg-yellow-50 p-3"
                    v-if="!isSuperAdmin"
                >
                    <p class="text-sm font-medium text-yellow-800">
                        ⚠️ Note: Ban requests require approval from super admin.
                        Users will only be banned after review.
                    </p>
                </div>
            </div>

            <div class="mt-6 flex gap-3">
                <button
                    @click="$emit('close')"
                    class="flex-1 rounded-lg border border-gray-300 py-2.5 font-medium text-gray-700 transition-colors hover:bg-gray-50"
                    :disabled="isSubmittingBan"
                >
                    Cancel
                </button>
                <button
                    @click="$emit('submit')"
                    :disabled="
                        isSubmittingBan ||
                        !banDescription.trim() ||
                        banDescription.trim().length < 5
                    "
                    class="flex flex-1 items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-red-500 to-rose-600 py-2.5 font-medium text-white transition-all hover:shadow-lg disabled:cursor-not-allowed disabled:opacity-50"
                >
                    <Loader2
                        v-if="isSubmittingBan"
                        class="h-4 w-4 animate-spin"
                    />
                    {{
                        isSubmittingBan
                            ? 'Processing...'
                            : isSuperAdmin
                              ? 'Ban Now'
                              : 'Submit Request'
                    }}
                </button>
            </div>
        </div>
    </div>
</template>
