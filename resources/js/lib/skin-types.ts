/**
 * Shared shapes for skin-analysis and routine payloads.
 */

/** One formatted routine row, as produced by SkincareService::formatForFrontend. */
export interface RoutineEntry {
    id: number;
    name: string;
    image_url?: string | null;
    note?: string | null;
    step_order?: number;
    reminder_time?: string | null;
    is_reminder_active?: boolean;
    repeat_frequency?: number;
    product_id?: number | null;
    custom_product_name?: string | null;
    timezone?: string | null;
    brand_name?: string | null;
    category_name?: string | null;
    tags?: string[];
    is_completed_today?: boolean;
}

/** A single time slot within a routine group (one reminder of one product). */
export interface RoutineSlot {
    id: number;
    reminder_time?: string | null;
    is_completed_today: boolean;
    is_reminder_active: boolean;
    original_data: RoutineEntry;
}

/** Routines grouped by product (or manual name) for the routine card UI. */
export interface RoutineGroup {
    name: string;
    image_url?: string | null;
    brand_name?: string | null;
    category_name?: string | null;
    tags: string[];
    repeat_frequency?: number;
    note?: string | null;
    is_manual: boolean;
    slots: RoutineSlot[];
}

/** Catalog product option offered in the routine form dropdown. */
export interface StoreProductOption {
    id: number;
    name: string;
    image_url?: string | null;
    brand_name?: string | null;
}

/** Skin analysis profile as serialized for admin/customer views. */
export interface SkinProfileRow {
    id: number;
    user_id?: number;
    skin_type: string;
    skin_concerns: string[];
    answers_data?: Record<string, unknown> | null;
    created_at: string;
    updated_at: string;
    user?: {
        id?: number;
        name: string;
        email?: string;
    } | null;
}

/** Product shown as selected in the routine form (catalog or fallback). */
export type SelectedStoreProduct =
    | StoreProductOption
    | {
          name?: string | null;
          image_url?: string | null;
          brand_name?: string | null;
      };

/** Profile as loaded for the admin detail page (user always present). */
export type AdminSkinProfile = SkinProfileRow & {
    user: {
        id: number;
        name: string;
        email?: string;
        created_at: string;
        orders?: {
            id: number;
            order_number?: string;
            created_at: string;
            [key: string]: unknown;
        }[];
    };
};
