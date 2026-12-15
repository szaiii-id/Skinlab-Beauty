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
