<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Perfume;
use App\Models\PerfumeVariant;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        $perfume = Perfume::with('variants')->where('name', 'Baccarat')->firstOrFail();

        return array_merge([
            'email' => 'juan@example.ph',
            'first_name' => 'Juan',
            'last_name' => 'Dela Cruz',
            'phone' => '09171234567',
            'newsletter_opt_in' => true,
            'shipping_address' => '123 Mabini St., Brgy. Poblacion',
            'shipping_apt' => 'Unit 4B',
            'shipping_region' => 'Region IV-A - CALABARZON',
            'shipping_city' => 'Lipa',
            'shipping_postal_code' => '4217',
            'payment_method' => 'QRPh',
            'billing_same_as_shipping' => true,
            'discount_code' => '',
            'items' => [
                [
                    'perfume_id' => $perfume->id,
                    'size_label' => '50ml',
                    'quantity' => 2,
                ],
            ],
        ], $overrides);
    }

    public function test_checkout_saves_customer_order_and_items_and_decrements_stock(): void
    {
        $this->seed(DatabaseSeeder::class);

        $perfume = Perfume::with('variants')->where('name', 'Baccarat')->firstOrFail();
        $variant = $perfume->variants->firstWhere('size_label', '50ml');
        $initialStock = $variant->stock_qty;

        $response = $this->post('/checkout', $this->validPayload());

        $order = Order::with(['customer', 'items'])->first();
        $this->assertNotNull($order);
        $this->assertStringStartsWith('FLPH-', $order->order_number);
        $response->assertRedirect(route('orders.confirmation', $order->order_number));

        $this->assertEquals(758.00, (float) $order->subtotal);
        $this->assertEquals(0.00, (float) $order->discount_amount);
        $this->assertEquals(99.00, (float) $order->shipping_fee);
        $this->assertEquals(857.00, (float) $order->total);
        $this->assertSame('pending', $order->status);
        $this->assertCount(1, $order->items);
        $this->assertSame('Baccarat', $order->items[0]->perfume_name);
        $this->assertSame($initialStock - 2, $variant->fresh()->stock_qty);

        // Same session can view confirmation
        $this->get(route('orders.confirmation', $order->order_number))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Storefront/OrderConfirmation')
                ->where('order.order_number', $order->order_number)
            );
    }

    public function test_checkout_applies_trimmed_case_insensitive_flph10_and_exact_1500_free_shipping_boundary(): void
    {
        $this->seed(DatabaseSeeder::class);

        $perfume = Perfume::with('variants')->where('name', 'Baccarat')->firstOrFail();
        $variant50 = $perfume->variants->firstWhere('size_label', '50ml');
        $variant50->update(['price' => 375.00]);

        // Exact 1500.00 subtotal with " flph10 " -> 150 discount, 0 shipping, 1350 total
        $this->post('/checkout', $this->validPayload([
            'discount_code' => ' flph10 ',
            'items' => [['perfume_id' => $perfume->id, 'size_label' => '50ml', 'quantity' => 4]],
        ]))->assertRedirect();

        $freeOrder = Order::latest('id')->firstOrFail();
        $this->assertEquals(1500.00, (float) $freeOrder->subtotal);
        $this->assertSame('FLPH10', $freeOrder->discount_code);
        $this->assertEquals(150.00, (float) $freeOrder->discount_amount);
        $this->assertEquals(0.00, (float) $freeOrder->shipping_fee);
        $this->assertEquals(1350.00, (float) $freeOrder->total);

        // 1499.00 subtotal -> incurs 99.00 shipping
        $variant50->update(['price' => 1499.00]);
        $this->post('/checkout', $this->validPayload([
            'discount_code' => '',
            'items' => [['perfume_id' => $perfume->id, 'size_label' => '50ml', 'quantity' => 1]],
        ]))->assertRedirect();

        $paidShipOrder = Order::latest('id')->firstOrFail();
        $this->assertEquals(1499.00, (float) $paidShipOrder->subtotal);
        $this->assertEquals(99.00, (float) $paidShipOrder->shipping_fee);
        $this->assertEquals(1598.00, (float) $paidShipOrder->total);
    }

    public function test_checkout_upserts_existing_customer_by_email(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post('/checkout', $this->validPayload(['first_name' => 'Juan']))->assertRedirect();
        $this->post('/checkout', $this->validPayload([
            'first_name' => 'Juanito',
            'shipping_region' => 'NCR - National Capital Region',
            'shipping_city' => 'Makati',
        ]))->assertRedirect();

        $this->assertDatabaseCount('customers', 1);
        $this->assertDatabaseCount('orders', 2);
        $customer = Customer::firstOrFail();
        $this->assertSame('Juanito', $customer->first_name);
        $this->assertSame('Makati', $customer->default_city);
    }

    public function test_checkout_rejects_tampered_inactive_deleted_or_oversold_items_with_rollback(): void
    {
        $this->seed(DatabaseSeeder::class);

        $active = Perfume::with('variants')->where('name', 'Baccarat')->firstOrFail();
        $variant = $active->variants->firstWhere('size_label', '50ml');
        $variant->update(['stock_qty' => 2]);

        // Oversold quantity -> 422, zero orders written
        $this->post('/checkout', $this->validPayload([
            'items' => [['perfume_id' => $active->id, 'size_label' => '50ml', 'quantity' => 5]],
        ]))->assertSessionHasErrors('items');
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);

        // Soft-deleted perfume -> 422
        $deleted = Perfume::where('name', 'Eroic')->firstOrFail();
        $deleted->delete();
        $this->post('/checkout', $this->validPayload([
            'items' => [['perfume_id' => $deleted->id, 'size_label' => '50ml', 'quantity' => 1]],
        ]))->assertSessionHasErrors('items');
        $this->assertDatabaseCount('orders', 0);

        // Client-supplied fake price is ignored; authoritative DB price (379) is used
        $this->post('/checkout', $this->validPayload([
            'items' => [['perfume_id' => $active->id, 'size_label' => '50ml', 'quantity' => 1, 'unit_price' => 1.00]],
        ]))->assertRedirect();
        $this->assertEquals(379.00, (float) Order::firstOrFail()->subtotal);
    }

    public function test_checkout_never_stores_credit_card_fields(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post('/checkout', $this->validPayload([
            'payment_method' => 'Credit or debit card',
            'cc' => '4111 1111 1111 4242',
            'ccname' => 'Juan Dela Cruz',
            'exp' => '12 / 29',
            'cvv' => '123',
        ]))->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame('Credit or debit card', $order->payment_method);
        $serialized = json_encode($order->toArray());
        $this->assertStringNotContainsString('4242', $serialized);
        $this->assertStringNotContainsString('4111', $serialized);
    }

    public function test_order_confirmation_returns_404_for_unauthorized_session(): void
    {
        $this->seed(DatabaseSeeder::class);

        $customer = Customer::create([
            'email' => 'other@example.ph',
            'first_name' => 'Maria',
            'last_name' => 'Clara',
            'phone' => '09179998888',
        ]);

        $order = Order::create([
            'order_number' => 'FLPH-PRIVATE-0001',
            'customer_id' => $customer->id,
            'status' => 'pending',
            'payment_method' => 'QRPh',
            'subtotal' => 379.00,
            'discount_amount' => 0.00,
            'shipping_fee' => 99.00,
            'total' => 478.00,
            'shipping_address' => '1 Main St',
            'shipping_region' => 'NCR - National Capital Region',
            'shipping_city' => 'Makati',
            'shipping_postal_code' => '1200',
            'billing_same_as_shipping' => true,
            'placed_at' => now(),
        ]);

        $this->get(route('orders.confirmation', $order->order_number))->assertNotFound();
    }
}
