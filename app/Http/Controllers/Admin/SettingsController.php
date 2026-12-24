<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\StoreSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', ['site' => StoreSettings::all()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'full_name' => ['nullable', 'string', 'max:100'],
            'tagline' => ['nullable', 'string', 'max:150'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'whatsapp' => ['nullable', 'digits_between:8,15'],
            'email' => ['nullable', 'email', 'max:120'],
            'hours' => ['nullable', 'string', 'max:120'],
            'currency' => ['required', 'string', 'max:10'],
            'hero_title' => ['nullable', 'string', 'max:120'],
            'hero_highlight' => ['nullable', 'string', 'max:120'],
            'hero_subtitle' => ['nullable', 'string', 'max:200'],
            'facebook' => ['nullable', 'url', 'max:255'],
            'youtube' => ['nullable', 'url', 'max:255'],
            'instagram' => ['nullable', 'url', 'max:255'],
            'tiktok' => ['nullable', 'url', 'max:255'],
            'tagline_ur' => ['nullable', 'string', 'max:150'],
            'hero_title_ur' => ['nullable', 'string', 'max:120'],
            'hero_highlight_ur' => ['nullable', 'string', 'max:120'],
            'hero_subtitle_ur' => ['nullable', 'string', 'max:200'],
            'address_ur' => ['nullable', 'string', 'max:255'],
            'hours_ur' => ['nullable', 'string', 'max:120'],
            'bank_name' => ['nullable', 'string', 'max:100'],
            'bank_account_title' => ['nullable', 'string', 'max:100'],
            'bank_account_number' => ['nullable', 'string', 'max:60'],
            'jazzcash_number' => ['nullable', 'string', 'max:30'],
            'easypaisa_number' => ['nullable', 'string', 'max:30'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'favicon' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:512'],
            'hero_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
        ], [
            'whatsapp.digits_between' => 'WhatsApp number must contain only digits with country code, e.g. 923001234567.',
        ]);

        // Text settings: an empty field clears the value (hides it on the storefront).
        $text = [];
        foreach (StoreSettings::textKeys() as $key) {
            $text[$key] = (string) ($data[$key] ?? '');
        }
        StoreSettings::saveText($text);

        // Image settings: upload replaces the old file; remove checkbox clears it.
        foreach (StoreSettings::FILE_KEYS as $key) {
            if ($request->hasFile($key)) {
                StoreSettings::saveFile($key, $request->file($key));
            } elseif ($request->boolean('remove_'.$key)) {
                StoreSettings::deleteFile($key);
            }
        }

        return redirect()->route('admin.settings.edit')
            ->with('success', 'Settings saved. The storefront now shows the updated details.');
    }
}
