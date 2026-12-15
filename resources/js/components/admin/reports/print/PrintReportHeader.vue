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
        class="flex items-center justify-between border-b border-brand-100 px-12 py-10"
        :class="
            activeTab === 'inventory'
                ? 'bg-slate-900 text-white'
                : 'bg-[#FFF0F5]'
        "
    >
        <div>
            <div class="mb-2 flex items-center gap-3">
                <span
                    class="rounded-sm px-2 py-1 text-[10px] font-bold tracking-[0.2em] uppercase"
                    :class="
                        activeTab === 'inventory'
                            ? 'bg-slate-700 text-slate-300'
                            : 'bg-brand-600 text-white'
                    "
                >
                    OFFICIAL REPORT
                </span>
            </div>
            <h1
                class="mb-3 font-serif text-4xl tracking-tight"
                :class="
                    activeTab === 'inventory' ? 'text-white' : 'text-brand-700'
                "
            >
                {{ reportTitle }}
            </h1>
            <p class="mb-4 text-sm italic opacity-80">
                {{ reportSubtitle }}
            </p>

            <div class="flex items-center gap-6 text-sm opacity-70">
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
            class="border-opacity-20 rounded-2xl border-2 bg-white/40 p-2 shadow-sm backdrop-blur-sm"
            :class="
                activeTab === 'inventory'
                    ? 'border-slate-500'
                    : 'border-brand-700'
            "
        >
            <img
                src="/images/logo.png"
                alt="Skin Lab"
                class="h-20 w-auto rounded-xl object-contain opacity-90 mix-blend-multiply"
            />
        </div>
    </div>
</template>
