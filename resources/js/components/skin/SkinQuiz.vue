<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ArrowLeft, Check, CheckCircle2, ChevronRight } from 'lucide-vue-next';
import { ref } from 'vue';

const emit = defineEmits(['completed', 'back']);

// Data kuis (label tampilan Bahasa Indonesia; nilai concern tetap kanonis)
const questions = [
    {
        id: 1,
        text: 'Bagaimana rasanya kulitmu setelah cuci muka?',
        options: [
            { val: 'A', label: 'Kencang dan kering' },
            { val: 'B', label: 'Bersih dan nyaman' },
            { val: 'C', label: 'Bersih, tapi cepat berminyak' },
            { val: 'D', label: 'Kering di pipi, berminyak di zona-T' },
        ],
    },
    {
        id: 2,
        text: 'Seberapa sering wajahmu terlihat mengilap atau berminyak?',
        options: [
            { val: 'A', label: 'Hampir tidak pernah' },
            { val: 'B', label: 'Sometimes' },
            { val: 'C', label: 'Sering, di seluruh wajah' },
            { val: 'D', label: 'Hanya di hidung/dahi' },
        ],
    },
    {
        id: 3,
        text: 'Bagaimana tampilan pori-porimu?',
        options: [
            { val: 'A', label: 'Sangat kecil / tidak terlihat' },
            { val: 'B', label: 'Normal' },
            { val: 'C', label: 'Besar dan terlihat' },
            { val: 'D', label: 'Besar hanya di zona-T' },
        ],
    },
];

const concernsList = [
    { value: 'Acne', label: 'Jerawat' },
    { value: 'Acne Scars', label: 'Bekas jerawat' },
    { value: 'Dullness', label: 'Kulit kusam' },
    { value: 'Aging / Wrinkles', label: 'Penuaan / kerutan' },
    { value: 'Dry / Flaky', label: 'Kering / bersisik' },
    { value: 'Sensitive', label: 'Sensitif' },
    { value: 'Blackheads', label: 'Komedo' },
];

const currentStep = ref(0);
const form = useForm<{
    answers: Record<number, string>;
    concerns: string[];
    custom_concern: string;
}>({
    answers: {},
    concerns: [],
    custom_concern: '',
});

const selectOption = (qId: number, val: string) => {
    form.answers[qId] = val;
    if (currentStep.value < questions.length - 1) {
        setTimeout(() => currentStep.value++, 250);
    } else {
        currentStep.value++;
    }
};

const submit = () => {
    form.post(route('skin-analysis.store'), {
        onSuccess: () => emit('completed'),
        preserveScroll: true,
    });
};
</script>

