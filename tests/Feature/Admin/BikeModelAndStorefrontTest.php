<?php

namespace Tests\Feature\Admin;

use App\Models\BikeModel;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BikeModelAndStorefrontTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_admin_can_create_update_and_delete_bike_model(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.bike-models.store'), ['make' => 'Honda', 'name' => 'CD 70', 'engine_cc' => 70])
            ->assertRedirect();
        $bike = BikeModel::where('name', 'CD 70')->firstOrFail();
        $this->assertSame(70, $bike->engine_cc);

        $this->actingAs($admin)->get(route('admin.bike-models.index'))->assertOk()->assertSee('CD 70');

        $this->actingAs($admin)
            ->put(route('admin.bike-models.update', $bike), ['make' => 'Honda', 'name' => 'CD 70 Dream', 'engine_cc' => 70])
            ->assertRedirect();
        $this->assertDatabaseHas('bike_models', ['id' => $bike->id, 'name' => 'CD 70 Dream']);

        $this->actingAs($admin)->delete(route('admin.bike-models.destroy', $bike))->assertRedirect();
        $this->assertDatabaseMissing('bike_models', ['id' => $bike->id]);
    }

    public function test_same_model_name_is_allowed_for_a_different_make_but_not_the_same_make(): void
    {
        $admin = $this->admin();
        BikeModel::create(['make' => 'Honda', 'name' => 'CG 125']);

        $this->actingAs($admin)
            ->post(route('admin.bike-models.store'), ['make' => 'Honda', 'name' => 'CG 125'])
            ->assertSessionHasErrors('name');

        $this->actingAs($admin)
            ->post(route('admin.bike-models.store'), ['make' => 'Yamaha', 'name' => 'CG 125'])
            ->assertSessionHasNoErrors();
    }

    public function test_admin_links_products_to_bikes_and_it_syncs(): void
    {
        $admin = $this->admin();
        $cg = BikeModel::create(['make' => 'Honda', 'name' => 'CG 125']);
        $cd = BikeModel::create(['make' => 'Honda', 'name' => 'CD 70']);
        $category = Category::factory()->create();

        $payload = [
            'category_id' => $category->id,
            'sku' => 'PART-1',
            'name' => 'Clutch Kit',
            'price' => '20.00',
            'stock_quantity' => 5,
            'is_active' => '1',
            'bike_model_ids' => [$cg->id, $cd->id],
        ];

        $this->actingAs($admin)->post(route('admin.products.store'), $payload)->assertRedirect();
        $product = Product::where('sku', 'PART-1')->firstOrFail();
        $this->assertEqualsCanonicalizing([$cg->id, $cd->id], $product->bikeModels->pluck('id')->all());

        $payload['bike_model_ids'] = [$cg->id];
        $this->actingAs($admin)->put(route('admin.products.update', $product), $payload)->assertRedirect();
        $this->assertEquals([$cg->id], $product->fresh()->bikeModels->pluck('id')->all());
    }

    public function test_storefront_shows_only_parts_that_fit_the_selected_bike(): void
    {
        $cg = BikeModel::create(['make' => 'Honda', 'name' => 'CG 125']);
        $ybr = BikeModel::create(['make' => 'Yamaha', 'name' => 'YBR 125']);

        $fits = Product::factory()->create(['name' => 'Honda Only Clutch']);
        $fits->bikeModels()->attach($cg);

        $other = Product::factory()->create(['name' => 'Yamaha Only Mirror']);
        $other->bikeModels()->attach($ybr);

        $inactive = Product::factory()->create(['name' => 'Hidden Honda Part', 'is_active' => false]);
        $inactive->bikeModels()->attach($cg);

        $this->get(route('store.bike', $cg))
            ->assertOk()
            ->assertSee('Honda Only Clutch')
            ->assertDontSee('Yamaha Only Mirror')
            ->assertDontSee('Hidden Honda Part');
    }

    public function test_storefront_pages_render_and_home_lists_bikes(): void
    {
        BikeModel::create(['make' => 'Suzuki', 'name' => 'GS 150', 'engine_cc' => 150]);

        $this->get(route('store.home'))->assertOk()->assertSee('GS 150');
        $this->get(route('store.bikes'))->assertOk()->assertSee('Suzuki');
        $this->get(route('store.parts'))->assertOk();
    }

    public function test_non_admin_cannot_access_bike_admin(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.bike-models.index'))
            ->assertForbidden();
    }
}
