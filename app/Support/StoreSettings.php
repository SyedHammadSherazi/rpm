<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Storefront settings editable from the admin panel.
 * DB rows override the defaults from config/store.php.
 */
class StoreSettings
{
    /** Settings that have an Urdu variant (<key>_ur). */
    public const TRANSLATABLE = ['tagline', 'hero_title', 'hero_highlight', 'hero_subtitle', 'address', 'hours'];

    /** Image settings: stored as a path relative to public/, e.g. images/store/logo-x.png */
    public const FILE_KEYS = ['logo', 'favicon', 'hero_image'];

    public const STORE_PATH = 'images/store';

    public static function defaults(): array
    {
        $c = config('store');

        return [
            'name' => $c['name'],
            'full_name' => $c['full_name'],
            'tagline' => $c['tagline'],
            'address' => $c['address'],
            'phone' => $c['phone'],
            'whatsapp' => $c['whatsapp'],
            'email' => $c['email'],
            'hours' => $c['hours'],
            'currency' => $c['currency'],
            'hero_title' => 'Your Trusted',
            'hero_highlight' => 'Motorcycle Parts Partner',
            'hero_subtitle' => 'Genuine Quality • Fair Pricing • Expert Guidance',
            'facebook' => $c['social']['facebook'],
            'youtube' => $c['social']['youtube'],
            'instagram' => $c['social']['instagram'],
            'tiktok' => $c['social']['tiktok'],
            'tagline_ur' => 'ہم سامان نہیں بیچتے، ہم اعتماد بیچتے ہیں۔',
            'hero_title_ur' => 'آپ کا بھروسے مند',
            'hero_highlight_ur' => 'موٹر سائیکل پارٹس پارٹنر',
            'hero_subtitle_ur' => 'معیاری کوالٹی • مناسب قیمت • ماہرانہ رہنمائی',
            'address_ur' => 'لاہور، پاکستان',
            'hours_ur' => 'پیر تا ہفتہ، صبح 9 بجے تا شام 8 بجے',
            'bank_name' => '',
            'bank_account_title' => '',
            'bank_account_number' => '',
            'jazzcash_number' => '',
            'easypaisa_number' => '',
        ];
    }

    /** Text settings (no files), keyed by setting name. */
    public static function textKeys(): array
    {
        return array_keys(self::defaults());
    }

    /**
     * Resolved values for views. File settings are returned as public URLs or null.
     */
    public static function all(): array
    {
        $stored = Setting::query()->pluck('value', 'key')->all();
        $values = [];

        foreach (self::defaults() as $key => $default) {
            $values[$key] = array_key_exists($key, $stored) ? (string) $stored[$key] : $default;
        }

        $values['social'] = array_filter([
            'facebook' => $values['facebook'],
            'youtube' => $values['youtube'],
            'instagram' => $values['instagram'],
            'tiktok' => $values['tiktok'],
        ]);

        foreach (self::FILE_KEYS as $key) {
            $values[$key] = ! empty($stored[$key]) ? asset($stored[$key]) : null;
        }

        // Urdu site: use the Urdu variant when it has text.
        if (app()->getLocale() === 'ur') {
            foreach (self::TRANSLATABLE as $key) {
                $urdu = array_key_exists($key.'_ur', $stored) ? $stored[$key.'_ur'] : self::defaults()[$key.'_ur'];
                if (filled($urdu)) {
                    $values[$key] = (string) $urdu;
                }
            }
        }

        return $values;
    }

    /** Raw stored file path for a file setting, or null. */
    public static function storedPath(string $key): ?string
    {
        return Setting::where('key', $key)->value('value') ?: null;
    }

    public static function saveText(array $values): void
    {
        foreach ($values as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        }

    }

    /** Store an uploaded file under public/images/store and record its path. */
    public static function saveFile(string $key, \Illuminate\Http\UploadedFile $file): void
    {
        self::deleteFile($key);

        $dir = public_path(self::STORE_PATH);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $name = $key.'-'.bin2hex(random_bytes(6)).'.'.$file->extension();
        $file->move($dir, $name);

        Setting::updateOrCreate(['key' => $key], ['value' => self::STORE_PATH.'/'.$name]);
    }

    /** Remove the file for a setting and clear its record. */
    public static function deleteFile(string $key): void
    {
        $path = self::storedPath($key);

        if ($path && str_starts_with($path, self::STORE_PATH.'/')) {
            $full = public_path($path);
            if (is_file($full)) {
                unlink($full);
            }
        }

        Setting::updateOrCreate(['key' => $key], ['value' => '']);
    }
}
