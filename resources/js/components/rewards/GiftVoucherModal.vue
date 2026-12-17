<script setup lang="ts">
import type { RewardRow } from '@/lib/reward-types';
import { router } from '@inertiajs/vue3';
import {
    AlertTriangle,
    Check,
    ChevronDown,
    Gift,
    Loader2,
    Package,
    Sparkles,
    X,
} from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { computed, ref } from 'vue';

// Props received from Parent
const props = defineProps<{
    show?: boolean;
    users: Set<number>;
    rewards: RewardRow[];
    submitUrl: string;
}>();

const emit = defineEmits(['close', 'success']);

const selectedRewardId = ref<number | string>('');
const isSending = ref(false);
const isDropdownOpen = ref(false);

// Helper to get the full object of the selected reward
const selectedReward = computed(() => {
    return props.rewards.find((r) => r.id === selectedRewardId.value);
});

// Function to handle selection from custom dropdown
const selectReward = (id: number) => {
    selectedRewardId.value = id;
    isDropdownOpen.value = false;
};

const submitGift = () => {
    if (!selectedRewardId.value) return;

    Swal.fire({
        title: `Kirim hadiah ke ${props.users.size} pelanggan?`,
        text: 'Pelanggan akan langsung menerima notifikasi dan kode voucher.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, kirim sekarang',
        cancelButtonText: 'Batal',
        customClass: {
            popup: 'rounded-2xl',
            confirmButton:
                'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
            cancelButton:
                'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
        },
    }).then((result) => {
        if (result.isConfirmed) {
            isSending.value = true;

            router.post(
                props.submitUrl,
                {
                    user_ids: Array.from(props.users),
                    reward_id: selectedRewardId.value,
                },
                {
                    onSuccess: (page) => {
                        isSending.value = false;

                        // Access Flash Messages from Laravel
                        const flash = (page.props.flash ?? {}) as {
                            error?: string;
                            warning?: string;
                            success?: string;
                        };

                        // CASE 1: Error (Flash Error)
                        if (flash.error) {
                            Swal.fire({
                                title: 'Gagal',
                                text: flash.error,
                                icon: 'error',
                                confirmButtonText: 'Mengerti',
                                customClass: {
                                    popup: 'rounded-2xl',
                                    confirmButton:
                                        'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                                    cancelButton:
                                        'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                                },
                            });
                        }
                        // CASE 2: Warning/Skipped (Flash Warning)
                        else if (flash.warning) {
                            emit('close');
                            emit('success');
                            Swal.fire({
                                title: 'Catatan',
                                text: flash.warning,
                                icon: 'warning',
                                confirmButtonText: 'Mengerti',
                                customClass: {
                                    popup: 'rounded-2xl',
                                    confirmButton:
                                        'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                                    cancelButton:
                                        'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                                },
                            });
                        }
                        // CASE 3: Success
                        else {
                            selectedRewardId.value = '';
                            emit('close');
                            emit('success');
                            Swal.fire({
                                title: 'Berhasil',
                                text:
                                    flash.success || 'Hadiah berhasil dikirim.',
                                icon: 'success',
                                confirmButtonText: 'Mengerti',
                                customClass: {
                                    popup: 'rounded-2xl',
                                    confirmButton:
                                        'rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white',
                                    cancelButton:
                                        'rounded-xl border border-line px-5 py-2.5 text-sm font-semibold text-ink',
                                },
                            });
                        }
                    },
                    onError: (err) => {
                        isSending.value = false;
                        console.error(err);
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal mengirim',
                            text: 'Terjadi kesalahan saat mengirim. Coba lagi sebentar.',
                            confirmButtonText: 'Mengerti',
                        });
                    },
                },
            );
        }
    });
};
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-[100] flex items-center justify-center p-4"
    >
        <div
            class="fixed inset-0 bg-gray-900/60 transition-opacity"
            @click="$emit('close')"
        ></div>

        <div
            class="relative w-full max-w-lg animate-in overflow-hidden rounded-2xl bg-white shadow-2xl duration-300 zoom-in-95"
        >
            <div
                class="flex items-center justify-between border-b border-brand-100 bg-brand-50 px-8 py-6"
            >
                <div>
                    <h3
                        class="text-brand-900 flex items-center gap-2 text-xl font-black"
                    >
                        <Gift class="h-6 w-6 text-brand-500" />
                        Send Surprise Gift
                    </h3>
                    <p class="mt-1 text-sm font-medium text-brand-700/80">
                        Target: {{ users.size }} Selected Users
                    </p>
                </div>
                <button
                    @click="$emit('close')"
                    class="flex h-8 w-8 items-center justify-center rounded-full bg-white/50 text-brand-400 shadow-sm transition-all hover:bg-white hover:text-brand-600"
                >
                    <X class="h-4 w-4" />
                </button>
            </div>

            <div class="space-y-6 p-8">
                <div
                    v-if="!rewards || rewards.length === 0"
                    class="flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-gray-200 bg-gray-50 py-8 text-center"
                >
                    <div
                        class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-brand-100 text-brand-500"
                    >
                        <AlertTriangle class="h-6 w-6" />
                    </div>
                    <h4 class="font-bold text-gray-900">
                        Tidak Ada Reward Tersedia
                    </h4>
                    <p class="mt-1 max-w-xs text-xs text-gray-500">
                        Buat reward 'Khusus Hadiah' di menu Pemasaran terlebih
                        dahulu.
                    </p>
                </div>

                <div v-else>
                    <div class="relative">
                        <label
                            class="mb-2 ml-1 block text-xs font-bold tracking-wider text-gray-400 uppercase"
                            >Pilih Reward</label
                        >

                        <button
                            @click="isDropdownOpen = !isDropdownOpen"
                            class="flex w-full items-center justify-between rounded-xl border border-gray-200 bg-white px-4 py-3.5 text-left shadow-sm transition-all hover:border-gray-300 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10"
                        >
                            <span
                                v-if="selectedReward"
                                class="flex items-center gap-3"
                            >
                                <div
                                    class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-50 text-brand-500"
                                >
                                    <Gift class="h-4 w-4" />
                                </div>
                                <span
                                    class="block text-sm font-bold text-gray-800"
                                    >{{ selectedReward.name }}</span
                                >
                            </span>
                            <span
                                v-else
                                class="flex items-center gap-2 text-sm font-medium text-gray-400"
                            >
                                <Package class="h-4 w-4" /> Choose a gift...
                            </span>
                            <ChevronDown
                                class="h-4 w-4 text-gray-400 duration-200"
                                :class="{ 'rotate-180': isDropdownOpen }"
                            />
                        </button>

                        <div
                            v-if="isDropdownOpen"
                            class="custom-scrollbar absolute z-50 mt-2 max-h-60 w-full animate-in overflow-hidden overflow-y-auto rounded-xl border border-gray-200 bg-white shadow-xl duration-100 zoom-in-95 fade-in"
                        >
                            <div
                                v-for="reward in rewards"
                                :key="reward.id"
                                @click="selectReward(reward.id)"
                                class="group flex cursor-pointer items-center justify-between border-b border-gray-50 px-4 py-3 transition-colors last:border-0 hover:bg-brand-50"
                            >
                                <div class="flex items-center gap-3">
                                    <div
                                        class="flex h-8 w-8 items-center justify-center rounded-lg bg-gray-100 text-gray-500 transition-colors group-hover:bg-white group-hover:text-brand-500"
                                    >
                                        <Gift class="h-4 w-4" />
                                    </div>
                                    <div>
                                        <p
                                            class="text-sm font-bold text-gray-800 group-hover:text-brand-700"
                                        >
                                            {{ reward.name }}
                                        </p>
                                        <p
                                            class="text-xs font-medium text-gray-400"
                                        >
                                            Stock: {{ reward.stock }} available
                                        </p>
                                    </div>
                                </div>
                                <Check
                                    v-if="selectedRewardId === reward.id"
                                    class="h-4 w-4 text-brand-600"
                                />
                            </div>
                        </div>

                        <div
                            v-if="isDropdownOpen"
                            @click="isDropdownOpen = false"
                            class="fixed inset-0 z-40 cursor-default"
                        ></div>
                    </div>

                    <div
                        v-if="selectedReward"
                        class="mt-4 flex animate-in gap-3 rounded-xl border border-gray-200 bg-gray-50 p-4 fade-in slide-in-from-top-1"
                    >
                        <Sparkles
                            class="mt-0.5 h-5 w-5 shrink-0 text-amber-500"
                        />
                        <div>
                            <p
                                class="mb-1 text-xs font-bold tracking-wide text-gray-700 uppercase"
                            >
                                Deskripsi Hadiah
                            </p>
                            <p
                                class="text-sm leading-relaxed text-gray-600 italic"
                            >
                                "{{
                                    selectedReward.description ||
                                    'Special gift for our loyal customers.'
                                }}"
                            </p>
                        </div>
                    </div>
                </div>

                <div
                    class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm"
                >
                    <div class="mb-4 flex items-center justify-between">
                        <span
                            class="text-xs font-bold tracking-wider text-gray-400 uppercase"
                            >Recipients List</span
                        >
                        <span
                            class="rounded-full border border-brand-100 bg-brand-50 px-2.5 py-1 text-xs font-bold text-brand-600"
                        >
                            {{ users.size }} Selected
                        </span>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="flex -space-x-3 overflow-hidden py-1 pl-1">
                            <div
                                v-for="uid in Array.from(users).slice(0, 5)"
                                :key="uid"
                                class="flex inline-flex h-10 w-10 items-center justify-center rounded-full bg-gray-100 text-xs font-black text-gray-600 shadow-md ring-2 ring-white"
                            >
                                U{{ uid }}
                            </div>
                            <div
                                v-if="users.size > 5"
                                class="z-10 flex inline-flex h-10 w-10 items-center justify-center rounded-full bg-gray-800 shadow-md ring-2 ring-white"
                            >
                                <span class="text-xs font-bold text-white"
                                    >+{{ users.size - 5 }}</span
                                >
                            </div>
                        </div>

                        <div class="h-8 w-px bg-gray-200"></div>

                        <p class="text-xs leading-tight text-gray-500">
                            Sending to
                            <strong class="text-gray-800"
                                >{{ users.size }} people</strong
                            >. <br />
                            They will be notified instantly.
                        </p>
                    </div>
                </div>
            </div>

            <div
                class="flex gap-3 border-t border-gray-100 bg-gray-50 px-8 py-5"
            >
                <button
                    @click="$emit('close')"
                    class="flex-1 rounded-xl border border-gray-200 bg-white py-3 text-sm font-bold text-gray-600 transition-all hover:bg-gray-100 hover:text-gray-800"
                >
                    Batal
                </button>
                <button
                    @click="submitGift"
                    :disabled="isSending || !selectedRewardId"
                    class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-brand-600 py-3 text-sm font-bold text-white transition-all hover:-translate-y-0.5 hover:shadow-lg hover:shadow-brand-200 active:translate-y-0 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    <Loader2 v-if="isSending" class="h-4 w-4 animate-spin" />
                    <Gift v-else class="h-4 w-4" />
                    {{ isSending ? 'Sending Gifts...' : 'Send Gift Now' }}
                </button>
            </div>
        </div>
    </div>
</template>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    width: 4px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: #f1f5f9;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}
</style>
