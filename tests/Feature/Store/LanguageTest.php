<?php

namespace Tests\Feature\Store;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LanguageTest extends TestCase
{
    use RefreshDatabase;

    public function test_english_is_the_default_and_offers_urdu_switch(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('lang="en"', false);
        $response->assertSee('dir="ltr"', false);
        $response->assertSee('/language/ur', false);
    }

    public function test_switching_to_urdu_sets_session_and_rtl_layout(): void
    {
        $this->get('/language/ur')->assertRedirect();
        $this->assertSame('ur', session('locale'));

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('lang="ur"', false);
        $response->assertSee('dir="rtl"', false);
        $response->assertSee('/language/en', false);
        $response->assertSee('ہوم');
    }

    public function test_unsupported_locale_is_rejected(): void
    {
        $this->get('/language/fr')->assertNotFound();
    }

    public function test_product_shows_urdu_name_only_in_urdu_mode(): void
    {
        $category = Category::factory()->create(['name' => 'Brakes', 'name_ur' => 'بریکس']);
        Product::factory()->create([
            'name' => 'Brake Pad Set',
            'name_ur' => 'بریک پیڈ سیٹ',
            'category_id' => $category->id,
            'is_active' => true,
            'stock_quantity' => 5,
        ]);

        $this->get('/parts')->assertSee('Brake Pad Set')->assertDontSee('بریک پیڈ سیٹ');

        $this->withSession(['locale' => 'ur'])
            ->get('/parts')
            ->assertSee('بریک پیڈ سیٹ')
            ->assertSee('بریکس');
    }
}
