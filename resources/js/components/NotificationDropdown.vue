<script setup lang="ts">
import {
    startNotificationPolling,
    type RealtimeNotificationPayload,
} from '@/composables/useNotificationPolling';
import { listenForMessages } from '@/firebase';
import type { AppNotification } from '@/lib/admin-types';
import { Link, router, usePage } from '@inertiajs/vue3';
import axios from 'axios';
import {
    ArrowRight,
    Bell,
    Check,
    Gift,
    Info,
    Trash2,
    X,
} from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { onMounted, ref } from 'vue';

const page = usePage();
const notifications = ref<AppNotification[]>([]);
const unreadCount = ref(0);
const isOpen = ref(false);

// State Toast
const showToast = ref(false);
const toastData = ref({ title: '', body: '' });
let toastTimeout: ReturnType<typeof setTimeout> | undefined;

// --- API ---
const fetchNotifications = async () => {
    try {
        const res = await axios.get<{
            notifications: AppNotification[];
            unread_count: number;
        }>(route('notifications.index'));
        notifications.value = res.data.notifications;
        unreadCount.value = res.data.unread_count;
    } catch (error) {
        console.error(error);
    }
};

const markRead = async (notif: AppNotification) => {
    if (!notif.read_at) {
        await axios.post(route('notifications.read', notif.id));
        unreadCount.value = Math.max(0, unreadCount.value - 1);
        const idx = notifications.value.findIndex((n) => n.id === notif.id);
        if (idx !== -1)
            notifications.value[idx].read_at = new Date().toISOString();
    }
    isOpen.value = false;
    if (notif.data.action_url) router.visit(notif.data.action_url);
};

const markAllRead = () => {
    if (unreadCount.value === 0) return;
    router.post(
        route('notifications.readAll'),
        {},
        {
            preserveScroll: true,
            onSuccess: () => {
                unreadCount.value = 0;
                notifications.value.forEach(
                    (n) => (n.read_at = new Date().toISOString()),
                );
            },
        },
    );
};

const clearAllNotifications = () => {
    Swal.fire({
        title: 'Hapus semua notifikasi?',
        text: 'Riwayat notifikasi akan dihapus permanen dari akunmu.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Hapus',
        cancelButtonText: 'Batal',
        customClass: { popup: 'rounded-2xl' },
    }).then((result) => {
        if (result.isConfirmed) {
            // Pastikan route ini ada di web.php: Route::delete('/notifications/clear', ...)
            router.delete(route('notifications.clear'), {
                preserveScroll: true,
                onSuccess: () => {
                    notifications.value = [];
                    unreadCount.value = 0;
                },
            });
        }
    });
};

// --- REALTIME ---
const playSound = () => {
    try {
        const audio = new Audio(
            'https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3',
        );
        audio.volume = 0.5;
        audio.play().catch(() => {});
    } catch {}
};

const handleRealtimeMessage = (payload: RealtimeNotificationPayload) => {
    toastData.value = { title: payload.title, body: payload.body };
    showToast.value = true;
    playSound();
    unreadCount.value++;
    notifications.value.unshift({
        id: Date.now(),
        data: {
            title: payload.title,
            message: payload.body,
            type: 'gift',
            time: 'Baru saja',
        },
        created_at: new Date().toISOString(),
        read_at: null,
    });
    if (toastTimeout) clearTimeout(toastTimeout);
    toastTimeout = setTimeout(() => (showToast.value = false), 5000);
};

onMounted(() => {
    // Guests cannot read notifications; polling would only produce 401s.
    startNotificationPolling(
        page.props.auth?.user,
        fetchNotifications,
        listenForMessages,
        handleRealtimeMessage,
    );
});
</script>

