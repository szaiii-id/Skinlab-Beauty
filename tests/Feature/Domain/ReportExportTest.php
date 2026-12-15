<?php

namespace Tests\Feature\Domain;

use App\Exports\Reports\Sales\DailyTransactionSheet;
use App\Exports\Reports\Sales\SalesReportExport;
use App\Models\Admin;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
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

    /**
     * Generate a real workbook (no Excel::fake) and read it back, so the
     * sheets' query/mapping/styling code actually executes. The endpoint
     * tests above only prove a download was triggered; they never run
     * collection(), map(), or styles().
     */
    private function generateWorkbook(string $start, string $end): Spreadsheet
    {
        $response = Excel::download(new SalesReportExport($start, $end), 'sales-report-test.xlsx');
        $file = $response->getFile();
        $this->assertNotNull($file);
        $this->assertFileExists($file->getPathname());

        try {
            return IOFactory::load($file->getPathname());
        } finally {
            @unlink($file->getPathname());
        }
    }

    private function completedOrder(User $user, string $invoice, string $createdAt, int $total, int $shipping): Order
    {
        return Order::factory()->completed()->for($user)->create([
            'order_number' => $invoice,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
            'total_amount' => $total,
            'shipping_cost' => $shipping,
            'subtotal' => $total - $shipping,
        ]);
    }

    public function test_real_workbook_lists_only_completed_orders_in_period_with_totals(): void
    {
        $user = User::factory()->create(['name' => 'Export Buyer']);
        $product = Product::factory()->create(['name' => 'Export Product']);
        $variant = ProductVariant::factory()->for($product)->create([
            'volume' => '30ml',
            'sku' => 'EXP-001',
            'price' => 50000,
        ]);

        $first = $this->completedOrder($user, 'INV-001', '2026-12-15 10:00:00', 110000, 10000);
        $first->items()->create([
            'product_variant_id' => $variant->id,
            'product_name' => 'Export Product',
            'variant_name' => '30ml',
            'quantity' => 2,
            'price' => 50000,
            'subtotal' => 100000,
        ]);

        $second = $this->completedOrder($user, 'INV-002', '2026-12-20 09:30:00', 55000, 5000);
        $second->items()->create([
            'product_variant_id' => $variant->id,
            'product_name' => 'Export Product',
            'variant_name' => '30ml',
            'quantity' => 1,
            'price' => 50000,
            'subtotal' => 50000,
        ]);

        // Must be excluded: not completed, and outside the period.
        Order::factory()->create([
            'order_number' => 'INV-PENDING',
            'order_status' => 'pending',
            'created_at' => '2026-12-18 12:00:00',
            'total_amount' => 999000,
        ]);
        $this->completedOrder($user, 'INV-OLD', '2026-11-15 12:00:00', 777000, 7000);

        $workbook = $this->generateWorkbook('2026-12-01 00:00:00', '2026-12-31 23:59:59');

        $this->assertContains('Sales Report', $workbook->getSheetNames());
        $this->assertContains('Best Selling Products', $workbook->getSheetNames());

        $sheet = $workbook->getSheetByName('Sales Report');
        $this->assertSame('DATE TIME', $sheet->getCell('A16')->getValue());
        $this->assertSame('INVOICE NO', $sheet->getCell('B16')->getValue());
        $this->assertSame('CUSTOMER', $sheet->getCell('C16')->getValue());

        // Newest first: INV-002 on row 17, INV-001 on row 18, nothing else.
        $this->assertSame('INV-002', $sheet->getCell('B17')->getValue());
        $this->assertSame('Export Buyer', $sheet->getCell('C17')->getValue());
        $this->assertEquals(5000, $sheet->getCell('D17')->getValue());
        $this->assertEquals(55000, $sheet->getCell('E17')->getValue());
        $this->assertSame('PAID', $sheet->getCell('F17')->getValue());
        $this->assertSame('INV-001', $sheet->getCell('B18')->getValue());
        $this->assertSame(18, $sheet->getHighestRow());

        // Summary cards reflect only the two in-period completed orders.
        $this->assertStringContainsString('GROSS REVENUE', (string) $sheet->getCell('A10')->getValue());
        $this->assertStringContainsString('165.000', (string) $sheet->getCell('A10')->getValue());
        $this->assertStringContainsString('TOTAL ORDERS', (string) $sheet->getCell('B10')->getValue());
        $this->assertStringContainsString('82.500', (string) $sheet->getCell('C10')->getValue());
        $this->assertStringContainsString('15.000', (string) $sheet->getCell('D10')->getValue());

        // Product ranking aggregates quantity and revenue across orders.
        $rank = $workbook->getSheetByName('Best Selling Products');
        $this->assertSame('SKU', $rank->getCell('A1')->getValue());
        $this->assertSame('EXP-001', $rank->getCell('A2')->getValue());
        $this->assertSame('Export Product (30ml)', $rank->getCell('B2')->getValue());
        $this->assertEquals(3, $rank->getCell('C2')->getValue());
        $this->assertEquals(150000, $rank->getCell('D2')->getValue());
        $this->assertSame(2, $rank->getHighestRow());
    }

    public function test_real_workbook_handles_period_without_completed_orders(): void
    {
        $workbook = $this->generateWorkbook('2026-01-01 00:00:00', '2026-01-31 23:59:59');

        $sheet = $workbook->getSheetByName('Sales Report');
        $this->assertSame('INVOICE NO', $sheet->getCell('B16')->getValue());
        // Headings only: no data rows leaked in, summary reads zero.
        $this->assertSame(16, $sheet->getHighestRow());
        $this->assertStringContainsString('Rp 0', (string) $sheet->getCell('A10')->getValue());
    }

    public function test_daily_sheet_map_falls_back_to_guest_without_user(): void
    {
        $sheet = new DailyTransactionSheet('2026-12-01', '2026-12-31');

        $order = new Order([
            'order_number' => 'INV-GUEST',
            'shipping_cost' => 10000,
            'total_amount' => 110000,
            'payment_status' => 'paid',
        ]);
        $order->created_at = now();
        $order->setRelation('user', null);

        $row = $sheet->map($order);

        $this->assertSame('Guest', $row[2]);
        $this->assertSame('INV-GUEST', $row[1]);
        $this->assertSame('PAID', $row[5]);
    }
}
