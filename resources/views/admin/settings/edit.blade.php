@extends('admin.layout')

@section('title', 'Site Settings')
@section('heading', 'Site Settings')
@section('breadcrumb', 'Storefront')

@section('content')
@php
    $input = 'mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500';
    $label = 'block text-sm font-medium text-slate-700';
    $error = 'mt-1 text-sm text-red-600';
    $hint = 'mt-1 text-xs text-slate-500';
@endphp

<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="max-w-5xl space-y-6">
    @csrf
    @method('PUT')

    {{-- General --}}
    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-base font-semibold text-slate-900">General</h2>
        <p class="mb-5 text-sm text-slate-500">Name and wording shown in the header, footer and top bar.</p>
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <label for="name" class="{{ $label }}">Short name (logo text) <span class="text-red-500">*</span></label>
                <input id="name" name="name" type="text" maxlength="50" required value="{{ old('name', $site['name']) }}" class="{{ $input }}">
                @error('name') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="full_name" class="{{ $label }}">Full name</label>
                <input id="full_name" name="full_name" type="text" maxlength="100" value="{{ old('full_name', $site['full_name']) }}" class="{{ $input }}">
                @error('full_name') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
            <div class="md:col-span-2">
                <label for="tagline" class="{{ $label }}">Tagline</label>
                <input id="tagline" name="tagline" type="text" maxlength="150" value="{{ old('tagline', $site['tagline']) }}" class="{{ $input }}">
                @error('tagline') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="currency" class="{{ $label }}">Currency label <span class="text-red-500">*</span></label>
                <input id="currency" name="currency" type="text" maxlength="10" required value="{{ old('currency', $site['currency']) }}" class="{{ $input }}">
                <p class="{{ $hint }}">Shown before prices, e.g. Rs. or $.</p>
                @error('currency') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="hours" class="{{ $label }}">Opening hours</label>
                <input id="hours" name="hours" type="text" maxlength="120" value="{{ old('hours', $site['hours']) }}" class="{{ $input }}">
                @error('hours') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
        </div>
    </section>

    {{-- Contact --}}
    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-base font-semibold text-slate-900">Contact details</h2>
        <p class="mb-5 text-sm text-slate-500">Used in the top bar, contact section, footer and "Add to Cart" WhatsApp links.</p>
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div class="md:col-span-2">
                <label for="address" class="{{ $label }}">Address</label>
                <input id="address" name="address" type="text" maxlength="255" value="{{ old('address', $site['address']) }}" class="{{ $input }}">
                @error('address') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="phone" class="{{ $label }}">Phone (display)</label>
                <input id="phone" name="phone" type="text" maxlength="40" value="{{ old('phone', $site['phone']) }}" placeholder="+92 300 1234567" class="{{ $input }}">
                @error('phone') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="whatsapp" class="{{ $label }}">WhatsApp number</label>
                <input id="whatsapp" name="whatsapp" type="text" inputmode="numeric" value="{{ old('whatsapp', $site['whatsapp']) }}" placeholder="923001234567" class="{{ $input }}">
                <p class="{{ $hint }}">Digits only, with country code, no + or spaces.</p>
                @error('whatsapp') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="{{ $label }}">Email</label>
                <input id="email" name="email" type="email" maxlength="120" value="{{ old('email', $site['email']) }}" class="{{ $input }}">
                @error('email') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
        </div>
    </section>

    {{-- Homepage --}}
    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-base font-semibold text-slate-900">Homepage banner</h2>
        <p class="mb-5 text-sm text-slate-500">The big headline on the home page. The highlight is shown in yellow on its own line.</p>
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <label for="hero_title" class="{{ $label }}">Headline</label>
                <input id="hero_title" name="hero_title" type="text" maxlength="120" value="{{ old('hero_title', $site['hero_title']) }}" class="{{ $input }}">
                @error('hero_title') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="hero_highlight" class="{{ $label }}">Highlight (yellow)</label>
                <input id="hero_highlight" name="hero_highlight" type="text" maxlength="120" value="{{ old('hero_highlight', $site['hero_highlight']) }}" class="{{ $input }}">
                @error('hero_highlight') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
            <div class="md:col-span-2">
                <label for="hero_subtitle" class="{{ $label }}">Sub-line</label>
                <input id="hero_subtitle" name="hero_subtitle" type="text" maxlength="200" value="{{ old('hero_subtitle', $site['hero_subtitle']) }}" class="{{ $input }}">
                <p class="{{ $hint }}">Use • between points, e.g. Genuine Quality • Fair Pricing • Expert Guidance.</p>
                @error('hero_subtitle') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
        </div>
    </section>

    {{-- Urdu text --}}
    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-base font-semibold text-slate-900">Urdu text (اردو)</h2>
        <p class="mb-5 text-sm text-slate-500">Shown on the storefront when a visitor selects اردو. Leave empty to use the English text.</p>
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            @foreach ([
                'tagline_ur' => 'Tagline',
                'hero_title_ur' => 'Headline',
                'hero_highlight_ur' => 'Highlight (yellow)',
                'hero_subtitle_ur' => 'Sub-line',
                'address_ur' => 'Address',
                'hours_ur' => 'Opening hours',
            ] as $key => $text)
                <div class="{{ in_array($key, ['tagline_ur', 'hero_subtitle_ur']) ? 'md:col-span-2' : '' }}">
                    <label for="{{ $key }}" class="{{ $label }}">{{ $text }} (اردو)</label>
                    <input id="{{ $key }}" name="{{ $key }}" type="text" maxlength="200" dir="rtl" value="{{ old($key, $site[$key]) }}" class="{{ $input }}">
                    @error($key) <p class="{{ $error }}">{{ $message }}</p> @enderror
                </div>
            @endforeach
        </div>
    </section>

    {{-- Manual payment --}}
    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-base font-semibold text-slate-900">Manual payment details</h2>
        <p class="mb-5 text-sm text-slate-500">Shown to customers at checkout. Leave a field empty to hide it.</p>
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            @foreach ([
                'bank_name' => 'Bank name',
                'bank_account_title' => 'Account title',
                'bank_account_number' => 'Account number / IBAN',
                'jazzcash_number' => 'JazzCash number',
                'easypaisa_number' => 'Easypaisa number',
            ] as $key => $text)
                <div>
                    <label for="{{ $key }}" class="{{ $label }}">{{ $text }}</label>
                    <input id="{{ $key }}" name="{{ $key }}" type="text" maxlength="100" value="{{ old($key, $site[$key]) }}" class="{{ $input }}">
                    @error($key) <p class="{{ $error }}">{{ $message }}</p> @enderror
                </div>
            @endforeach
        </div>
    </section>

    {{-- Social --}}
    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-base font-semibold text-slate-900">Social media</h2>
        <p class="mb-5 text-sm text-slate-500">Leave empty to hide a network in the footer.</p>
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            @foreach (['facebook' => 'Facebook', 'youtube' => 'YouTube', 'instagram' => 'Instagram', 'tiktok' => 'TikTok'] as $key => $text)
                <div>
                    <label for="{{ $key }}" class="{{ $label }}">{{ $text }} URL</label>
                    <input id="{{ $key }}" name="{{ $key }}" type="url" maxlength="255" value="{{ old($key, $site[$key]) }}" placeholder="https://" class="{{ $input }}">
                    @error($key) <p class="{{ $error }}">{{ $message }}</p> @enderror
                </div>
            @endforeach
        </div>
    </section>

    {{-- Branding / images --}}
    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-base font-semibold text-slate-900">Logo &amp; images</h2>
        <p class="mb-5 text-sm text-slate-500">PNG, JPG or WebP. Uploading a new file replaces the old one.</p>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
            @foreach ([
                'logo' => ['Logo', 'Header and footer. Max 2 MB.', 'h-16'],
                'favicon' => ['Favicon (browser tab icon)', 'Square image, max 512 KB.', 'h-10'],
                'hero_image' => ['Homepage hero image', 'Shown on the right of the banner. Max 4 MB.', 'h-40'],
            ] as $key => [$text, $help, $h])
                <div class="rounded-lg border border-slate-200 p-4">
                    <p class="text-sm font-semibold text-slate-800">{{ $text }}</p>
                    <p class="{{ $hint }}">{{ $help }}</p>

                    <div class="mt-3 flex h-28 items-center justify-center rounded-md bg-slate-50">
                        @if ($site[$key])
                            <img src="{{ $site[$key] }}?v={{ time() }}" alt="{{ $text }} preview" class="max-h-24 max-w-full object-contain">
                        @else
                            <span class="text-xs text-slate-400">No image uploaded</span>
                        @endif
                    </div>

                    <input id="{{ $key }}" name="{{ $key }}" type="file" accept="image/png,image/jpeg,image/webp" class="mt-3 block w-full text-sm text-slate-600 file:mr-3 file:rounded-md file:border-0 file:bg-indigo-50 file:px-3 file:py-1.5 file:font-medium file:text-indigo-700 hover:file:bg-indigo-100">
                    @error($key) <p class="{{ $error }}">{{ $message }}</p> @enderror

                    @if ($site[$key])
                        <label class="mt-3 flex items-center gap-2 text-sm text-slate-600">
                            <input type="checkbox" name="remove_{{ $key }}" value="1" class="rounded border-slate-300 text-red-600 focus:ring-red-500">
                            Remove current image
                        </label>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('store.home') }}" target="_blank" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">View storefront</a>
        <button type="submit" class="rounded-lg bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Save settings</button>
    </div>
</form>
@endsection