<template>
    <div class="relative">
        <button
            @click="isOpen = !isOpen"
            aria-label="Notifikasi"
            class="relative rounded-full p-2 text-gray-500 transition-all hover:bg-brand-50 hover:text-brand-600"
        >
            <Bell class="h-6 w-6" />
            <span
                v-if="unreadCount > 0"
                class="absolute top-1 right-1 flex h-4 w-4 items-center justify-center rounded-full bg-brand-600 text-xs font-semibold text-white ring-2 ring-white"
            >
                {{ unreadCount }}
            </span>
        </button>

        <div
            v-if="isOpen"
            @click="isOpen = false"
            class="fixed inset-0 z-40 cursor-default bg-transparent"
        ></div>

        <div
            v-if="isOpen"
            class="absolute right-0 z-50 mt-3 flex w-80 origin-top-right animate-in flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-xl duration-200 zoom-in-95 fade-in md:w-96"
        >
            <div
                class="flex shrink-0 items-center justify-between border-b border-gray-50 bg-gray-50/50 px-5 py-3"
            >
                <h3 class="text-sm font-semibold text-ink">Notifikasi</h3>
                <div class="flex items-center gap-3">
                    <button
                        v-if="unreadCount > 0"
                        @click="markAllRead"
                        class="flex items-center gap-1 text-xs font-bold text-brand-600 hover:underline"
                        title="Tandai semua sudah dibaca"
                    >
                        <Check class="h-3 w-3" /> Tandai dibaca
                    </button>
                    <button
                        v-if="notifications.length > 0"
                        @click="clearAllNotifications"
                        class="flex items-center gap-1 text-xs font-bold text-gray-400 transition-colors hover:text-red-500"
                        title="Hapus riwayat notifikasi"
                    >
                        <Trash2 class="h-3 w-3" /> Hapus
                    </button>
                </div>
            </div>

            <div
                class="custom-scrollbar overflow-y-auto"
                style="max-height: 350px"
            >
                <div
                    v-if="notifications.length === 0"
                    class="p-10 text-center text-gray-400"
                >
                    <Bell class="mx-auto mb-2 h-10 w-10 opacity-20" />
                    <p class="text-xs">Belum ada notifikasi.</p>
                </div>

                <div v-else>
                    <div
                        v-for="notif in notifications"
                        :key="notif.id"
                        @click="markRead(notif)"
                        class="flex cursor-pointer gap-4 border-b border-gray-50 px-5 py-4 transition-colors hover:bg-brand-50/30"
                        :class="{
                            'bg-white': notif.read_at,
                            'bg-brand-50/30': !notif.read_at,
                        }"
                    >
                        <div class="mt-1 shrink-0">
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-full shadow-sm"
                                :class="
                                    notif.data.type === 'gift'
                                        ? 'bg-brand-100 text-brand-600'
                                        : 'bg-gray-100 text-gray-500'
                                "
                            >
                                <Gift
                                    v-if="notif.data.type === 'gift'"
                                    class="h-5 w-5"
                                />
                                <Info v-else class="h-5 w-5" />
                            </div>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between">
                                <p
                                    class="truncate pr-2 text-sm font-bold text-gray-900"
                                >
                                    {{ notif.data.title }}
                                </p>
                                <span
                                    class="text-xs whitespace-nowrap text-gray-400"
                                    >{{ notif.data.time || 'Baru saja' }}</span
                                >
                            </div>
                            <p
                                class="mt-0.5 line-clamp-2 text-xs leading-relaxed text-gray-500"
                            >
                                {{ notif.data.message }}
                            </p>
                        </div>
                        <div v-if="!notif.read_at" class="shrink-0 self-center">
                            <div
                                class="h-2 w-2 rounded-full bg-brand-500"
                            ></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="shrink-0 border-t border-gray-100 bg-gray-50 p-0">
                <Link
                    href="/rewards"
                    @click="isOpen = false"
                    class="flex w-full items-center justify-center gap-2 py-3 text-xs font-bold text-brand-600 transition-colors hover:bg-brand-100"
                >
                    Lihat katalog reward <ArrowRight class="h-3 w-3" />
                </Link>
            </div>
        </div>

        <Teleport to="body">
            <Transition
                enter-active-class="transform ease-out duration-300 transition"
                enter-from-class="translate-y-[-1rem] opacity-0 sm:translate-y-0 sm:translate-x-2"
                enter-to-class="translate-y-0 opacity-100 sm:translate-x-0"
                leave-active-class="transition ease-in duration-100"
                leave-from-class="opacity-100"
                leave-to-class="opacity-0"
            >
                <div
                    v-if="showToast"
                    class="ring-opacity-5 pointer-events-auto fixed top-24 right-6 z-[9999] w-full max-w-sm overflow-hidden rounded-2xl border border-brand-100 bg-white shadow-2xl ring-1 ring-black"
                >
                    <div class="p-4">
                        <div class="flex items-start gap-3">
                            <div class="flex-shrink-0">
                                <div
                                    class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-100"
                                >
                                    <Gift class="h-5 w-5 text-brand-600" />
                                </div>
                            </div>
                            <div class="flex-1 pt-0.5">
                                <p class="text-sm font-bold text-gray-900">
                                    {{ toastData.title }}
                                </p>
                                <p
                                    class="mt-1 text-xs leading-relaxed text-gray-500"
                                >
                                    {{ toastData.body }}
                                </p>
                            </div>
                            <button
                                @click="showToast = false"
                                class="text-gray-400 hover:text-gray-600"
                            >
                                <X class="h-4 w-4" />
                            </button>
                        </div>
                    </div>
                    <div
                        class="animate-shrink h-1 bg-brand-500"
                        style="animation-duration: 5s"
                    ></div>
                </div>
            </Transition>
        </Teleport>
    </div>
</template>

<style scoped>
@keyframes shrink {
    from {
        width: 100%;
    }
    to {
        width: 0%;
    }
}
.animate-shrink {
    animation-name: shrink;
    animation-timing-function: linear;
}
</style>
