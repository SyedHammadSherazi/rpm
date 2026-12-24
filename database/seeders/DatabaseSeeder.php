<?php

namespace Database\Seeders;

use App\Models\BikeModel;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin account for the admin panel (login at /login, then /admin).
        User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Admin',
                'password' => 'admin@12345',
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->seedCatalog();
        $this->call(UrduTranslationSeeder::class);
    }

    private function seedCatalog(): void
    {
        $categories = collect([
            'Engine Parts' => 'Pistons, gaskets, valves, clutch plates and more.',
            'Brakes' => 'Disc pads, brake shoes, discs and brake lines.',
            'Chain & Sprocket' => 'Drive chains, front and rear sprocket sets.',
            'Tyres & Wheels' => 'Tubes, tyres, rims and spokes.',
            'Suspension' => 'Shock absorbers, fork oil and suspension parts.',
            'Electrical' => 'Batteries, bulbs, indicators and wiring.',
            'Filters' => 'Air, oil and fuel filters.',
        ])->map(fn (string $description, string $name) => Category::firstOrCreate(
            ['name' => $name],
            ['description' => $description],
        ));

        $brands = collect([
            'Brembo' => 'Premium braking systems.',
            'DID' => 'Drive chains and sprockets.',
            'Yuasa' => 'Batteries for motorcycles and scooters.',
            'K&N' => 'High-performance air filters.',
            'Philips' => 'Lighting and bulbs.',
            'NGK' => 'Spark plugs.',
            'Castrol' => 'Engine oils.',
        ])->map(fn (string $description, string $name) => Brand::firstOrCreate(
            ['name' => $name],
            ['description' => $description],
        ));

        $bikes = collect([
            ['make' => 'Honda', 'name' => 'CG 125', 'engine_cc' => 125, 'description' => 'Popular commuter motorcycle.'],
            ['make' => 'Honda', 'name' => 'CD 70', 'engine_cc' => 70, 'description' => 'Economical 70cc commuter bike.'],
            ['make' => 'Honda', 'name' => 'CB 125F', 'engine_cc' => 125, 'description' => 'Sporty 125cc street bike.'],
            ['make' => 'Yamaha', 'name' => 'YBR 125', 'engine_cc' => 125, 'description' => 'Comfortable 125cc daily rider.'],
            ['make' => 'Suzuki', 'name' => 'GS 150', 'engine_cc' => 150, 'description' => '150cc performance commuter.'],
        ])->mapWithKeys(fn (array $bike) => [
            $bike['make'].' '.$bike['name'] => BikeModel::updateOrCreate(
                ['make' => $bike['make'], 'name' => $bike['name']],
                ['engine_cc' => $bike['engine_cc'], 'description' => $bike['description']],
            ),
        ]);

        $products = [
            ['sku' => 'BRK-PAD-210', 'name' => 'Front Disc Brake Pads (Set)', 'category' => 'Brakes', 'brand' => 'Brembo', 'price' => 29.00, 'sale_price' => 24.00, 'stock_quantity' => 42, 'bikes' => ['Honda CB 125F', 'Yamaha YBR 125', 'Honda CG 125']],
            ['sku' => 'CHN-520-XW', 'name' => '520 X-Ring Drive Chain (120L)', 'category' => 'Chain & Sprocket', 'brand' => 'DID', 'price' => 38.50, 'sale_price' => null, 'stock_quantity' => 18, 'bikes' => ['Suzuki GS 150', 'Honda CB 125F', 'Yamaha YBR 125']],
            ['sku' => 'BAT-12V-7AH', 'name' => '12V 7Ah Maintenance-Free Battery', 'category' => 'Electrical', 'brand' => 'Yuasa', 'price' => 52.00, 'sale_price' => 46.00, 'stock_quantity' => 3, 'bikes' => ['Honda CG 125', 'Honda CD 70', 'Honda CB 125F', 'Yamaha YBR 125', 'Suzuki GS 150']],
            ['sku' => 'AIR-FLT-HD', 'name' => 'High-Flow Air Filter', 'category' => 'Filters', 'brand' => 'K&N', 'price' => 22.00, 'sale_price' => 18.75, 'stock_quantity' => 25, 'bikes' => ['Yamaha YBR 125', 'Honda CB 125F']],
            ['sku' => 'CLU-KIT-160', 'name' => 'Clutch Plate & Spring Kit', 'category' => 'Engine Parts', 'brand' => null, 'price' => 61.20, 'sale_price' => null, 'stock_quantity' => 0, 'bikes' => ['Honda CG 125', 'Honda CD 70'], 'is_active' => false],
            ['sku' => 'LED-HL-H4', 'name' => 'LED Headlight Bulb H4', 'category' => 'Electrical', 'brand' => 'Philips', 'price' => 34.90, 'sale_price' => 29.90, 'stock_quantity' => 60, 'bikes' => array_keys($bikes->all())],
            ['sku' => 'SPK-CR7HSA', 'name' => 'Spark Plug CR7HSA', 'category' => 'Engine Parts', 'brand' => 'NGK', 'price' => 6.50, 'sale_price' => null, 'stock_quantity' => 80, 'bikes' => array_keys($bikes->all())],
            ['sku' => 'OIL-10W40-1L', 'name' => 'Engine Oil 10W-40 (1 Litre)', 'category' => 'Engine Parts', 'brand' => 'Castrol', 'price' => 9.00, 'sale_price' => 8.00, 'stock_quantity' => 40, 'bikes' => array_keys($bikes->all())],
            ['sku' => 'SHK-REAR-CD70', 'name' => 'Rear Shock Absorber (Pair)', 'category' => 'Suspension', 'brand' => null, 'price' => 44.00, 'sale_price' => null, 'stock_quantity' => 2, 'bikes' => ['Honda CD 70', 'Honda CG 125']],
        ];

        foreach ($products as $item) {
            $product = Product::updateOrCreate(
                ['sku' => $item['sku']],
                [
                    'name' => $item['name'],
                    'category_id' => $categories[$item['category']]->id,
                    'brand_id' => $item['brand'] ? $brands[$item['brand']]->id : null,
                    'description' => null,
                    'price' => $item['price'],
                    'sale_price' => $item['sale_price'],
                    'stock_quantity' => $item['stock_quantity'],
                    'is_active' => $item['is_active'] ?? true,
                ]
            );

            $product->bikeModels()->sync(
                collect($item['bikes'])->map(fn ($key) => is_int($key) ? $bikes->values()[$key]->id : $bikes[$key]->id)->all()
            );
        }
    }
}
