<?php

namespace Tests\Feature\Store;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartAndCheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function product(array $overrides = []): Product
    {
        return Product::factory()->create(array_merge([
            'price' => 100,
            'sale_price' => null,
            'stock_quantity' => 10,
            'is_active' => true,
        ], $overrides));
    }

    private function checkoutPayload(array $overrides = []): array
    {
        return array_merge([
            'customer_name' => 'Ali Khan',
            'customer_phone' => '0300 1234567',
            'customer_email' => 'ali@example.test',
            'city' => 'Lahore',
            'address' => 'House 1, Street 2, Gulberg',
            'notes' => '',
            'payment_method' => 'jazzcash',
            'payment_reference' => 'TXN123456',
        ], $overrides);
    }

    public function test_ajax_quantity_update_returns_row_and_subtotal_data(): void
    {
        $product = $this->product(['price' => 250, 'stock_quantity' => 5]);
        $this->postJson(route('cart.add', $product), ['quantity' => 1]);

        $this->patchJson(route('cart.update', $product->id), ['quantity' => 3])
            ->assertOk()
            ->assertJsonPath('quantity', 3)
            ->assertJsonPath('line_total', 750)
            ->assertJsonPath('subtotal', 750)
            ->assertJsonPath('count', 3)
            ->assertJsonPath('max', 5)
            ->assertJsonPath('removed', false);
    }

    public function test_ajax_decrease_to_zero_removes_the_line(): void
    {
        $product = $this->product();
        $this->postJson(route('cart.add', $product), ['quantity' => 2]);

        $this->patchJson(route('cart.update', $product->id), ['quantity' => 0])
            ->assertOk()
            ->assertJsonPath('removed', true)
            ->assertJsonPath('count', 0);
    }

    public function test_ajax_increase_beyond_stock_is_refused(): void
    {
        $product = $this->product(['stock_quantity' => 2]);
        $this->postJson(route('cart.add', $product), ['quantity' => 2]);

        $this->patchJson(route('cart.update', $product->id), ['quantity' => 3])
            ->assertStatus(422)
            ->assertJsonPath('count', 2);
    }

    public function test_ajax_remove_returns_removed_flag(): void
    {
        $product = $this->product();
        $this->postJson(route('cart.add', $product), ['quantity' => 1]);

        $this->deleteJson(route('cart.remove', $product->id))
            ->assertOk()
            ->assertJsonPath('removed', true)
            ->assertJsonPath('count', 0);
    }

    public function test_ajax_add_to_cart_returns_new_count(): void
    {
        $product = $this->product();

        $this->postJson(route('cart.add', $product), ['quantity' => 2])
            ->assertOk()
            ->assertJsonPath('count', 2);

        $this->postJson(route('cart.add', $product), ['quantity' => 1])
            ->assertOk()
            ->assertJsonPath('count', 3);
    }

    public function test_cannot_add_more_than_stock(): void
    {
        $product = $this->product(['stock_quantity' => 2]);

        $this->postJson(route('cart.add', $product), ['quantity' => 3])
            ->assertStatus(422)
            ->assertJsonPath('message', 'Only 2 of '.$product->name.' available.');
    }

    public function test_inactive_product_cannot_be_added(): void
    {
        $product = $this->product(['is_active' => false]);

        $this->postJson(route('cart.add', $product))->assertStatus(422);
    }

    public function test_checkout_creates_pending_order_reduces_stock_and_clears_cart(): void
    {
        $this->actingAs($this->customer());
        $product = $this->product(['price' => 200, 'sale_price' => 150, 'stock_quantity' => 5]);

        $this->postJson(route('cart.add', $product), ['quantity' => 2]);

        $response = $this->post(route('checkout.store'), $this->checkoutPayload());

        $order = Order::firstOrFail();
        $response->assertRedirect(route('orders.show', $order->token));

        $this->assertSame(Order::PENDING, $order->status);
        $this->assertSame('300.00', (string) $order->total);
        $this->assertSame('TXN123456', $order->payment_reference);
        $this->assertSame(3, $product->fresh()->stock_quantity);
        $this->assertSame(0, \App\Support\Cart::count());

        $this->get(route('orders.show', $order->token))
            ->assertOk()
            ->assertSee('Payment under verification')
            ->assertSee($order->order_number);
    }

    public function test_checkout_with_empty_cart_redirects_to_cart(): void
    {
        $this->actingAs($this->customer());
        $this->get(route('checkout.create'))->assertRedirect(route('cart.index'));
        $this->post(route('checkout.store'), $this->checkoutPayload())->assertRedirect(route('cart.index'));

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_checkout_fails_when_stock_ran_out_after_adding_to_cart(): void
    {
        $this->actingAs($this->customer());
        $product = $this->product(['stock_quantity' => 3]);
        $this->postJson(route('cart.add', $product), ['quantity' => 3]);

        $product->update(['stock_quantity' => 1]);

        $this->post(route('checkout.store'), $this->checkoutPayload())
            ->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(1, $product->fresh()->stock_quantity);
    }

    public function test_invalid_payment_method_is_rejected(): void
    {
        $this->actingAs($this->customer());
        $product = $this->product();
        $this->postJson(route('cart.add', $product));

        $this->post(route('checkout.store'), $this->checkoutPayload(['payment_method' => 'bitcoin']))
            ->assertSessionHasErrors('payment_method');
    }

    public function test_admin_approval_confirms_order_once(): void
    {
        $this->actingAs($this->customer());
        $order = $this->pendingOrder();

        $this->actingAs($this->admin())
            ->post(route('admin.orders.approve', $order))
            ->assertSessionHas('success');

        $this->assertSame(Order::APPROVED, $order->fresh()->status);

        $this->actingAs($this->admin())
            ->post(route('admin.orders.approve', $order))
            ->assertSessionHas('error');
    }

    public function test_admin_rejection_restores_stock(): void
    {
        $this->actingAs($this->customer());
        $product = $this->product(['stock_quantity' => 10]);
        $this->postJson(route('cart.add', $product), ['quantity' => 4]);
        $this->post(route('checkout.store'), $this->checkoutPayload());
        $order = Order::firstOrFail();
        $this->assertSame(6, $product->fresh()->stock_quantity);

        $this->actingAs($this->admin())
            ->post(route('admin.orders.reject', $order), ['admin_note' => 'Payment not found'])
            ->assertSessionHas('success');

        $order->refresh();
        $this->assertSame(Order::REJECTED, $order->status);
        $this->assertSame('Payment not found', $order->admin_note);
        $this->assertSame(10, $product->fresh()->stock_quantity);
    }

    public function test_non_admin_cannot_manage_orders(): void
    {
        $this->actingAs($this->customer());
        $order = $this->pendingOrder();
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.orders.index'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.orders.approve', $order))->assertForbidden();
        $this->assertSame(Order::PENDING, $order->fresh()->status);
    }

    public function test_bill_is_viewable_by_token(): void
    {
        $this->actingAs($this->customer());
        $order = $this->pendingOrder();

        $this->get(route('orders.invoice', $order->token))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('INVOICE');
    }

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    private ?User $customerUser = null;

    /** One stable customer per test, so the order owner matches the logged-in user. */
    private function customer(): User
    {
        return $this->customerUser ??= User::factory()->create();
    }

    public function test_guest_is_sent_to_login_at_checkout(): void
    {
        $this->postJson(route('cart.add', $this->product()));

        $this->get(route('checkout.create'))->assertRedirect(route('login'));
        $this->post(route('checkout.store'), $this->checkoutPayload())->assertRedirect(route('login'));

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_customer_cannot_open_another_customers_bill(): void
    {
        $order = $this->pendingOrder();

        $this->actingAs(User::factory()->create())
            ->get(route('orders.invoice', $order->token))
            ->assertForbidden();

        $this->actingAs(User::factory()->create())
            ->get(route('orders.show', $order->token))
            ->assertForbidden();
    }

    private function pendingOrder(): Order
    {
        $this->actingAs($this->customer());
        $product = $this->product();
        $this->postJson(route('cart.add', $product), ['quantity' => 1]);
        $this->post(route('checkout.store'), $this->checkoutPayload());

        return Order::firstOrFail();
    }
}
