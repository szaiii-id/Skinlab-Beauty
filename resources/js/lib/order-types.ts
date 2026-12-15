/**
 * Shared shapes for order payloads coming from the backend
 * (admin listing/show, customer orders, checkout summary).
 * String-backed enum fields stay `string` here: Inertia serializes
 * backed enums to their values.
 */

export interface OrderUser {
    id: number;
    name: string;
    email: string;
    phone_number?: string | null;
}

export interface OrderRegion {
    name?: string;
}

export interface OrderShippingAddress {
    receiver_name?: string;
    phone_number?: string;
    full_address?: string;
    postal_code?: string;
    province?: OrderRegion | null;
    city?: OrderRegion | null;
    district?: OrderRegion | null;
}

export interface OrderItemRow {
    id: number;
    product_name: string;
    variant_name?: string | null;
    quantity: number;
    price: number | string;
    subtotal: number | string;
    product_variant?: {
        id?: number;
        name?: string;
        image_url?: string | null;
        product?: {
            id?: number;
            name?: string;
            image_url?: string | null;
        } | null;
    } | null;
}

export interface AdminOrderTableRow {
    id: number;
    order_number: string;
    order_status: string;
    payment_status?: string;
    total_amount: number | string;
    created_at: string;
    shipping_tracking_number?: string | null;
    shipping_courier?: string | null;
    resi_number?: string | null;
    user?: OrderUser | null;
    items?: OrderItemRow[];
}

export interface AdminOrderPaginator {
    data: AdminOrderTableRow[];
    links: { url: string | null; label: string; active: boolean }[];
    total?: number;
    from?: number | null;
    to?: number | null;
}

export interface RecentOrderRow {
    id: number;
    order_number: string;
    order_status: string;
    payment_status?: string;
    total_amount: number | string;
    created_at: string;
    shipping_tracking_number?: string | null;
    resi_number?: string | null;
    payment_method?: string;
    snap_token?: string | null;
    items?: OrderItemRow[];
}

export type AdminOrderDetailFull = {
    id: number;
    order_number: string;
    order_status: string;
    payment_status: string;
    payment_method: string;
    subtotal: number | string;
    shipping_cost: number | string;
    discount_amount: number | string;
    voucher_code?: string | null;
    total_amount: number | string;
    notes?: string | null;
    shipping_courier?: string | null;
    shipping_tracking_number?: string | null;
    shipping_label_url?: string | null;
    resi_number?: string | null;
    created_at: string;
    user?: OrderUser | null;
    shippingAddress?: OrderShippingAddress | null;
    shipping_address?: OrderShippingAddress | null;
    items: OrderItemRow[];
    cancellation?: Record<string, unknown> | null;
    returns?: Record<string, unknown>[];
};

export interface CheckoutCartItem {
    id?: number;
    variant_id?: number;
    name?: string;
    product_name?: string;
    variant_name?: string;
    volume?: string;
    image_url?: string | null;
    price: number | string;
    quantity: number;
    subtotal?: number | string;
    stock?: number;

    brand?: string;
    has_discount?: boolean;
    original_price?: number | string;
}

export interface CheckoutVoucher {
    id?: number;
    code: string;
    reward: {
        name?: string;
        type?: string;
        value?: number | string;
        min_spend?: number | string;
    };
}
