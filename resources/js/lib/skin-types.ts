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

/** Indonesian display label for a stored skin-type value (any casing/spelling). */
const SKIN_TYPE_LABELS: Record<string, string> = {
    'dry skin': 'Kering',
    dry: 'Kering',
    'normal skin': 'Normal',
    normal: 'Normal',
    'oily skin': 'Berminyak',
    oily: 'Berminyak',
    'combination skin': 'Kombinasi',
    combination: 'Kombinasi',
    'sensitive skin': 'Sensitif',
    sensitive: 'Sensitif',
};

export function skinTypeLabel(value?: string | null): string {
    if (!value) {
        return 'Belum dianalisis';
    }

    return SKIN_TYPE_LABELS[value.trim().toLowerCase()] ?? value;
}

/** Indonesian display label for a canonical concern tag stored on profiles/products. */
const SKIN_CONCERN_LABELS: Record<string, string> = {
    Acne: 'Jerawat',
    'Acne Scars': 'Bekas jerawat',
    Dullness: 'Kulit kusam',
    Aging: 'Penuaan',
    'Anti Aging': 'Anti-penuaan',
    'Aging / Wrinkles': 'Penuaan / kerutan',
    'Dark Spots': 'Noda hitam',
    'Dark Circles': 'Mata panda',
    Pores: 'Pori besar',
    Redness: 'Kemerahan',
    Sensitive: 'Sensitif',
    Blackheads: 'Komedo',
    Texture: 'Tekstur kasar',
};

export function skinConcernLabel(value: string): string {
    return SKIN_CONCERN_LABELS[value] ?? value;
}
