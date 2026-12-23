<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Support\StoreSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteSettingsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    /** @return array<string, mixed> */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'RPM',
            'full_name' => 'Road Parts Market',
            'tagline' => 'Trusted parts',
            'address' => 'Gulberg, Lahore',
            'phone' => '+92 311 5550000',
            'whatsapp' => '923115550000',
            'email' => 'sales@example.test',
            'hours' => 'Daily 10 AM - 9 PM',
            'currency' => 'Rs.',
            'hero_title' => 'Welcome to',
            'hero_highlight' => 'Bike Parts',
            'hero_subtitle' => 'Fast • Genuine',
            'facebook' => 'https://facebook.com/rpm',
            'youtube' => '',
            'instagram' => '',
            'tiktok' => '',
        ], $overrides);
    }

    public function test_non_admin_cannot_open_settings(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.settings.edit'))
            ->assertForbidden();
    }

    public function test_admin_can_update_contact_and_storefront_shows_it(): void
    {
        $this->actingAs($this->admin())
            ->put(route('admin.settings.update'), $this->validPayload())
            ->assertRedirect(route('admin.settings.edit'));

        $this->get(route('store.home'))
            ->assertOk()
            ->assertSee('+92 311 5550000')
            ->assertSee('sales@example.test')
            ->assertSee('Gulberg, Lahore')
            ->assertSee('Welcome to')
            ->assertSee('Bike Parts')
            ->assertSee('https://wa.me/923115550000', false)
            ->assertSee('https://facebook.com/rpm', false);
    }

    public function test_clearing_a_social_link_hides_it_on_storefront(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->put(route('admin.settings.update'), $this->validPayload());
        $this->actingAs($admin)->put(route('admin.settings.update'), $this->validPayload(['facebook' => '']));

        $this->assertArrayNotHasKey('facebook', StoreSettings::all()['social']);
    }

    public function test_whatsapp_number_must_be_digits_only(): void
    {
        $this->actingAs($this->admin())
            ->put(route('admin.settings.update'), $this->validPayload(['whatsapp' => '+92 311']))
            ->assertSessionHasErrors('whatsapp');
    }

    public function test_settings_fall_back_to_config_defaults_when_never_saved(): void
    {
        $site = StoreSettings::all();

        $this->assertSame(config('store.phone'), $site['phone']);
        $this->assertSame('Motorcycle Parts Partner', $site['hero_highlight']);
        $this->assertNull($site['logo']);
    }
}
