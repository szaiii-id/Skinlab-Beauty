<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ArrowLeft, Check, CheckCircle2, ChevronRight } from 'lucide-vue-next';
import { ref } from 'vue';

const emit = defineEmits(['completed', 'back']);

// Data Quiz (English)
const questions = [
    {
        id: 1,
        text: 'How does your skin feel after washing your face?',
        options: [
            { val: 'A', label: 'Tight and dry' },
            { val: 'B', label: 'Clean and comfortable' },
            { val: 'C', label: 'Clean but gets oily quickly' },
            { val: 'D', label: 'Dry on cheeks, oily on T-zone' },
        ],
    },
    {
        id: 2,
        text: 'How often does your face look shiny/oily?',
        options: [
            { val: 'A', label: 'Almost never' },
            { val: 'B', label: 'Sometimes' },
            { val: 'C', label: 'Often, all over the face' },
            { val: 'D', label: 'Only on nose/forehead' },
        ],
    },
    {
        id: 3,
        text: 'How do your pores look?',
        options: [
            { val: 'A', label: 'Very small / invisible' },
            { val: 'B', label: 'Normal' },
            { val: 'C', label: 'Large and visible' },
            { val: 'D', label: 'Large only on T-zone' },
        ],
    },
];

const concernsList = [
    'Acne',
    'Acne Scars',
    'Dullness',
    'Aging / Wrinkles',
    'Dry / Flaky',
    'Sensitive',
    'Blackheads',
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
                    class="h-2 bg-rose-500 transition-all duration-500 ease-out"
                    :style="{
                        width: `${(currentStep / (questions.length + 1)) * 100}%`,
                    }"
                ></div>
            </div>

            <div class="p-8 md:p-10">
                <div v-if="currentStep < questions.length">
                    <span
                        class="mb-3 block text-xs font-bold tracking-wider text-rose-600 uppercase"
                    >
                        Question {{ currentStep + 1 }} of {{ questions.length }}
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
                                    ? 'border-rose-500 bg-rose-50 text-rose-700 ring-1 ring-rose-500'
                                    : 'border-gray-200 text-gray-600 hover:border-rose-300 hover:bg-gray-50'
                            "
                        >
                            <span class="text-lg">{{ opt.label }}</span>
                            <CheckCircle2
                                v-if="
                                    form.answers[questions[currentStep].id] ===
                                    opt.val
                                "
                                class="h-4 w-4 text-rose-600"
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
                            <ArrowLeft class="h-4 w-4" /> Back
                        </button>
                    </div>
                </div>

                <div v-else>
                    <h2 class="mb-2 text-2xl font-light text-gray-900">
                        What are your main skin concerns?
                    </h2>
                    <p class="mb-6 text-gray-500">
                        Select the issues you want to address.
                    </p>

                    <div class="mb-6 grid grid-cols-2 gap-4 md:grid-cols-3">
                        <label
                            v-for="concern in concernsList"
                            :key="concern"
                            class="relative cursor-pointer"
                        >
                            <input
                                type="checkbox"
                                :value="concern"
                                v-model="form.concerns"
                                class="peer sr-only"
                            />
                            <div
                                class="rounded-xl border border-gray-200 p-4 text-center font-medium text-gray-600 transition-all peer-checked:border-rose-500 peer-checked:bg-rose-50 peer-checked:text-rose-700 peer-checked:ring-1 peer-checked:ring-rose-500 hover:bg-gray-50"
                            >
                                {{ concern }}
                            </div>
                        </label>
                    </div>

                    <div class="mb-8">
                        <label
                            class="mb-2 block text-sm font-medium text-gray-700"
                            >Any other concerns? (Optional)</label
                        >
                        <textarea
                            v-model="form.custom_concern"
                            rows="2"
                            class="w-full rounded-xl border-gray-200 p-3 text-sm shadow-sm focus:border-rose-500 focus:ring-rose-500"
                            placeholder="Example: I feel bumpiness on my forehead..."
                        ></textarea>
                        <p class="mt-1 text-xs text-gray-400">
                            Our system will match keywords from your input.
                        </p>
                    </div>

                    <div
                        class="flex items-center justify-between border-t border-gray-100 pt-6"
                    >
                        <button
                            @click="currentStep--"
                            class="font-medium text-gray-500 hover:text-gray-900"
                        >
                            Back
                        </button>
                        <button
                            @click="submit"
                            :disabled="
                                form.processing ||
                                (form.concerns.length === 0 &&
                                    !form.custom_concern)
                            "
                            class="inline-flex items-center rounded-lg bg-rose-600 px-8 py-3 font-semibold text-white transition-colors hover:bg-rose-700 disabled:opacity-50"
                        >
                            See Results
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div
            class="flex min-h-[60vh] animate-in flex-col overflow-hidden rounded-[2rem] border border-gray-100 bg-white shadow-sm duration-300 slide-in-from-bottom md:hidden"
        >
            <div class="h-1.5 w-full bg-gray-100">
                <div
                    class="h-1.5 bg-rose-500 transition-all duration-300 ease-linear"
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
                        class="rounded-full bg-rose-50 px-2 py-1 text-[10px] font-bold tracking-widest text-rose-600 uppercase"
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
                                    ? 'border-rose-500 bg-rose-50 text-rose-800 shadow-sm'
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
                                        ? 'border-rose-500 bg-rose-500'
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
                        Skin Concerns
                    </h2>
                    <p class="mb-5 text-sm text-gray-500">
                        Select what applies to you.
                    </p>

                    <div class="mb-6 grid grid-cols-2 gap-3">
                        <label
                            v-for="concern in concernsList"
                            :key="concern"
                            class="group relative cursor-pointer"
                        >
                            <input
                                type="checkbox"
                                :value="concern"
                                v-model="form.concerns"
                                class="peer sr-only"
                            />
                            <div
                                class="rounded-xl border border-gray-200 bg-white p-3 text-center text-xs font-bold text-gray-600 shadow-sm transition-all peer-checked:border-rose-500 peer-checked:bg-rose-50 peer-checked:text-rose-700 active:scale-95"
                            >
                                {{ concern }}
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
                            class="w-full rounded-xl border-gray-200 bg-gray-50 p-3 text-sm transition-colors focus:border-rose-500 focus:bg-white focus:ring-rose-500"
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
                            class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-rose-500 to-pink-600 py-3 font-bold text-white shadow-lg shadow-rose-200 transition-all active:scale-95 disabled:opacity-50 disabled:shadow-none"
                        >
                            Analyze Now <ChevronRight class="h-4 w-4" />
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
