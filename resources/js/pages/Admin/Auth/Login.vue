<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

// 1. Initialize Form State
const form = useForm({
    email: '',
    password: '',
});

// 2. Local State
const showPassword = ref(false);
const clientErrors = ref({ email: '', password: '' });

// 3. Client-side Validation
const validateForm = () => {
    let isValid = true;
    clientErrors.value.email = '';
    clientErrors.value.password = '';

    if (!form.email) {
        clientErrors.value.email = 'Official email is required.';
        isValid = false;
    }

    if (!form.password) {
        clientErrors.value.password = 'Password is required.';
        isValid = false;
    }

    return isValid;
};

// 4. Submit Handler
const submit = () => {
    if (!validateForm()) return;

    form.post(route('admin.login.submit'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Admin Portal Access" />

    <div
        class="relative flex min-h-screen items-center justify-center overflow-hidden bg-gradient-to-br from-pink-50 to-rose-100"
    >
        <div
            class="pointer-events-none absolute top-0 left-0 z-0 h-full w-full overflow-hidden"
        >
            <div
                class="animate-pulse-slow absolute -top-[20%] -left-[10%] h-[50%] w-[50%] rounded-full bg-pink-300/20 blur-3xl"
            ></div>
            <div
                class="animate-pulse-slow absolute top-[40%] -right-[10%] h-[40%] w-[40%] rounded-full bg-rose-400/20 blur-3xl"
                style="animation-delay: 1s"
            ></div>
        </div>

        <div class="relative z-10 w-full max-w-sm px-6">
            <div
                class="group animate-fade-in-down mb-10 cursor-default text-center"
            >
                <h1
                    class="transform bg-gradient-to-r from-pink-600 to-rose-800 bg-clip-text text-3xl leading-tight font-extrabold tracking-tighter text-transparent uppercase drop-shadow-sm transition-all duration-500 group-hover:scale-105 md:text-4xl"
                >
                    SKIN LAB BEAUTY
                </h1>

                <div
                    class="relative mt-3 inline-block overflow-hidden rounded-full shadow-md transition-shadow duration-300 group-hover:shadow-lg"
                >
                    <div
                        class="absolute inset-0 z-10 -translate-x-[150%] bg-gradient-to-r from-transparent via-white/40 to-transparent group-hover:animate-[shimmer_1.5s_infinite]"
                    ></div>

                    <span
                        class="relative z-0 inline-block bg-gradient-to-r from-pink-600 to-rose-600 px-5 py-1.5 text-[10px] font-bold tracking-[0.3em] text-white uppercase"
                    >
                        Center
                    </span>
                </div>
            </div>

            <div
                class="animate-fade-in-up rounded-2xl border border-white/60 bg-white/80 p-8 shadow-[0_8px_30px_rgb(0,0,0,0.04)] backdrop-blur-xl"
                style="
                    animation-delay: 0.2s;
                    opacity: 0;
                    animation-fill-mode: forwards;
                "
            >
                <form @submit.prevent="submit" class="space-y-6">
                    <div class="space-y-1.5">
                        <label
                            for="email"
                            class="text-xs font-bold tracking-wide text-gray-500 uppercase"
                        >
                            Access ID / Email
                        </label>
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            autofocus
                            placeholder="staff@skinlabbeauty.com"
                            class="w-full rounded-xl border bg-white px-4 py-3 text-sm font-medium text-gray-900 shadow-sm transition-all duration-200 outline-none placeholder:text-gray-400"
                            :class="[
                                form.errors.email || clientErrors.email
                                    ? 'border-red-500 focus:border-red-500 focus:ring-4 focus:ring-red-500/10'
                                    : 'border-pink-100 hover:border-pink-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10',
                            ]"
                        />
                        <p
                            v-if="form.errors.email || clientErrors.email"
                            class="ml-1 text-xs font-bold text-red-500"
                        >
                            {{ form.errors.email || clientErrors.email }}
                        </p>
                    </div>

                    <div class="space-y-1.5">
                        <label
                            for="password"
                            class="text-xs font-bold tracking-wide text-gray-500 uppercase"
                        >
                            Secure Key
                        </label>
                        <div class="relative">
                            <input
                                id="password"
                                v-model="form.password"
                                :type="showPassword ? 'text' : 'password'"
                                placeholder="••••••••"
                                class="w-full rounded-xl border bg-white px-4 py-3 pr-10 text-sm font-medium text-gray-900 shadow-sm transition-all duration-200 outline-none placeholder:text-gray-400"
                                :class="[
                                    form.errors.password ||
                                    clientErrors.password
                                        ? 'border-red-500 focus:border-red-500 focus:ring-4 focus:ring-red-500/10'
                                        : 'border-pink-100 hover:border-pink-300 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10',
                                ]"
                            />
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 transition-colors hover:text-pink-600 focus:outline-none"
                            >
                                <svg
                                    v-if="showPassword"
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                    />
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                                    />
                                </svg>
                                <svg
                                    v-else
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L7.757 7.757M9.878 9.878l2.121-2.121"
                                    />
                                </svg>
                            </button>
                        </div>
                        <p
                            v-if="form.errors.password || clientErrors.password"
                            class="ml-1 text-xs font-bold text-red-500"
                        >
                            {{ form.errors.password || clientErrors.password }}
                        </p>
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="group relative mt-2 w-full overflow-hidden rounded-xl p-[1px] focus:ring-2 focus:ring-pink-500 focus:ring-offset-2 focus:outline-none"
                    >
                        <span
                            class="absolute inset-0 bg-gradient-to-r from-pink-600 to-rose-600 transition-all duration-300 group-hover:from-pink-500 group-hover:to-rose-500"
                        ></span>
                        <div
                            class="relative flex h-full w-full items-center justify-center bg-transparent px-4 py-3.5"
                        >
                            <svg
                                v-if="form.processing"
                                class="mr-2 -ml-1 h-5 w-5 animate-spin text-white"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                            >
                                <circle
                                    class="opacity-25"
                                    cx="12"
                                    cy="12"
                                    r="10"
                                    stroke="currentColor"
                                    stroke-width="4"
                                ></circle>
                                <path
                                    class="opacity-75"
                                    fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                ></path>
                            </svg>

                            <span
                                class="text-sm font-bold tracking-widest text-white uppercase"
                            >
                                {{ form.processing ? 'Verifying...' : 'Login' }}
                            </span>
                        </div>
                    </button>
                </form>
            </div>

            <div
                class="animate-fade-in-up mt-8 text-center"
                style="
                    animation-delay: 0.4s;
                    opacity: 0;
                    animation-fill-mode: forwards;
                "
            >
                <p
                    class="text-[10px] font-medium tracking-wider text-gray-500 uppercase"
                >
                    Restricted Area &bullet; Authorized Access Only
                </p>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* ANIMATIONS */
@keyframes fade-in-down {
    0% {
        opacity: 0;
        transform: translateY(-20px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}
.animate-fade-in-down {
    animation: fade-in-down 0.8s ease-out forwards;
}

@keyframes fade-in-up {
    0% {
        opacity: 0;
        transform: translateY(20px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}
.animate-fade-in-up {
    animation: fade-in-up 0.8s ease-out forwards;
}

@keyframes shimmer {
    100% {
        transform: translateX(150%);
    }
}

@keyframes pulse-slow {
    0%,
    100% {
        opacity: 0.4;
        transform: scale(1);
    }
    50% {
        opacity: 0.7;
        transform: scale(1.05);
    }
}
.animate-pulse-slow {
    animation: pulse-slow 8s infinite ease-in-out;
}
</style>
