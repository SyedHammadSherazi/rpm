<?php

namespace Tests\Feature\Admin;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    private function productPayload(array $overrides = []): array
    {
        $category = Category::factory()->create();

        return array_merge([
            'category_id' => $category->id,
            'brand_id' => Brand::factory()->create()->id,
            'sku' => 'SKU-'.fake()->unique()->numerify('####'),
            'name' => 'Test Brake Pad',
            'description' => 'Test description',
            'price' => '30.00',
            'sale_price' => '25.00',
            'stock_quantity' => 10,
            'is_active' => '1',
        ], $overrides);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_non_admin_users_are_forbidden(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => false]))
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_sees_dashboard_and_admins_are_sent_there_from_dashboard(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Dashboard');
        $this->actingAs($admin)->get(route('dashboard'))->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_can_create_category(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.categories.store'), ['name' => 'Brakes', 'description' => 'Pads and discs'])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['name' => 'Brakes']);
    }

    public function test_admin_can_read_update_and_delete_category(): void
    {
        $admin = $this->admin();
        $category = Category::factory()->create(['name' => 'Old name']);

        $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk()->assertSee('Old name');
        $this->actingAs($admin)->get(route('admin.categories.edit', $category))->assertOk();

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), ['name' => 'New name'])
            ->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'New name']);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_category_name_must_be_unique_but_can_keep_its_own_name(): void
    {
        $admin = $this->admin();
        $existing = Category::factory()->create(['name' => 'Chains']);
        $other = Category::factory()->create(['name' => 'Filters']);

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $other), ['name' => 'Chains'])
            ->assertSessionHasErrors('name');

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $existing), ['name' => 'Chains'])
            ->assertSessionHasNoErrors();
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $admin = $this->admin();
        $category = Category::factory()->create();
        Product::factory()->create(['category_id' => $category->id]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_admin_can_create_update_and_delete_brand(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.brands.store'), ['name' => 'Yuasa'])
            ->assertRedirect(route('admin.brands.index'));
        $brand = Brand::where('name', 'Yuasa')->firstOrFail();

        $this->actingAs($admin)->get(route('admin.brands.index'))->assertOk()->assertSee('Yuasa');

        $this->actingAs($admin)
            ->put(route('admin.brands.update', $brand), ['name' => 'Yuasa Batteries'])
            ->assertRedirect(route('admin.brands.index'));
        $this->assertDatabaseHas('brands', ['id' => $brand->id, 'name' => 'Yuasa Batteries']);

        $this->actingAs($admin)
            ->delete(route('admin.brands.destroy', $brand))
            ->assertRedirect(route('admin.brands.index'));
        $this->assertDatabaseMissing('brands', ['id' => $brand->id]);
    }

    public function test_brand_with_products_cannot_be_deleted(): void
    {
        $admin = $this->admin();
        $brand = Brand::factory()->create();
        Product::factory()->create(['brand_id' => $brand->id]);

        $this->actingAs($admin)
            ->delete(route('admin.brands.destroy', $brand))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('brands', ['id' => $brand->id]);
    }

    public function test_admin_can_create_product(): void
    {
        $payload = $this->productPayload(['sku' => 'BRK-001']);

        $this->actingAs($this->admin())
            ->post(route('admin.products.store'), $payload)
            ->assertRedirect();

        $this->assertDatabaseHas('products', [
            'sku' => 'BRK-001',
            'name' => 'Test Brake Pad',
            'is_active' => true,
        ]);
    }

    public function test_product_status_checkbox_unchecked_saves_inactive(): void
    {
        $payload = $this->productPayload(['sku' => 'INACT-1']);
        unset($payload['is_active']);

        $this->actingAs($this->admin())->post(route('admin.products.store'), $payload);

        $this->assertDatabaseHas('products', ['sku' => 'INACT-1', 'is_active' => false]);
    }

    public function test_admin_can_read_update_and_delete_product(): void
    {
        $admin = $this->admin();
        $product = Product::factory()->create(['name' => 'Old chain', 'sku' => 'CH-1']);

        $this->actingAs($admin)->get(route('admin.products.index'))->assertOk()->assertSee('Old chain');
        $this->actingAs($admin)->get(route('admin.products.show', $product))->assertOk()->assertSee('CH-1');
        $this->actingAs($admin)->get(route('admin.products.edit', $product))->assertOk();

        $this->actingAs($admin)
            ->put(route('admin.products.update', $product), $this->productPayload(['sku' => 'CH-1', 'name' => 'New chain']))
            ->assertRedirect();
        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'New chain']);

        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_product_sku_must_be_unique(): void
    {
        Product::factory()->create(['sku' => 'TAKEN']);

        $this->actingAs($this->admin())
            ->post(route('admin.products.store'), $this->productPayload(['sku' => 'TAKEN']))
            ->assertSessionHasErrors('sku');
    }

    public function test_sale_price_must_be_lower_than_price(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.products.store'), $this->productPayload(['price' => '20.00', 'sale_price' => '25.00']))
            ->assertSessionHasErrors('sale_price');
    }

    public function test_product_list_can_be_searched_and_filtered(): void
    {
        $admin = $this->admin();
        $category = Category::factory()->create(['name' => 'Electrical']);
        Product::factory()->create(['name' => 'Spark Plug NGK', 'sku' => 'SP-1', 'category_id' => $category->id]);
        Product::factory()->create(['name' => 'Oil Filter', 'sku' => 'OF-1']);

        $this->actingAs($admin)
            ->get(route('admin.products.index', ['search' => 'Spark']))
            ->assertOk()
            ->assertSee('Spark Plug NGK')
            ->assertDontSee('Oil Filter');

        $this->actingAs($admin)
            ->get(route('admin.products.index', ['category_id' => $category->id]))
            ->assertOk()
            ->assertSee('Spark Plug NGK')
            ->assertDontSee('Oil Filter');
    }
}
