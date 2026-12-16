<script setup lang="ts">
import type { SkinStatRow } from '@/lib/admin-types';
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

/**
 * Customer skin-profile distribution bars.
 * Extracted verbatim from pages/Admin/Dashboard.vue.
 */
const props = defineProps<{
    skinStats: SkinStatRow[];
}>();

const SKIN_LABELS: Record<string, string> = {
    oily: 'Berminyak',
    dry: 'Kering',
    combination: 'Kombinasi',
    normal: 'Normal',
    sensitive: 'Sensitif',
    acne_prone: 'Berjerawat',
    not_analyzed: 'Belum dianalisis',
};

const label = (skinType: string) =>
    SKIN_LABELS[skinType?.trim().toLowerCase()] ?? skinType;

const maxTotal = computed(() =>
    Math.max(1, ...props.skinStats.map((skin) => Number(skin.total))),
);
</script>

<template>
    <div class="rounded-2xl border border-line bg-surface p-5 sm:p-6">
        <div class="mb-5 flex items-center justify-between gap-3">
            <h3 class="text-sm font-semibold text-ink">
                Profil Kulit Pelanggan
            </h3>
            <Link
                :href="route('admin.skin-analysis.index')"
                class="text-xs font-semibold text-brand-700 hover:text-brand-600"
            >
                Lihat analisis
            </Link>
        </div>

        <div class="space-y-4">
            <div v-for="skin in skinStats" :key="skin.skin_type">
                <div class="mb-1.5 flex items-baseline justify-between gap-3">
                    <span class="truncate text-sm font-medium text-ink">{{
                        label(skin.skin_type)
                    }}</span>
                    <span class="text-xs text-ink-soft tabular-nums">
                        {{ skin.total }} pelanggan
                    </span>
                </div>
                <div
                    class="h-2 w-full overflow-hidden rounded-full bg-brand-50"
                    role="img"
                    :aria-label="`${label(skin.skin_type)}: ${skin.total} pelanggan`"
                >
                    <div
                        class="h-full rounded-full bg-brand-600"
                        :style="{
                            width: `${(Number(skin.total) / maxTotal) * 100}%`,
                        }"
                    ></div>
                </div>
            </div>

            <p
                v-if="skinStats.length === 0"
                class="py-4 text-center text-sm text-ink-soft"
            >
                Belum ada data profil kulit.
            </p>
        </div>
    </div>
</template>
