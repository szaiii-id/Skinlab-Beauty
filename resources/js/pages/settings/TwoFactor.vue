<script setup lang="ts">
import { useTwoFactorAuth } from '@/composables/useTwoFactorAuth';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { confirm, disable, enable } from '@/routes/two-factor';
import { Head, useForm } from '@inertiajs/vue3';
import {
    Check,
    Copy,
    LoaderCircle,
    ShieldCheck,
    ShieldOff,
} from 'lucide-vue-next';
import { onMounted, ref } from 'vue';

defineOptions({ layout: SettingsLayout });

const props = defineProps<{
    twoFactorEnabled: boolean;
    requiresConfirmation: boolean;
}>();

const {
    qrCodeSvg,
    manualSetupKey,
    recoveryCodesList,
    errors,
    hasSetupData,
    clearSetupData,
    clearErrors,
    clearTwoFactorAuthData,
    fetchSetupData,
    fetchRecoveryCodes,
} = useTwoFactorAuth();

const showSetupModal = ref(props.twoFactorEnabled ? false : false);
const copied = ref(false);

const twoFactorForm = useForm({});
const confirmForm = useForm({ code: '' });

const enabling = ref(false);
const confirming = ref(false);
const disabling = ref(false);

const startSetup = () => {
    enabling.value = true;
    clearErrors();

    twoFactorForm.post(enable.url(), {
        preserveScroll: true,
        onSuccess: async () => {
            showSetupModal.value = true;
            await fetchSetupData();
        },
        onError: () => clearSetupData(),
        onFinish: () => {
            enabling.value = false;
        },
    });
};

const confirmTwoFactor = () => {
    confirming.value = true;

    confirmForm.post(confirm.url(), {
        preserveScroll: true,
        onSuccess: async () => {
            showSetupModal.value = false;
            clearSetupData();
            await fetchRecoveryCodes();
        },
        onError: () => confirmForm.reset('code'),
        onFinish: () => {
            confirming.value = false;
        },
    });
};

const disableTwoFactor = () => {
    disabling.value = true;

    twoFactorForm.delete(disable.url(), {
        preserveScroll: true,
        onSuccess: () => {
            showSetupModal.value = false;
            clearTwoFactorAuthData();
        },
        onFinish: () => {
            disabling.value = false;
        },
    });
};

const copySetupKey = async () => {
    if (!manualSetupKey.value) {
        return;
    }

    await navigator.clipboard.writeText(manualSetupKey.value);
    copied.value = true;
    window.setTimeout(() => (copied.value = false), 2000);
};

onMounted(async () => {
    if (props.twoFactorEnabled) {
        await fetchRecoveryCodes();
    }
});
</script>

