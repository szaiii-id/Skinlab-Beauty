/**
 * Shared shapes for admin moderation payloads (ban requests,
 * customers, returns, reviews).
 */
import type { OrderItemRow, OrderUser } from '@/lib/order-types';

export interface AdminSummaryUser {
    id: number;
    name: string;
    role: string;
    is_super_admin: boolean;
    is_active?: boolean;
    can_request_ban?: boolean;
}

export interface BanRequestRow {
    id: number;
    status: string;
    reason: string;
    description?: string | null;
    // BanRequest model casts evidence to array (object with notes/files).
    evidence?: { notes?: string; [key: string]: unknown } | null;
    review_notes?: string | null;
    created_at: string;
    reviewed_at?: string | null;
    user?: { id: number; name: string; email?: string } | null;
    requester?: { id: number; name: string; role?: string } | null;
    reviewer?: { id: number; name: string; role?: string } | null;
}

export interface AdminCustomerRow {
    id: number;
    name: string;
    email: string;
    phone_number?: string | null;
    created_at: string;
    is_banned: boolean;
    banned_at?: string | null;
    ban_reason?: string | null;
    current_points: number;
    orders_count: number;
    completed_orders_count: number;
    orders_sum_total_amount: number | string;
    last_order_date?: string | null;
}

export interface ReturnOrderSummary {
    id: number;
    order_number?: string;
    total_amount?: number | string;
    order_status?: string;
    payment_status?: string;
    payment_method?: string | null;
    created_at?: string;
    user?: OrderUser | null;
    items?: OrderItemRow[];
}

export interface ReturnRequestRow {
    id: number;
    status: string;
    reason: string;
    description: string;
    solution: string;
    evidence_file: string;
    admin_note?: string | null;
    is_restocked?: boolean;
    created_at: string;
    order_id?: number;
    order?: ReturnOrderSummary | null;
    user?: OrderUser | null;
}

export interface AdminReviewRow {
    id: number;
    rating: number;
    comment?: string | null;
    image?: string | null;
    is_hidden: boolean;
    admin_reply?: string | null;
    reply_at?: string | null;
    created_at: string;
    user?: { id?: number; name: string } | null;
    product?: {
        id?: number;
        name?: string;
        image_url?: string | null;
        thumbnail?: string | null;
    } | null;
}

/** Admin staff account row (AdminController@index, plain collection). */
export interface StaffRow {
    id: number;
    name: string;
    email: string;
    role: string;
    is_active: boolean;
    created_at?: string;
}

/** Stock opname session + counted items. */
export interface StockOpnameItemRow {
    id: number;
    system_qty: number;
    physical_qty?: number | null;
    variant?: {
        sku?: string;
        volume?: string;
        image_url?: string | null;
        product?: { name?: string } | null;
    } | null;
}

export interface StockOpnameRow {
    id: number;
    opname_number: string;
    opname_date?: string | null;
    status: string;
    created_by?: string | number | null;
    created_at?: string;
    items?: StockOpnameItemRow[];
}

/** Promo banner campaign (BannerController@index transform). */
export interface BannerVariantForm {
    id: number;
    discount_type: string;
    discount_value: number;
}

export interface BannerRow {
    id: number;
    title: string;
    subtitle?: string | null;
    image?: string | null;
    start_date?: string | null;
    end_date?: string | null;
    is_active?: boolean;
    status_label?: string;
    selected_variants?: Record<
        string,
        { discount_type: string; discount_value: number }
    >;
    variants?: unknown[];
}

export interface AvailableBannerVariant {
    id: number;
    full_name: string;
    price: number | string;
    thumbnail?: string | null;
}

/** Admin dashboard payloads (DashboardController@index). */
export interface DashboardSummary {
    revenue_total: number | string;
    orders_total: number;
    total_campaigns: number;
    avg_rating: number | string;
    total_customers: number;
    total_reviews: number;
}

export interface DashboardActions {
    active_opname: boolean;
    pending_returns: number;
    pending_bans: number;
    low_stock: number;
}

export interface RevenueChartData {
    labels: string[];
    data: (number | string)[];
    range: string;
}

export interface SkinStatRow {
    skin_type: string;
    total: number;
}

export interface StockLogRow {
    item: string;
    change: number;
    type: string;
    time: string;
}

export interface DashboardOrderStats {
    processing: number;
    pickup: number;
    shipped: number;
}

/** Shared Inertia props from HandleInertiaRequests (sidebar badges). */
export interface SidebarBadges {
    cart_count: number;
    wishlist_count: number;
    order_status: string | null;
    has_rewards: boolean;
    has_routine: boolean;
    has_skin_analysis: boolean;
}

/** Admin-only counters shared via Inertia `counts` prop. */
export interface AdminCounts {
    open_orders: number;
    pending_returns: number;
    pending_bans: number;
    pending_reviews: number;
    pending_messages?: number;
}

export interface ContactMessageRow {
    id: number;
    name: string;
    email: string;
    subject?: string | null;
    message: string;
    user_id?: number | null;
    status: string;
    created_at: string;
}

/** Customer dashboard stats (DashboardService::getUserStats). */
export interface CustomerDashboardStats {
    points: number;
    voucher_count: number;
    skin_type?: string | null;
    routine_progress: number;
    routine_count: string;
}

/** Database notification row as consumed by NotificationDropdown. */
export interface AppNotification {
    id: number | string;
    data: {
        title?: string;
        message?: string;
        body?: string;
        type?: string;
        time?: string;
        action_url?: string;
    };
    created_at: string;
    read_at?: string | null;
}

/** Promo banner slide (PromoBannerResource). */
export interface PromoBannerSlide {
    id: number;
    title?: string;
    subtitle?: string | null;
    image?: string | null;
}

/** Admin category/brand rows (paginated searchForAdmin results). */
export interface AdminCategoryRow {
    id: number;
    name: string;
    slug?: string;
}

export interface AdminBrandRow {
    id: number;
    name: string;
    slug?: string;
    products_count?: number;
}

/** Field shape of the banner campaign Inertia form. */
export interface BannerCampaignFormData {
    id: number | null;
    title: string;
    subtitle: string;
    start_date: string;
    end_date: string;
    image: File | null;
    products: number[];
    variants: BannerVariantForm[];
    _method: string;
}
