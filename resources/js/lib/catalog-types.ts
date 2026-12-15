/**
 * Shared shapes for catalog payloads (mirrors the JSON produced by
 * ProductResource / ProductVariantResource on the backend).
 */

export interface CatalogCategoryRef {
    id: number;
    name: string;
    slug?: string;
}

export interface CatalogBrandRef {
    id: number;
    name: string;
    slug?: string;
}

export interface CatalogVariant {
    variant_id: number;
    id?: number;
    volume?: string | null;
    color_shade?: string | null;
    price: number | string;
    stock: number;
    image_url?: string | null;
    final_price?: number | string;
    discount_info?: { type: string; value: number } | null;
}

export interface CatalogReview {
    id: number;
    rating: number;
    comment?: string | null;
    image?: string | null;
    admin_reply?: string | null;
    reply_at?: string | null;
    created_at: string;
    updated_at?: string;
    user?: { id?: number; name: string } | null;
}

export interface CatalogProduct {
    id: number;
    slug: string;
    name: string;
    description?: string | null;
    thumbnail?: string | null;
    image_url?: string | null;
    stock?: number;
    price?: number | string;
    suitability_tags?: string[];
    tags?: string[];
    category?: CatalogCategoryRef | null;
    brand?: CatalogBrandRef | null;
    variants: CatalogVariant[];
    variants_count?: number;
    reviews?: CatalogReview[];
    rating?: number | string;
    review_count?: number;
}

export interface Paginator<T> {
    data: T[];
    links: { url: string | null; label: string; active: boolean }[];
    current_page: number;
    last_page?: number;
    total?: number;
    per_page?: number;
    from?: number | null;
    to?: number | null;
}

export interface SearchSuggestion {
    id: number;
    name: string;
    slug: string;
    image_url?: string | null;
    price?: number | string;
    variants?: { price?: number | string }[];
}

/** Variant row as edited in the admin product form. */
export interface AdminVariantForm {
    variant_id?: number;
    id?: number;
    volume: string;
    volume_val: string;
    volume_unit: string;
    color_shade?: string | null;
    price: number | string;
    stock: number | string;
    sku?: string;
    image_url?: string | null;
    image_file: File | null;
    preview?: string | null;
}

/** Product payload for the admin create/edit form (model-backed). */
export interface AdminProductEdit {
    id: number;
    name: string;
    description?: string | null;
    brand_id?: number | string;
    category_id?: number | string;
    thumbnail?: string | null;
    image_url?: string | null;
    stock?: number;
    suitability_tags?: string[];
    variants?: CatalogVariant[];
}

/** Field shape of the admin product create/edit Inertia form. */
export interface AdminProductFormData {
    _method: string;
    id: number | null;
    name: string;
    description: string;
    brand_id: number | string;
    category_id: number | string;
    suitability_tags: string[];
    thumbnail: File | null;
    variants: AdminVariantForm[];
}