<template>
    <Head title="Autentikasi dua faktor" />

    <div class="space-y-6">
        <header>
            <h2 class="text-lg font-semibold text-foreground">
                Autentikasi dua faktor
            </h2>
            <p class="mt-1 max-w-prose text-sm text-muted-foreground">
                Tambahkan lapisan keamanan kedua. Setelah aktif, Anda diminta
                kode dari aplikasi autentikator setiap kali masuk.
            </p>
        </header>

        <div
            v-if="errors.length > 0"
            class="rounded-md border border-destructive/40 bg-destructive/5 p-4 text-sm text-destructive"
            role="alert"
        >
            <p v-for="error in errors" :key="error">{{ error }}</p>
        </div>

        <div class="rounded-lg border border-border p-5">
            <div class="flex items-start gap-3">
                <ShieldCheck
                    v-if="twoFactorEnabled"
                    class="mt-0.5 size-5 text-emerald-600"
                    aria-hidden="true"
                />
                <ShieldOff
                    v-else
                    class="mt-0.5 size-5 text-muted-foreground"
                    aria-hidden="true"
                />

                <div class="min-w-0 flex-1">
                    <p class="font-medium text-foreground">
                        {{
                            twoFactorEnabled
                                ? 'Autentikasi dua faktor aktif'
                                : 'Autentikasi dua faktor belum aktif'
                        }}
                    </p>
                    <p class="mt-1 text-sm text-muted-foreground">
                        {{
                            twoFactorEnabled
                                ? 'Akun Anda terlindungi dengan kode dari aplikasi autentikator.'
                                : 'Kami menyarankan mengaktifkannya agar akun tetap aman meski kata sandi diketahui orang lain.'
                        }}
                    </p>

                    <button
                        v-if="!twoFactorEnabled"
                        type="button"
                        class="mt-4 inline-flex min-h-11 items-center gap-2 rounded-md bg-primary px-5 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90 disabled:opacity-60"
                        :disabled="enabling"
                        @click="startSetup"
                    >
                        <LoaderCircle
                            v-if="enabling"
                            class="size-4 animate-spin"
                            aria-hidden="true"
                        />
                        Aktifkan
                    </button>

                    <button
                        v-else
                        type="button"
                        class="mt-4 inline-flex min-h-11 items-center gap-2 rounded-md border border-destructive/40 px-5 text-sm font-medium text-destructive transition-colors hover:bg-destructive/5 disabled:opacity-60"
                        :disabled="disabling"
                        @click="disableTwoFactor"
                    >
                        <LoaderCircle
                            v-if="disabling"
                            class="size-4 animate-spin"
                            aria-hidden="true"
                        />
                        Nonaktifkan
                    </button>
                </div>
            </div>
        </div>

        <section
            v-if="showSetupModal"
            class="space-y-5 rounded-lg border border-border p-5"
            aria-live="polite"
        >
            <div>
                <h3 class="font-medium text-foreground">Pindai kode QR</h3>
                <p class="mt-1 text-sm text-muted-foreground">
                    Buka aplikasi autentikator (Google Authenticator, 1Password,
                    Authy), lalu pindai kode ini.
                </p>
            </div>

            <div
                v-if="qrCodeSvg"
                class="w-fit rounded-md bg-white p-3"
                v-html="qrCodeSvg"
            />

            <div v-if="manualSetupKey" class="space-y-2">
                <p class="text-sm text-muted-foreground">
                    Tidak bisa memindai? Masukkan kunci ini secara manual:
                </p>
                <div class="flex flex-wrap items-center gap-2">
                    <code
                        class="rounded bg-muted px-3 py-2 font-mono text-sm break-all text-foreground"
                    >
                        {{ manualSetupKey }}
                    </code>
                    <button
                        type="button"
                        class="inline-flex min-h-11 items-center gap-2 rounded-md border border-border px-4 text-sm font-medium text-foreground hover:bg-muted"
                        @click="copySetupKey"
                    >
                        <Check
                            v-if="copied"
                            class="size-4"
                            aria-hidden="true"
                        />
                        <Copy v-else class="size-4" aria-hidden="true" />
                        {{ copied ? 'Tersalin' : 'Salin' }}
                    </button>
                </div>
            </div>

            <form
                v-if="requiresConfirmation"
                class="space-y-3"
                @submit.prevent="confirmTwoFactor"
            >
                <label
                    for="two-factor-code"
                    class="block text-sm font-medium text-foreground"
                >
                    Kode 6 digit dari aplikasi
                </label>
                <input
                    id="two-factor-code"
                    v-model="confirmForm.code"
                    type="text"
                    inputmode="numeric"
                    autocomplete="one-time-code"
                    maxlength="6"
                    class="min-h-11 w-full max-w-48 rounded-md border border-border bg-background px-3 font-mono text-foreground focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                />
                <p
                    v-if="confirmForm.errors.code"
                    class="text-sm text-destructive"
                >
                    {{ confirmForm.errors.code }}
                </p>

                <button
                    type="submit"
                    class="inline-flex min-h-11 items-center gap-2 rounded-md bg-primary px-5 text-sm font-medium text-primary-foreground hover:bg-primary/90 disabled:opacity-60"
                    :disabled="confirming || !hasSetupData"
                >
                    <LoaderCircle
                        v-if="confirming"
                        class="size-4 animate-spin"
                        aria-hidden="true"
                    />
                    Konfirmasi
                </button>
            </form>
        </section>

        <section
            v-if="twoFactorEnabled && recoveryCodesList.length > 0"
            class="space-y-3 rounded-lg border border-border p-5"
        >
            <div>
                <h3 class="font-medium text-foreground">Kode pemulihan</h3>
                <p class="mt-1 text-sm text-muted-foreground">
                    Simpan kode ini di tempat aman. Setiap kode hanya dapat
                    dipakai sekali.
                </p>
            </div>

            <ul class="grid gap-2 sm:grid-cols-2">
                <li
                    v-for="code in recoveryCodesList"
                    :key="code"
                    class="rounded bg-muted px-3 py-2 font-mono text-sm text-foreground"
                >
                    {{ code }}
                </li>
            </ul>
        </section>
    </div>
</template>
