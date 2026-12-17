<script setup lang="ts">
const year = new Date().getFullYear();
</script>

<template>
    <footer
        class="mt-auto border-t border-line bg-surface px-4 py-5 sm:px-6 lg:px-8"
    >
        <div
            class="mx-auto flex w-full max-w-[1400px] flex-col items-center justify-between gap-2 text-xs text-ink-soft sm:flex-row"
        >
            <p>
                &copy; {{ year }}
                <span class="font-semibold text-brand-700">Skinlab Beauty</span>
                · Pusat Admin
            </p>
            <p>Semua hak dilindungi.</p>
        </div>
    </footer>
</template>
