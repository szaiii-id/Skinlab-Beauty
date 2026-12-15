<?php

namespace Tests\Feature\Domain;

use App\Exports\Reports\Sales\SalesReportExport;
use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class ReportExportTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::create([
            'name' => 'Super Admin',
            'email' => 'export-admin@example.test',
            'password' => 'password123',
            'role' => Admin::ROLE_SUPER_ADMIN,
            'is_active' => true,
        ]);
    }

    public function test_export_downloads_sales_workbook_for_the_requested_period(): void
    {
        Excel::fake();

        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.reports.export', [
                'start_date' => '2026-12-01',
                'end_date' => '2026-12-31',
            ]))
            ->assertOk();

        Excel::assertDownloaded(
            'laporan-penjualan-2026-12-01-sampai-2026-12-31.xlsx',
            fn ($export) => $export instanceof SalesReportExport,
        );
    }

    public function test_export_defaults_to_current_month_without_dates(): void
    {
        Excel::fake();

        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.reports.export'))
            ->assertOk();

        Excel::assertDownloaded(
            'laporan-penjualan-'.now()->startOfMonth()->format('Y-m-d').'-sampai-'.now()->endOfMonth()->format('Y-m-d').'.xlsx',
            fn ($export) => $export instanceof SalesReportExport,
        );
    }
}
