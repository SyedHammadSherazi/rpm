<?php

namespace Tests\Feature\Admin;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    private function order(array $overrides = []): Order
    {
        return Order::create(array_merge([
            'order_number' => 'RPM-'.strtoupper(fake()->unique()->bothify('???????')),
            'token' => fake()->unique()->regexify('[A-Za-z0-9]{40}'),
            'customer_name' => 'Ali Khan',
            'customer_phone' => '03001234567',
            'city' => 'Lahore',
            'address' => 'Street 1',
            'payment_method' => 'jazzcash',
            'payment_reference' => 'TXN1234',
            'subtotal' => 500,
            'total' => 500,
            'status' => Order::PENDING,
        ], $overrides));
    }

    public function test_admin_gets_pending_count_and_recent_orders_as_json(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->order(['order_number' => 'RPM-AAAAAAA']);
        $this->order(['order_number' => 'RPM-BBBBBBB', 'status' => Order::APPROVED]);

        $this->actingAs($admin)
            ->getJson(route('admin.notifications'))
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('orders.0.order_number', 'RPM-AAAAAAA')
            ->assertJsonPath('orders.0.total', '500')
            ->assertJsonCount(1, 'orders')
            ->assertJsonStructure(['count', 'latest_id', 'orders' => [['id', 'order_number', 'customer_name', 'total', 'time', 'url']]]);
    }

    public function test_latest_id_moves_when_a_new_order_arrives(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $first = $this->order();

        $before = $this->actingAs($admin)->getJson(route('admin.notifications'))->json('latest_id');
        $this->assertSame($first->id, $before);

        $second = $this->order();
        $this->actingAs($admin)->getJson(route('admin.notifications'))->assertJsonPath('latest_id', $second->id);
    }

    public function test_non_admin_cannot_poll_notifications(): void
    {
        $this->actingAs(User::factory()->create())
            ->getJson(route('admin.notifications'))
            ->assertForbidden();
    }
}
