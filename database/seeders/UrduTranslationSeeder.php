<?php

namespace Database\Seeders;

use App\Models\BikeModel;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Urdu text for the sample catalogue. Matches rows by their English key, so it is
 * safe to run again. Admins can edit any Urdu field later from the admin forms.
 */
class UrduTranslationSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Engine Parts' => ['انجن کے پرزے', 'پسٹن، گیسکٹ، والوز، کلچ پلیٹیں اور مزید۔'],
            'Brakes' => ['بریک سسٹم', 'ڈسک پیڈز، بریک شوز، ڈسکس اور بریک لائنز۔'],
            'Chain & Sprocket' => ['چین اور سپراکٹ', 'ڈرائیو چینز، اگلے اور پچھلے سپراکٹ سیٹ۔'],
            'Tyres & Wheels' => ['ٹائر اور پہیے', 'ٹیوبز، ٹائر، رِم اور اسپوکس۔'],
            'Electrical' => ['الیکٹریکل پارٹس', 'بیٹریاں، بلب، انڈیکیٹرز اور وائرنگ۔'],
            'Filters' => ['فلٹرز', 'ایئر، آئل اور فیول فلٹرز۔'],
            'Suspension' => ['سسپنشن', 'شاک ابزاربرز، فورک آئل اور سسپنشن کے پرزے۔'],
        ];

        foreach ($categories as $name => [$nameUr, $descriptionUr]) {
            Category::where('name', $name)->update([
                'name_ur' => $nameUr,
                'description_ur' => $descriptionUr,
            ]);
        }

        $brands = [
            'Brembo' => 'پریمیم بریکنگ سسٹم۔',
            'DID' => 'ڈرائیو چینز اور سپراکٹس۔',
            'Yuasa' => 'موٹر سائیکلوں اور اسکوٹروں کے لیے بیٹریاں۔',
            'K&N' => 'ہائی پرفارمنس ایئر فلٹرز۔',
            'Philips' => 'لائٹنگ اور بلب۔',
            'NGK' => 'اسپارک پلگ۔',
            'Castrol' => 'انجن آئل۔',
        ];

        foreach ($brands as $name => $descriptionUr) {
            Brand::where('name', $name)->update(['description_ur' => $descriptionUr]);
        }

        $bikes = [
            'Honda CG 125' => 'مقبول کمیوٹر موٹر سائیکل۔',
            'Honda CD 70' => 'کفایتی 70cc کمیوٹر بائیک۔',
            'Honda CB 125F' => 'اسپورٹی 125cc اسٹریٹ بائیک۔',
            'Yamaha YBR 125' => 'آرام دہ 125cc روزمرہ سواری۔',
            'Suzuki GS 150' => '150cc پرفارمنس کمیوٹر۔',
        ];

        foreach ($bikes as $fullName => $descriptionUr) {
            $bike = BikeModel::all()->first(fn (BikeModel $b) => $b->full_name === $fullName);
            $bike?->update(['description_ur' => $descriptionUr]);
        }

        $products = [
            'BRK-PAD-210' => 'فرنٹ ڈسک بریک پیڈز (سیٹ)',
            'CHN-520-XW' => '520 ایکس-رنگ ڈرائیو چین (120 لنک)',
            'BAT-12V-7AH' => '12 وولٹ 7 ایم ایچ بغیر دیکھ بھال کی بیٹری',
            'AIR-FLT-HD' => 'ہائی فلو ایئر فلٹر',
            'CLU-KIT-160' => 'کلچ پلیٹ اور اسپرنگ کٹ',
            'LED-HL-H4' => 'ایل ای ڈی ہیڈلائٹ بلب H4',
            'SPK-CR7HSA' => 'اسپارک پلگ CR7HSA',
            'OIL-10W40-1L' => 'انجن آئل 10W-40 (1 لیٹر)',
            'SHK-REAR-CD70' => 'پچھلا شاک ابزاربر (جوڑا)',
        ];

        foreach ($products as $sku => $nameUr) {
            Product::where('sku', $sku)->update(['name_ur' => $nameUr]);
        }
    }
}
