<script setup lang="ts">
import type { Component } from 'vue';

withDefaults(
    defineProps<{
        show: boolean;
        title: string;
        message: string;
        icon: Component;
        variant?: 'emerald' | 'rose' | 'blue';
        iconClass?: string;
    }>(),
    { variant: 'emerald', iconClass: '' },
);

const variantClasses = {
    emerald: {
        border: 'border-emerald-100 border-l-emerald-500',
        iconBg: 'bg-emerald-100',
        iconColor: 'text-emerald-600',
    },
    rose: {
        border: 'border-brand-100 border-l-brand-500',
        iconBg: 'bg-brand-100',
        iconColor: 'text-brand-600',
    },
    blue: {
        border: 'border-blue-100 border-l-blue-500',
        iconBg: 'bg-blue-100',
        iconColor: 'text-blue-600',
    },
} as const;
</script>

<template>
    <Transition
        enter-active-class="ease-out duration-300 transform"
        enter-from-class="opacity-0 translate-y-[-1rem]"
        enter-to-class="opacity-100 translate-y-0"
        leave-active-class="ease-in duration-200"
        leave-from-class="opacity-100 translate-y-0"
        leave-to-class="opacity-0 translate-y-[-1rem]"
    >
        <div
            v-if="show"
            class="fixed top-24 right-4 z-[100] flex w-auto min-w-[300px] items-center gap-4 rounded-2xl border border-l-4 bg-white/95 p-4 shadow-xl backdrop-blur-md md:right-8"
            :class="variantClasses[variant].border"
        >
            <div
                class="rounded-full p-2.5 shadow-sm"
                :class="variantClasses[variant].iconBg"
            >
                <component
                    :is="icon"
                    class="h-5 w-5"
                    :class="[variantClasses[variant].iconColor, iconClass]"
                />
            </div>
            <div>
                <h4 class="text-sm font-bold text-gray-800">{{ title }}</h4>
                <p class="mt-0.5 text-xs text-gray-500">{{ message }}</p>
            </div>
        </div>
    </Transition>
</template>
