<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { ContactMessageRow } from '@/lib/admin-types';
import { formatDateTime } from '@/lib/format';
import { Head, Link, router } from '@inertiajs/vue3';
import { ArrowLeft, CheckCircle2, Mail } from 'lucide-vue-next';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    message: ContactMessageRow;
}>();

const STATUS_LABELS: Record<string, string> = {
    new: 'Baru',
    read: 'Sudah dibaca',
    replied: 'Sudah dibalas',
};

function updateStatus(status: string) {
    router.patch(
        route('admin.messages.status', props.message.id),
        { status },
        { preserveScroll: true },
    );
}
</script>

<template>
    <Head title="Detail Pesan — SkinLab Beauty" />

    <div class="mx-auto max-w-3xl space-y-6">
        <Link
            :href="route('admin.messages.index')"
            class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-700 hover:text-brand-600"
        >
            <ArrowLeft class="h-4 w-4" aria-hidden="true" />
            Kembali ke kotak masuk
        </Link>

        <div class="rounded-2xl border border-line bg-surface p-5 sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0">
                    <h2 class="truncate text-xl font-semibold text-ink">
                        {{ message.subject || 'Pesan kontak' }}
                    </h2>
                    <p class="mt-1 text-sm text-ink-soft">
                        {{ message.name }} · {{ message.email }}
                    </p>
                    <p class="text-xs text-ink-soft">
                        Diterima {{ formatDateTime(message.created_at) }} ·
                        Status:
                        {{ STATUS_LABELS[message.status] ?? message.status }}
                    </p>
                </div>
            </div>

            <p
                class="mt-5 border-t border-line pt-5 text-sm leading-relaxed whitespace-pre-line text-ink"
            >
                {{ message.message }}
            </p>

            <div
                class="mt-6 flex flex-col gap-2 border-t border-line pt-5 sm:flex-row"
            >
                <a
                    :href="`mailto:${message.email}?subject=${encodeURIComponent(`Balasan: ${message.subject || 'Pesanmu di SkinLab Beauty'}`)}`"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-brand-700"
                >
                    <Mail class="h-4 w-4" aria-hidden="true" />
                    Balas lewat email
                </a>
                <button
                    v-if="message.status !== 'replied'"
                    type="button"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-line px-4 py-2.5 text-sm font-semibold text-ink transition-colors hover:bg-surface-warm"
                    @click="updateStatus('replied')"
                >
                    <CheckCircle2
                        class="h-4 w-4 text-emerald-600"
                        aria-hidden="true"
                    />
                    Tandai sudah dibalas
                </button>
                <button
                    v-if="message.status === 'replied'"
                    type="button"
                    class="inline-flex items-center justify-center rounded-xl border border-line px-4 py-2.5 text-sm font-semibold text-ink-soft transition-colors hover:bg-surface-warm"
                    @click="updateStatus('read')"
                >
                    Tandai belum dibalas
                </button>
            </div>
        </div>
    </div>
</template>
