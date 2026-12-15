/**
 * Shipping-rate payloads (RajaOngkir/Komerce calculate API, formatted
 * by ShipmentRatesService and consumed by checkout UI).
 */
export interface ShippingRate {
    id?: string;
    courier_name: string;
    service_type?: string;
    duration?: string;
    price: number | string;
    description?: string;
}
