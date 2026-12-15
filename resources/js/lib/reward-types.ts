/**
 * Shared shapes for reward/member payloads (mirrors the Reward and
 * UserReward models as serialized by the backend).
 */

export interface RewardRow {
    id: number;
    name: string;
    description?: string | null;
    image?: string | null;
    points_required: number;
    type: string;
    value?: number | string | null;
    min_spend?: number | string;
    stock: number;
    max_per_user?: number;
    validity_days?: number;
    is_claim_only?: boolean;
    is_active?: boolean;
}

export interface UserVoucherRow {
    id: number;
    code: string;
    is_used?: boolean;
    expires_at?: string | null;
    created_at?: string;
    reward?: { name?: string } | null;
}

export interface PointHistoryRow {
    id: number;
    amount: number;
    description?: string | null;
    source_type?: string | null;
    created_at?: string;
}

export interface MemberCardUser {
    id: number;
    name: string;
    email?: string;
    current_points?: number;
    membership?: { tier?: string; total_spend?: number | string } | null;
}
