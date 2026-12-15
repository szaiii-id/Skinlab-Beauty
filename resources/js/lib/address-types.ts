/**
 * Shared shapes for address book payloads and region lookups.
 */

export interface RegionRef {
    code?: string;
    name?: string;
}

export interface UserAddressRow {
    id: number;
    receiver_name: string;
    phone_number: string;
    province_code: string;
    city_code: string;
    district_code: string;
    full_address: string;
    postal_code: string;
    type: string;
    is_default: boolean;
    latitude?: number | null;
    longitude?: number | null;
    komerce_destination_id?: number | null;
    province?: RegionRef | null;
    city?: RegionRef | null;
    district?: RegionRef | null;
}

export interface AddressPayload {
    receiver_name: string;
    phone_number: string;
    province_code: string;
    city_code: string;
    district_code: string;
    full_address: string;
    postal_code: string;
    type: string;
    is_default: boolean;
    latitude?: number | null;
    longitude?: number | null;
}

export interface RegionOption {
    code: string;
    name: string;
}

/** Location payload emitted by MapPicker after a pin/search selection. */
export interface SelectedLocation {
    lat: number;
    lng: number;
    address: string;
    postal_code?: string | null;
}
