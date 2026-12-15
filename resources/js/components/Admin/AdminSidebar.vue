<script setup lang="ts">
import AdminSidebarLink from '@/components/Admin/AdminSidebarLink.vue';
import { useAdminSidebar } from '@/composables/useAdminSidebar';

const { counts, can, sidebarNav, handleScroll, isActive } = useAdminSidebar();
</script>

<template>
    <aside
        class="sticky top-0 z-30 hidden h-screen w-72 flex-col border-r border-gray-100 bg-white font-sans shadow-[4px_0_24px_rgba(0,0,0,0.02)] md:flex"
    >
        <div
            class="flex h-24 shrink-0 items-center justify-center border-b border-gray-50 px-6"
        >
            <div class="group cursor-default text-center">
                <h1
                    class="text-xl leading-tight font-extrabold tracking-tighter text-brand-700 uppercase transition-transform duration-300 group-hover:scale-105"
                >
                    SKIN LAB BEAUTY
                </h1>
                <div class="mt-1.5 flex items-center justify-center gap-2">
                    <span class="h-px w-3 bg-gray-200"></span>
                    <span
                        class="text-[10px] font-bold tracking-[0.3em] text-gray-400 uppercase"
                    >
                        Control Center
                    </span>
                    <span class="h-px w-3 bg-gray-200"></span>
                </div>
            </div>
        </div>

        <nav
            ref="sidebarNav"
            @scroll="handleScroll"
            class="flex-1 scrollbar-thin scrollbar-thumb-brand-100 scrollbar-track-transparent space-y-8 overflow-y-auto px-4 py-6 hover:scrollbar-thumb-brand-100"
        >
            <div>
                <p
                    class="mb-3 px-4 text-[10px] font-extrabold tracking-widest text-gray-400 uppercase"
                >
                    Overview
                </p>

                <AdminSidebarLink
                    :href="route('admin.dashboard')"
                    :active="isActive('admin.dashboard')"
                    label="Dashboard"
                    comfortable
                >
                    <svg
                        class="mr-3 h-5 w-5 transition-colors"
                        :class="
                            isActive('admin.dashboard')
                                ? 'text-white'
                                : 'text-gray-400 group-hover:text-brand-700'
                        "
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"
                        ></path>
                    </svg>
                </AdminSidebarLink>
            </div>

            <div v-if="can(['super_admin', 'warehouse'])">
                <p
                    class="mb-3 px-4 text-[10px] font-extrabold tracking-widest text-gray-400 uppercase"
                >
                    Catalog & Stock
                </p>
                <div class="space-y-1">
                    <AdminSidebarLink
                        :href="route('admin.categories.index')"
                        :active="isActive('admin.categories')"
                        label="Categories"
                    >
                        <svg
                            class="mr-3 h-5 w-5 transition-colors"
                            :class="
                                isActive('admin.categories')
                                    ? 'text-white'
                                    : 'text-gray-400 group-hover:text-brand-700'
                            "
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"
                            ></path>
                        </svg>
                    </AdminSidebarLink>

                    <AdminSidebarLink
                        :href="route('admin.brands.index')"
                        :active="isActive('admin.brands')"
                        label="Brands"
                    >
                        <svg
                            class="mr-3 h-5 w-5 transition-colors"
                            :class="
                                isActive('admin.brands')
                                    ? 'text-white'
                                    : 'text-gray-400 group-hover:text-brand-700'
                            "
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"
                            ></path>
                        </svg>
                    </AdminSidebarLink>

                    <AdminSidebarLink
                        :href="route('admin.products.index')"
                        :active="isActive('admin.products')"
                        label="All Products"
                    >
                        <svg
                            class="mr-3 h-5 w-5 transition-colors"
                            :class="
                                isActive('admin.products')
                                    ? 'text-white'
                                    : 'text-gray-400 group-hover:text-brand-700'
                            "
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"
                            ></path>
                        </svg>
                    </AdminSidebarLink>

                    <AdminSidebarLink
                        :href="route('admin.stock-opname.index')"
                        :active="isActive('admin.stock-opname.')"
                        label="Stock Opname"
                    >
                        <svg
                            class="mr-3 h-5 w-5 transition-colors"
                            :class="
                                route().current('admin.stock-opname.*')
                                    ? 'text-white'
                                    : 'text-gray-400 group-hover:text-brand-700'
                            "
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"
                            />
                        </svg>
                    </AdminSidebarLink>
                </div>
            </div>

            <div v-if="can(['super_admin', 'warehouse'])">
                <p
                    class="mb-3 px-4 text-[10px] font-extrabold tracking-widest text-gray-400 uppercase"
                >
                    Sales
                </p>
                <div class="space-y-1">
                    <AdminSidebarLink
                        :href="route('admin.orders.index')"
                        :active="isActive('admin.orders')"
                        label="Orders"
                        :badge="counts.open_orders"
                    >
                        <svg
                            class="mr-3 h-5 w-5 transition-colors"
                            :class="
                                isActive('admin.orders')
                                    ? 'text-white'
                                    : 'text-gray-400 group-hover:text-brand-700'
                            "
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"
                            ></path>
                        </svg>
                    </AdminSidebarLink>
                    <AdminSidebarLink
                        :href="route('admin.returns.index')"
                        :active="isActive('admin.returns')"
                        label="Returns"
                        :badge="counts.pending_returns"
                    >
                        <svg
                            class="mr-3 h-5 w-5 transition-colors"
                            :class="
                                isActive('admin.returns')
                                    ? 'text-white'
                                    : 'text-gray-400 group-hover:text-brand-700'
                            "
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
                            ></path>
                        </svg>
                    </AdminSidebarLink>
                </div>
            </div>

            <div v-if="can(['super_admin', 'marketing'])">
                <p
                    class="mb-3 px-4 text-[10px] font-extrabold tracking-widest text-gray-400 uppercase"
                >
                    Marketing
                </p>
                <div class="space-y-1">
                    <AdminSidebarLink
                        :href="route('admin.banners.index')"
                        :active="isActive('admin.banners')"
                        label="Banners & Sliders"
                    >
                        <svg
                            class="mr-3 h-5 w-5 transition-colors"
                            :class="
                                isActive('admin.banners')
                                    ? 'text-white'
                                    : 'text-gray-400 group-hover:text-brand-700'
                            "
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                            ></path>
                        </svg>
                    </AdminSidebarLink>

                    <AdminSidebarLink
                        :href="route('admin.rewards.index')"
                        :active="isActive('admin.rewards')"
                        label="Rewards & Vouchers"
                    >
                        <svg
                            class="mr-3 h-5 w-5 transition-colors"
                            :class="
                                isActive('admin.rewards')
                                    ? 'text-white'
                                    : 'text-gray-400 group-hover:text-brand-700'
                            "
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"
                            ></path>
                        </svg>
                    </AdminSidebarLink>

                    <AdminSidebarLink
                        :href="route('admin.reviews.index')"
                        :active="isActive('admin.reviews')"
                        label="Customer Reviews"
                        :badge="counts.pending_reviews"
                    >
                        <svg
                            class="mr-3 h-5 w-5 transition-colors"
                            :class="
                                isActive('admin.reviews')
                                    ? 'text-white'
                                    : 'text-gray-400 group-hover:text-brand-700'
                            "
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"
                            ></path>
                        </svg>
                    </AdminSidebarLink>

                    <AdminSidebarLink
                        :href="route('admin.skin-analysis.index')"
                        :active="isActive('admin.skin-analysis')"
                        label="Skin Analysis"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="h-5 w-5 transition-colors"
                            :class="
                                route().current('admin.skin-analysis.*')
                                    ? 'text-white'
                                    : 'text-gray-400 group-hover:text-brand-700'
                            "
                        >
                            <path d="M22 12h-4l-3 9L9 3l-3 9H2" />
                        </svg>
                    </AdminSidebarLink>
                </div>
            </div>

            <div v-if="can(['super_admin', 'marketing'])">
                <p
                    class="mb-3 px-4 text-[10px] font-extrabold tracking-widest text-gray-400 uppercase"
                >
                    Analytics
                </p>
                <div class="space-y-1">
                    <AdminSidebarLink
                        :href="route('admin.reports.index')"
                        :active="isActive('admin.reports')"
                        label="Centralized Reports"
                    >
                        <svg
                            class="mr-3 h-5 w-5 transition-colors"
                            :class="
                                isActive('admin.reports')
                                    ? 'text-white'
                                    : 'text-gray-400 group-hover:text-brand-700'
                            "
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
                            ></path>
                        </svg>
                    </AdminSidebarLink>
                </div>
            </div>

            <div v-if="can(['super_admin', 'marketing'])">
                <p
                    class="mb-3 px-4 text-[10px] font-extrabold tracking-widest text-gray-400 uppercase"
                >
                    People
                </p>
                <div class="space-y-1">
                    <AdminSidebarLink
                        v-if="can(['super_admin', 'marketing'])"
                        :href="route('admin.customers.index')"
                        :active="isActive('admin.customers')"
                        label="Customers"
                    >
                        <svg
                            class="mr-3 h-5 w-5 transition-colors"
                            :class="
                                isActive('admin.customers')
                                    ? 'text-white'
                                    : 'text-gray-400 group-hover:text-brand-700'
                            "
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"
                            ></path>
                        </svg>
                    </AdminSidebarLink>

                    <AdminSidebarLink
                        v-if="can(['super_admin', 'marketing'])"
                        :href="route('admin.ban-requests.index')"
                        :active="isActive('admin.ban-requests')"
                        label="Ban Requests"
                        :badge="counts.pending_bans"
                    >
                        <svg
                            class="mr-3 h-5 w-5 transition-colors"
                            :class="
                                isActive('admin.ban-requests')
                                    ? 'text-white'
                                    : 'text-gray-400 group-hover:text-brand-700'
                            "
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M20.618 5.984A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016zM12 9v2m0 4h.01"
                            ></path>
                        </svg>
                    </AdminSidebarLink>

                    <AdminSidebarLink
                        v-if="can(['super_admin'])"
                        :href="route('admin.staff.index')"
                        :active="isActive('admin.staff.')"
                        label="Staff & Roles"
                    >
                        <svg
                            class="mr-3 h-5 w-5 transition-colors"
                            :class="
                                route().current('admin.staff.*')
                                    ? 'text-white'
                                    : 'text-slate-400 group-hover:text-brand-700'
                            "
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"
                            />
                        </svg>
                    </AdminSidebarLink>
                </div>
            </div>
        </nav>

        <div class="shrink-0 border-t border-gray-50 bg-gray-50/30 p-4">
            <Link
                :href="route('admin.logout')"
                method="post"
                as="button"
                class="flex w-full items-center justify-center rounded-xl border border-transparent bg-red-50 px-4 py-3 text-sm font-bold text-red-600 shadow-sm transition-all duration-200 hover:border-red-200 hover:bg-red-100"
            >
                <svg
                    class="mr-2 h-5 w-5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"
                    ></path>
                </svg>
                Sign Out
            </Link>
        </div>
    </aside>
</template>
