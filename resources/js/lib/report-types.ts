/**
 * Report payload shapes.
 *
 * The backend builds a different aggregate array per tab
 * (sales/inventory/customers/loyalty/operations/audit), so the
 * shared container is an open record; section components narrow
 * the fields they read.
 */
export type ReportData = Record<string, any>;

export interface ReportFilters {
    tab?: string;
    start_date?: string | null;
    end_date?: string | null;
}

export interface ReportUser {
    name: string;
    email?: string;
}
