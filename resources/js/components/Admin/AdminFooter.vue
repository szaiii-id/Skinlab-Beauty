<script setup lang="ts"></script>

<template>
    <footer class="mt-auto border-t border-gray-100 bg-white/50 px-8 py-6">
        <div
            class="flex flex-col items-center justify-between gap-4 md:flex-row"
        >
            <div class="text-xs font-medium text-gray-400">
                &copy; {{ new Date().getFullYear() }}
                <span class="font-bold text-brand-700">Skin Lab Beauty</span>.
                <span class="hidden sm:inline">All rights reserved.</span>
            </div>
        </div>
    </footer>
</template>
