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

class StaffOrderQueueTest extends TestCase
{
    use RefreshDatabase;

    private User $staff;
    private User $owner;
    private Order $paidOrder;
    private Order $pendingOrder;

    protected function setUp(): void
    {
        parent::setUp();

        $this->staff = User::create([
            'name' => 'Budi Barista',
            'username' => 'STF001',
            'email' => 'stf001@test.local',
            'password' => Hash::make('123456'),
            'role' => User::ROLE_STAFF,
            'shift' => 'Pagi',
        ]);

        $this->owner = User::create([
            'name' => 'Owner Test',
            'username' => 'owner',
            'email' => 'owner@test.local',
            'password' => Hash::make('owner123'),
            'role' => User::ROLE_OWNER,
        ]);

        $customer = Customer::create(['name' => 'Angga']);
        $table = Table::create(['table_number' => '05', 'qr_slug' => 'meja-05', 'is_active' => true]);

        $this->paidOrder = Order::create([
            'customer_id' => $customer->id,
            'table_id' => $table->id,
            'queue_number' => 1,
            'order_number' => '#QRH-20261216-001',
            'subtotal' => 19000,
            'service_fee' => 0,
            'total' => 19000,
            'payment_method' => 'qris',
            'payment_status' => Order::PAYMENT_PAID,
            'order_status' => Order::STATUS_DITERIMA,
        ]);

        $this->pendingOrder = Order::create([
            'customer_id' => $customer->id,
            'table_id' => $table->id,
            'queue_number' => 2,
            'order_number' => '#QRH-20261216-002',
            'subtotal' => 16000,
            'service_fee' => 0,
            'total' => 16000,
            'payment_method' => 'qris',
            'payment_status' => Order::PAYMENT_PENDING,
            'order_status' => Order::STATUS_DITERIMA,
        ]);
    }

    public function test_staff_can_login_with_pin_and_only_see_paid_orders(): void
    {
        $this->post(route('staff.login.submit'), [
            'username' => 'STF001',
            'pin' => '123456',
        ])->assertRedirect(route('staff.order.index'));

        $this->assertAuthenticatedAs($this->staff);

        $this->get(route('staff.order.index'))
            ->assertOk()
            ->assertSee($this->paidOrder->order_number)
            ->assertDontSee($this->pendingOrder->order_number);

        $this->patch(route('staff.order.update-status', $this->paidOrder), [
            'order_status' => Order::STATUS_DIPROSES,
        ])->assertRedirect();

        $this->assertSame(Order::STATUS_DIPROSES, $this->paidOrder->fresh()->order_status);

        $this->getJson(route('staff.order.poll'))
            ->assertOk()
            ->assertJsonStructure(['active_count', 'latest_updated']);
    }

    public function test_owner_cannot_access_staff_queue(): void
    {
        $this->actingAs($this->owner)
            ->get(route('staff.order.index'))
            ->assertForbidden();

        $this->actingAs($this->owner)
            ->get(route('staff.pos.create'))
            ->assertForbidden();
    }

    public function test_staff_can_create_cashier_order_with_customer_name_and_table_and_view_receipt(): void
    {
        $category = Category::create(['name' => 'Coffee Beans', 'slug' => 'coffee-beans', 'sort_order' => 1]);
        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Aren Latte',
            'price' => 19000,
            'status' => Menu::STATUS_TERSEDIA,
        ]);
        $table = Table::firstOrFail();

        $this->actingAs($this->staff)
            ->get(route('staff.pos.create'))
            ->assertOk()
            ->assertSee('Kasir / Buat Pesanan')
            ->assertSee('Aren Latte');

        $response = $this->actingAs($this->staff)
            ->post(route('staff.pos.store'), [
                'customer_name' => 'Pak Joko',
                'table_id' => $table->id,
                'payment_method' => 'tunai',
                'notes' => 'Tanpa sedotan',
                'items' => [
                    [
                        'menu_id' => $menu->id,
                        'qty' => 2,
                        'notes' => 'Less sugar',
                    ],
                ],
            ]);

        $newOrder = Order::whereHas('customer', fn ($q) => $q->where('name', 'Pak Joko'))->firstOrFail();
        $response->assertRedirect(route('staff.pos.receipt', $newOrder));

        $this->assertSame(Order::PAYMENT_PAID, $newOrder->payment_status);
        $this->assertSame(38000, $newOrder->total);
        $this->assertSame('tunai', $newOrder->payment_method);

        $this->actingAs($this->staff)
            ->get(route('staff.pos.receipt', $newOrder))
            ->assertOk()
            ->assertSee('Pak Joko')
            ->assertSee('MEJA 05')
            ->assertSee('Aren Latte')
            ->assertSee('LUNAS');

        // Pesanan kasir juga otomatis muncul di antrean bar
        $this->actingAs($this->staff)
            ->get(route('staff.order.index'))
            ->assertOk()
            ->assertSee($newOrder->order_number);
    }

    public function test_staff_can_search_orders_for_complaints_mark_paid_and_cancel(): void
    {
        // Cari berdasarkan nama pelanggan (muncul baik yang paid maupun pending)
        $this->actingAs($this->staff)
            ->get(route('staff.lookup.index', ['q' => 'Angga']))
            ->assertOk()
            ->assertSee($this->paidOrder->order_number)
            ->assertSee($this->pendingOrder->order_number);

        // Filter khusus belum bayar
        $this->actingAs($this->staff)
            ->get(route('staff.lookup.index', ['filter' => 'unpaid']))
            ->assertOk()
            ->assertSee($this->pendingOrder->order_number)
            ->assertDontSee($this->paidOrder->order_number);

        // Tandai lunas di kasir
        $this->actingAs($this->staff)
            ->post(route('staff.lookup.mark-paid', $this->pendingOrder))
            ->assertRedirect();
        $this->assertSame(Order::PAYMENT_PAID, $this->pendingOrder->fresh()->payment_status);

        // Batalkan pesanan jika ada komplain
        $this->actingAs($this->staff)
            ->patch(route('staff.lookup.cancel', $this->paidOrder))
            ->assertRedirect();
        $this->assertSame(Order::STATUS_DIBATALKAN, $this->paidOrder->fresh()->order_status);
    }
}