<template>
    <div>
        <div
            class="animate-fade-in hidden overflow-hidden rounded-2xl border border-gray-100 bg-white shadow md:block"
        >
            <div class="h-2 w-full bg-gray-50">
                <div
                    class="h-2 bg-brand-500 transition-all duration-500 ease-out"
                    :style="{
                        width: `${(currentStep / (questions.length + 1)) * 100}%`,
                    }"
                ></div>
            </div>

            <div class="p-8 md:p-10">
                <div v-if="currentStep < questions.length">
                    <span
                        class="mb-3 block text-xs font-bold tracking-wider text-brand-600 uppercase"
                    >
                        Pertanyaan {{ currentStep + 1 }} dari
                        {{ questions.length }}
                    </span>
                    <h2 class="mb-8 text-2xl font-light text-gray-900">
                        {{ questions[currentStep].text }}
                    </h2>

                    <div class="space-y-4">
                        <button
                            v-for="opt in questions[currentStep].options"
                            :key="opt.val"
                            @click="
                                selectOption(questions[currentStep].id, opt.val)
                            "
                            class="group flex w-full items-center justify-between rounded-xl border p-5 text-left transition-all"
                            :class="
                                form.answers[questions[currentStep].id] ===
                                opt.val
                                    ? 'border-brand-500 bg-brand-50 text-brand-700 ring-1 ring-brand-500'
                                    : 'border-gray-200 text-gray-600 hover:border-brand-300 hover:bg-gray-50'
                            "
                        >
                            <span class="text-lg">{{ opt.label }}</span>
                            <CheckCircle2
                                v-if="
                                    form.answers[questions[currentStep].id] ===
                                    opt.val
                                "
                                class="h-4 w-4 text-brand-600"
                            />
                        </button>
                    </div>

                    <div
                        class="mt-8 flex justify-start border-t border-gray-100 pt-4"
                        v-if="currentStep > 0"
                    >
                        <button
                            @click="currentStep--"
                            class="flex items-center gap-2 font-medium text-gray-500 hover:text-gray-900"
                        >
                            <ArrowLeft class="h-4 w-4" /> Kembali
                        </button>
                    </div>
                </div>

                <div v-else>
                    <h2 class="mb-2 text-2xl font-light text-gray-900">
                        Apa keluhan kulit utamamu?
                    </h2>
                    <p class="mb-6 text-gray-500">
                        Pilih masalah yang ingin kamu atasi.
                    </p>

                    <div class="mb-6 grid grid-cols-2 gap-4 md:grid-cols-3">
                        <label
                            v-for="concern in concernsList"
                            :key="concern.value"
                            class="relative cursor-pointer"
                        >
                            <input
                                type="checkbox"
                                :value="concern.value"
                                v-model="form.concerns"
                                class="peer sr-only"
                            />
                            <div
                                class="rounded-xl border border-gray-200 p-4 text-center font-medium text-gray-600 transition-all peer-checked:border-brand-500 peer-checked:bg-brand-50 peer-checked:text-brand-700 peer-checked:ring-1 peer-checked:ring-brand-500 hover:bg-gray-50"
                            >
                                {{ concern.label }}
                            </div>
                        </label>
                    </div>

                    <div class="mb-8">
                        <label
                            class="mb-2 block text-sm font-medium text-gray-700"
                            >Keluhan lain?
                            <span class="font-normal text-gray-500"
                                >(Opsional)</span
                            ></label
                        >
                        <textarea
                            v-model="form.custom_concern"
                            rows="2"
                            class="w-full rounded-xl border-gray-200 p-3 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500"
                            placeholder="Contoh: terasa kasar di dahi…"
                        ></textarea>
                        <p class="mt-1 text-xs text-gray-400">
                            Sistem kami akan mencocokkan kata kunci dari
                            isianmu.
                        </p>
                    </div>

                    <div
                        class="flex items-center justify-between border-t border-gray-100 pt-6"
                    >
                        <button
                            @click="currentStep--"
                            class="font-medium text-gray-500 hover:text-gray-900"
                        >
                            Kembali
                        </button>
                        <button
                            @click="submit"
                            :disabled="
                                form.processing ||
                                (form.concerns.length === 0 &&
                                    !form.custom_concern)
                            "
                            class="inline-flex items-center rounded-lg bg-brand-600 px-8 py-3 font-semibold text-white transition-colors hover:bg-brand-700 disabled:opacity-50"
                        >
                            Lihat hasil
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div
            class="flex min-h-[60vh] animate-in flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm duration-300 slide-in-from-bottom md:hidden"
        >
            <div class="h-1.5 w-full bg-gray-100">
                <div
                    class="h-1.5 bg-brand-500 transition-all duration-300 ease-linear"
                    :style="{
                        width: `${(currentStep / (questions.length + 1)) * 100}%`,
                    }"
                ></div>
            </div>

            <div class="px-5 pt-6 pb-2">
                <div
                    v-if="currentStep < questions.length"
                    class="mb-4 flex items-center justify-between"
                >
                    <span
                        class="rounded-full bg-brand-50 px-2 py-1 text-xs font-bold tracking-widest text-brand-600 uppercase"
                    >
                        Step {{ currentStep + 1 }} / {{ questions.length + 1 }}
                    </span>
                    <button
                        v-if="currentStep > 0"
                        @click="currentStep--"
                        class="text-gray-400 hover:text-gray-600"
                    >
                        <ArrowLeft class="h-5 w-5" />
                    </button>
                </div>
            </div>

            <div class="flex flex-1 flex-col px-5 pb-8">
                <div
                    v-if="currentStep < questions.length"
                    class="flex h-full flex-col"
                >
                    <h2
                        class="mb-6 text-xl leading-tight font-bold text-gray-900"
                    >
                        {{ questions[currentStep].text }}
                    </h2>

                    <div class="flex-1 space-y-3">
                        <button
                            v-for="opt in questions[currentStep].options"
                            :key="opt.val"
                            @click="
                                selectOption(questions[currentStep].id, opt.val)
                            "
                            class="flex w-full items-center justify-between rounded-2xl border-2 p-4 text-left transition-all active:scale-[0.98]"
                            :class="
                                form.answers[questions[currentStep].id] ===
                                opt.val
                                    ? 'text-brand-800 border-brand-500 bg-brand-50 shadow-sm'
                                    : 'border-gray-100 bg-white text-gray-600 hover:bg-gray-50'
                            "
                        >
                            <span class="text-sm font-medium">{{
                                opt.label
                            }}</span>
                            <div
                                class="flex h-5 w-5 items-center justify-center rounded-full border-2 transition-colors"
                                :class="
                                    form.answers[questions[currentStep].id] ===
                                    opt.val
                                        ? 'border-brand-500 bg-brand-500'
                                        : 'border-gray-300'
                                "
                            >
                                <Check
                                    v-if="
                                        form.answers[
                                            questions[currentStep].id
                                        ] === opt.val
                                    "
                                    class="h-3 w-3 text-white"
                                />
                            </div>
                        </button>
                    </div>
                </div>

                <div v-else class="flex h-full flex-col">
                    <h2 class="mb-1 text-xl font-bold text-gray-900">
                        Keluhan Kulit
                    </h2>
                    <p class="mb-5 text-sm text-gray-500">
                        Pilih yang sesuai denganmu.
                    </p>

                    <div class="mb-6 grid grid-cols-2 gap-3">
                        <label
                            v-for="concern in concernsList"
                            :key="concern.value"
                            class="group relative cursor-pointer"
                        >
                            <input
                                type="checkbox"
                                :value="concern.value"
                                v-model="form.concerns"
                                class="peer sr-only"
                            />
                            <div
                                class="rounded-xl border border-gray-200 bg-white p-3 text-center text-xs font-bold text-gray-600 shadow-sm transition-all peer-checked:border-brand-500 peer-checked:bg-brand-50 peer-checked:text-brand-700 active:scale-95"
                            >
                                {{ concern.label }}
                            </div>
                        </label>
                    </div>

                    <div class="mb-auto">
                        <label
                            class="mb-2 block text-xs font-bold text-gray-700 uppercase"
                            >Other Concerns</label
                        >
                        <textarea
                            v-model="form.custom_concern"
                            rows="2"
                            class="w-full rounded-xl border-gray-200 bg-gray-50 p-3 text-sm transition-colors focus:border-brand-500 focus:bg-white focus:ring-brand-500"
                            placeholder="Type here..."
                        ></textarea>
                    </div>

                    <div class="mt-4 flex gap-3 border-t border-gray-100 pt-6">
                        <button
                            @click="currentStep--"
                            class="rounded-xl border border-gray-200 p-3 text-gray-500 hover:bg-gray-50"
                        >
                            <ArrowLeft class="h-5 w-5" />
                        </button>
                        <button
                            @click="submit"
                            :disabled="
                                form.processing ||
                                (form.concerns.length === 0 &&
                                    !form.custom_concern)
                            "
                            class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-brand-600 py-3 font-bold text-white shadow-lg shadow-brand-200 transition-all active:scale-95 disabled:opacity-50 disabled:shadow-none"
                        >
                            Analyze Now <ChevronRight class="h-4 w-4" />
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
