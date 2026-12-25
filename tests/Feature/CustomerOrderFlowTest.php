<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Table;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerOrderFlowTest extends TestCase
{
    use RefreshDatabase;

    private Table $table05;
    private Menu $arenLatte;

    protected function setUp(): void
    {
        parent::setUp();

        $this->table05 = Table::create([
            'table_number' => '05',
            'qr_slug' => 'meja-05',
            'is_active' => true,
        ]);

        $category = Category::create([
            'name' => 'Coffee Beans',
            'sort_order' => 1,
        ]);

        $this->arenLatte = Menu::create([
            'category_id' => $category->id,
            'name' => 'Aren Latte',
            'price' => 19000,
            'status' => Menu::STATUS_TERSEDIA,
            'is_best_seller' => true,
        ]);
    }

    public function test_guest_can_scan_qr_order_with_name_pay_qris_and_track_without_login(): void
    {
        // 1a. Tampering URL QR palsu atau ?table= tanpa signature ditolak
        $this->get('/scan/05?sig=palsu')->assertForbidden();

        // 1b. Scan QR resmi bertanda tangan (signed) mengunci MEJA 05 di session
        $this->get($this->table05->signedQrUrl())
            ->assertRedirect(route('customer.home'));

        $this->get(route('customer.home'))
            ->assertOk()
            ->assertSessionHas('table_number', '05')
            ->assertSessionHas('table_id', $this->table05->id);

        // 1c. Jika pelanggan iseng mengetik /menu?table=01 di address bar, meja tetap terkunci di 05
        Table::create(['table_number' => '01', 'qr_slug' => 'meja-01', 'is_active' => true]);
        $this->get('/menu?table=01')
            ->assertOk()
            ->assertSessionHas('table_number', '05');

        // 2. Langsung buka Home, Filter Menu (kategori & pencarian) & Detail Menu tanpa login
        $this->get(route('customer.home'))->assertOk()->assertSee('MEJA 05');

        $teaCategory = Category::create(['name' => 'Tea', 'slug' => 'tea', 'sort_order' => 2]);
        Menu::create([
            'category_id' => $teaCategory->id,
            'name' => 'Thai Tea',
            'price' => 10000,
            'status' => Menu::STATUS_TERSEDIA,
        ]);

        $this->get(route('customer.home', ['category' => 'coffee-beans']))
            ->assertOk()
            ->assertSee('Aren Latte')
            ->assertDontSee('Thai Tea');

        $this->get(route('customer.menu.index', ['category' => 'coffee-beans']))
            ->assertOk()
            ->assertSee('Aren Latte')
            ->assertDontSee('Thai Tea');

        $this->get(route('customer.menu.index', ['search' => 'Thai']))
            ->assertOk()
            ->assertSee('Thai Tea')
            ->assertDontSee('Aren Latte');

        $this->get(route('customer.menu.show', $this->arenLatte))->assertOk()->assertSee('Aren Latte');

        // 3. Tambah ke Keranjang & buka Checkout
        $this->post(route('customer.cart.add'), [
            'menu_id' => $this->arenLatte->id,
            'qty' => 2,
            'notes' => 'Less sugar',
        ])->assertRedirect();

        $this->get(route('customer.cart.index'))
            ->assertOk()
            ->assertSee('Aren Latte')
            ->assertSee('Less sugar');

        $this->get(route('customer.checkout.index'))
            ->assertOk()
            ->assertSee('38.000');

        // 4. Checkout cukup masukkan nama pemesan (wajib) tanpa nomor HP / login
        $checkoutResponse = $this->post(route('customer.checkout.store'), [
            'customer_name' => 'Angga',
            'payment_method' => 'qris',
        ]);

        $order = Order::firstOrFail();
        $checkoutResponse->assertRedirect(route('customer.payment.proceed', $order));

        $customer = Customer::where('name', 'Angga')->firstOrFail();
        $this->assertSame(1, $order->queue_number);
        $this->assertMatchesRegularExpression('/^#QRH-\d{8}-001$/', $order->order_number);
        $this->assertSame(38000, $order->total);
        $this->assertSame(Order::PAYMENT_PENDING, $order->payment_status);

        // 5. Payment QRIS Dummy langsung dari Checkout (tanpa pilih metode 2x)
        $this->get(route('customer.payment.proceed', $order))
            ->assertOk()
            ->assertSee('QRIS Dummy ' . $order->order_number)
            ->assertSee('MEJA 05')
            ->assertSee('Simulasikan Pembayaran Berhasil');

        $this->post(route('customer.payment.simulate', $order), [
            'outcome' => 'failed',
        ])->assertRedirect(route('customer.payment.proceed', $order));
        $this->assertSame(Order::PAYMENT_FAILED, $order->fresh()->payment_status);

        $this->post(route('customer.payment.simulate', $order), [
            'outcome' => 'success',
        ])->assertRedirect(route('customer.order.success', $order));

        $order->refresh();
        $this->assertSame(Order::PAYMENT_PAID, $order->payment_status);

        $this->get(route('customer.order.success', $order))
            ->assertOk()
            ->assertSee('LUNAS')
            ->assertSee($order->order_number)
            ->assertSee('MEJA 05');

        // 6. Order Tracking, Status Polling JSON & Reorder
        $this->get(route('customer.order.active'))
            ->assertRedirect(route('customer.order.track', $order));

        $this->get(route('customer.order.track', $order))
            ->assertOk()
            ->assertSee('Pesanan Diterima')
            ->assertSee($order->order_number);

        $this->getJson(route('customer.order.status-json', $order))
            ->assertOk()
            ->assertJson([
                'order_status' => Order::STATUS_DITERIMA,
                'payment_status' => Order::PAYMENT_PAID,
            ]);

        $this->post(route('customer.order.reorder', $order))
            ->assertRedirect(route('customer.cart.index'));
    }
}
