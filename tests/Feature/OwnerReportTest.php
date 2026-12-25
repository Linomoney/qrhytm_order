<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Table;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OwnerReportTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private User $staff;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = User::create([
            'name' => 'Owner Test',
            'username' => 'owner',
            'email' => 'owner@test.local',
            'password' => Hash::make('owner123'),
            'role' => User::ROLE_OWNER,
        ]);

        $this->staff = User::create([
            'name' => 'Staff Test',
            'username' => 'STF001',
            'email' => 'stf001@test.local',
            'password' => Hash::make('123456'),
            'role' => User::ROLE_STAFF,
        ]);

        $customer = Customer::create(['name' => 'Angga']);
        $table = Table::create(['table_number' => '05', 'qr_slug' => 'meja-05', 'is_active' => true]);
        $category = Category::create(['name' => 'Coffee Beans', 'sort_order' => 1]);
        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Aren Latte',
            'price' => 19000,
            'status' => Menu::STATUS_TERSEDIA,
        ]);

        $paid = Order::create([
            'customer_id' => $customer->id,
            'table_id' => $table->id,
            'queue_number' => 1,
            'order_number' => '#QRH-20261216-001',
            'subtotal' => 38000,
            'service_fee' => 0,
            'total' => 38000,
            'payment_method' => 'qris',
            'payment_status' => Order::PAYMENT_PAID,
            'order_status' => Order::STATUS_SELESAI,
        ]);
        $paid->items()->create([
            'menu_id' => $menu->id,
            'menu_name' => 'Aren Latte',
            'unit_price' => 19000,
            'qty' => 2,
            'subtotal' => 38000,
        ]);

        Order::create([
            'customer_id' => $customer->id,
            'table_id' => $table->id,
            'queue_number' => 2,
            'order_number' => '#QRH-20261216-002',
            'subtotal' => 19000,
            'service_fee' => 0,
            'total' => 19000,
            'payment_method' => 'qris',
            'payment_status' => Order::PAYMENT_PENDING,
            'order_status' => Order::STATUS_DITERIMA,
        ]);
    }

    public function test_staff_cannot_access_owner_report(): void
    {
        $this->actingAs($this->staff)
            ->get(route('owner.report.index'))
            ->assertForbidden();
    }

    public function test_owner_can_view_report_print_and_export_csv(): void
    {
        $this->actingAs($this->owner)
            ->get(route('owner.report.index', ['period' => 'daily']))
            ->assertOk()
            ->assertSee('Rp38.000')
            ->assertSee('Aren Latte')
            ->assertSee('#QRH-20261216-001')
            ->assertDontSee('#QRH-20261216-002');

        $this->actingAs($this->owner)
            ->get(route('owner.report.print', ['period' => 'weekly']))
            ->assertOk()
            ->assertSee('Laporan Penjualan');

        $this->actingAs($this->owner)
            ->get(route('owner.report.export', ['period' => 'daily']))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }
}

