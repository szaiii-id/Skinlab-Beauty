<script setup lang="ts">
import { AlertTriangle } from 'lucide-vue-next';
import { defineEmits, defineProps } from 'vue';

defineProps({
    show: Boolean,
});

const emit = defineEmits(['close', 'confirm']);
</script>

<template>
    <Transition
        enter-active-class="ease-out duration-300"
        enter-from-class="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        enter-to-class="opacity-100 translate-y-0 sm:scale-100"
        leave-active-class="ease-in duration-200"
        leave-from-class="opacity-100 translate-y-0 sm:scale-100"
        leave-to-class="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
    >
        <div
            v-if="show"
            class="pointer-events-none fixed inset-0 z-[9999] flex items-center justify-center"
        >
            <div
                class="pointer-events-auto mx-4 w-full max-w-md rounded-lg bg-white p-6 shadow-xl"
            >
                <div class="flex items-start">
                    <div
                        class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10"
                    >
                        <AlertTriangle class="h-6 w-6 text-red-600" />
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Remove Item?
                        </h3>
                        <p class="mt-2 text-sm text-gray-500">
                            Are you sure you want to remove this item from your
                            cart? This action cannot be undone.
                        </p>
                    </div>
                </div>
                <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                    <button
                        @click="emit('confirm')"
                        type="button"
                        class="inline-flex w-full justify-center rounded-md border border-transparent bg-red-600 px-4 py-2 text-base font-medium text-white shadow-sm hover:bg-red-700 sm:ml-3 sm:w-auto sm:text-sm"
                    >
                        Yes, Remove
                    </button>
                    <button
                        @click="emit('close')"
                        type="button"
                        class="mt-3 inline-flex w-full justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-base font-medium text-gray-700 shadow-sm hover:bg-gray-50 sm:mt-0 sm:w-auto sm:text-sm"
                    >
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </Transition>
</template>
