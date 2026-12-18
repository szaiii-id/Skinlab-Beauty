<script setup lang="ts">
import type { ReportFilters, ReportUser } from '@/lib/report-types';
import { CalendarDays, User } from 'lucide-vue-next';

/**
 * Letterhead and report title block of the printable sales
 * report (page 1 header, dark variant for the inventory tab).
 * Extracted verbatim from pages/Admin/Reports/Print/SalesPrint.vue.
 */
defineProps<{
    reportTitle: string;
    reportSubtitle: string;
    activeTab: string;
    filters: ReportFilters;
    user: ReportUser;
}>();
</script>

<template>
    <div
        class="flex flex-col gap-6 border-b border-brand-100 px-5 py-8 sm:px-8 md:flex-row md:items-center md:justify-between md:px-12 md:py-10"
        :class="
            activeTab === 'inventory'
                ? 'bg-gray-900 text-white'
                : 'bg-[#FFF0F5]'
        "
    >
        <div>
            <div class="mb-2 flex items-center gap-3">
                <span
                    class="rounded-sm px-2 py-1 text-xs font-bold tracking-[0.2em] uppercase"
                    :class="
                        activeTab === 'inventory'
                            ? 'bg-gray-700 text-gray-300'
                            : 'bg-brand-600 text-white'
                    "
                >
                    LAPORAN RESMI
                </span>
            </div>
            <h1
                class="mb-3 font-serif text-2xl tracking-tight sm:text-3xl md:text-4xl"
                :class="
                    activeTab === 'inventory' ? 'text-white' : 'text-brand-700'
                "
            >
                {{ reportTitle }}
            </h1>
            <p class="mb-4 text-sm italic opacity-80">
                {{ reportSubtitle }}
            </p>

            <div
                class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm opacity-70"
            >
                <div class="flex items-center gap-2">
                    <CalendarDays class="h-4 w-4" /><span class="font-medium"
                        >{{ filters.start_date }} — {{ filters.end_date }}</span
                    >
                </div>
                <div class="flex items-center gap-2">
                    <User class="h-4 w-4" /><span>{{ user.name }}</span>
                </div>
            </div>
        </div>
        <div
            class="self-center rounded-2xl border-2 bg-white/40 p-2 shadow-sm md:self-auto"
            :class="
                activeTab === 'inventory'
                    ? 'border-opacity-20 border-gray-500'
                    : 'border-opacity-20 border-brand-700'
            "
        >
            <img
                src="/images/logo.png"
                alt="Skin Lab"
                class="h-16 w-auto rounded-xl object-contain opacity-90 mix-blend-multiply md:h-20"
            />
        </div>
    </div>
</template>
