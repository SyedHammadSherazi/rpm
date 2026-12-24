<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ur' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if ($site['favicon'])<link rel="icon" href="{{ $site['favicon'] }}">@endif
    <title>@yield('title', $site['hero_highlight']) | {{ $site['full_name'] }}</title>
    @if (app()->getLocale() === 'ur')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Nastaliq+Urdu:wght@400;700&display=swap" rel="stylesheet">
    @endif
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --red: #e11d2e; --red-dark: #b91c1c; --navy: #0b1f4b; --navy-dark: #071535;
            --yellow: #facc15; --ink: #111827; --muted: #6b7280; --line: #e5e7eb; --bg: #f4f5f7; --green: #15803d;
        }
        html { scroll-behavior: smooth; }
        body { font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; color: var(--ink); background: var(--bg); line-height: 1.45; }
        a { color: inherit; text-decoration: none; }
        .container { width: min(1240px, 94%); margin: 0 auto; }

        /* Top bar */
        .topbar { background: var(--navy); color: #e2e8f0; font-size: 14px; }
        .topbar .container { display: flex; justify-content: space-between; align-items: center; height: 40px; gap: 16px; }
        .topbar .info { display: flex; gap: 22px; flex-wrap: wrap; }
        .topbar .tagline { font-style: italic; font-weight: 700; color: #fff; }
        .topbar .tagline em { color: var(--yellow); font-style: italic; }

        /* Header */
        header.site { background: #fff; border-bottom: 1px solid var(--line); position: sticky; top: 0; z-index: 20; }
        header.site .container { display: flex; align-items: center; justify-content: space-between; height: 78px; gap: 20px; }
        .logo { display: flex; align-items: center; gap: 10px; }
        .logo-mark { width: 46px; height: 46px; border-radius: 50%; background: var(--navy); color: #fff; display: grid; place-items: center; font-weight: 900; font-size: 18px; border: 3px solid var(--red); }
        .logo-text { line-height: 1; }
        .site-logo { height: 48px; width: auto; max-width: 220px; object-fit: contain; display: block; }
        .logo-text strong { display: block; color: var(--red); font-size: 30px; font-weight: 900; letter-spacing: -.5px; font-style: italic; }
        .logo-text span { display: block; color: var(--navy); font-size: 12px; font-weight: 700; font-style: italic; }
        nav.menu { display: flex; align-items: center; gap: 6px; font-weight: 600; font-size: 15px; }
        nav.menu a { padding: 9px 14px; border-radius: 8px; }
        nav.menu a:hover { color: var(--red); }
        nav.menu a.active { background: var(--red); color: #fff; }
        .header-actions { display: flex; align-items: center; gap: 18px; font-size: 14px; font-weight: 600; }
        .header-actions .icon-btn { width: 36px; height: 36px; display: grid; place-items: center; color: var(--ink); }
        .header-actions .login { display: flex; align-items: center; gap: 8px; border-left: 1px solid var(--line); padding-left: 18px; }
        .header-actions .login:hover { color: var(--red); }
        .cart-link { position: relative; width: 40px; height: 40px; display: grid; place-items: center; border-radius: 10px; color: var(--ink); }
        .cart-link:hover { color: var(--red); background: #fff1f2; }
        .cart-badge { position: absolute; top: 0; right: 0; min-width: 19px; height: 19px; padding: 0 5px; border-radius: 999px; background: var(--red); color: #fff; font-size: 11px; font-weight: 800; display: inline-flex; align-items: center; justify-content: center; border: 2px solid #fff; }
        .toast { position: fixed; right: 20px; bottom: 20px; z-index: 50; max-width: 340px; background: var(--navy); color: #fff; padding: 14px 18px; border-radius: 10px; box-shadow: 0 10px 30px rgba(15,23,42,.25); font-weight: 600; font-size: 14px; opacity: 0; transform: translateY(12px); transition: opacity .2s, transform .2s; pointer-events: none; }
        .toast.show { opacity: 1; transform: none; }
        .toast.ok { border-left: 5px solid #22c55e; }
        .toast.err { border-left: 5px solid var(--red); }
        .product form, .product .add-form { margin-top: auto; }
        .product form .btn, .product .add-form .btn { width: 100%; }
        .stepper { display: inline-flex; align-items: center; border: 1px solid #cbd5e1; border-radius: 10px; overflow: hidden; background: #fff; }
        .stepper .step { width: 38px; height: 38px; border: 0; background: #f8fafc; font-size: 20px; font-weight: 700; color: var(--ink); cursor: pointer; }
        .stepper .step:hover:not(:disabled) { background: #fee2e2; color: var(--red); }
        .stepper .step:disabled { color: #cbd5e1; cursor: not-allowed; }
        .stepper .qty-value { min-width: 44px; text-align: center; font-weight: 800; font-size: 15px; }
        .btn:disabled { opacity: .6; cursor: not-allowed; }
        form.is-busy { opacity: .55; pointer-events: none; }
        .btn-outline-sm { padding: 8px 12px; border-radius: 8px; border: 1px solid #cbd5e1; background: #fff; font-weight: 600; font-size: 13px; cursor: pointer; }
        .cart-layout { display: grid; grid-template-columns: 1fr 340px; gap: 24px; align-items: start; }
        .cart-list { display: grid; gap: 14px; }
        .cart-row { background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 16px; display: grid; grid-template-columns: 90px 1fr auto auto auto; gap: 16px; align-items: center; }
        .cart-thumb { width: 90px; height: 90px; border-radius: 10px; background: linear-gradient(160deg,#f8fafc,#e2e8f0); display: grid; place-items: center; font-family: ui-monospace, Consolas, monospace; font-size: 11px; font-weight: 700; color: #475569; text-align: center; padding: 6px; }
        .cart-info h3 { font-size: 16px; }
        .cart-info .price { color: var(--red); font-weight: 800; margin-top: 4px; }
        .qty-form { display: flex; gap: 6px; align-items: center; }
        .qty-form input { width: 70px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 7px 8px; font-size: 14px; }
        .line-total { font-weight: 800; min-width: 110px; text-align: right; }
        .remove { background: none; border: none; color: #b91c1c; font-weight: 600; font-size: 13px; cursor: pointer; }
        .summary { background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 22px; position: sticky; top: 100px; display: grid; gap: 12px; }
        .summary h3 { font-size: 18px; }
        .sum-row { display: flex; justify-content: space-between; font-size: 15px; }
        .sum-row.total { font-size: 19px; font-weight: 900; border-top: 1px solid var(--line); padding-top: 12px; }
        .checkout-layout { display: grid; grid-template-columns: 1.4fr 1fr; gap: 24px; align-items: start; }
        .panel { background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 24px; }
        .panel h2 { font-size: 18px; font-weight: 800; margin-bottom: 14px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .form-grid .full { grid-column: 1 / -1; }
        .field label { display: block; font-size: 13px; font-weight: 700; color: #374151; margin-bottom: 5px; }
        .field input, .field select, .field textarea { width: 100%; border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px 12px; font-size: 15px; font-family: inherit; background: #fff; }
        .field textarea { min-height: 80px; resize: vertical; }
        .field .err { color: #b91c1c; font-size: 13px; margin-top: 4px; }
        .alert { border-radius: 10px; padding: 12px 16px; font-size: 14px; margin-bottom: 18px; }
        .alert.err { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        .alert.ok { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }
        .pay-box { background: #f8fafc; border: 1px dashed #94a3b8; border-radius: 10px; padding: 14px; font-size: 14px; display: grid; gap: 6px; }
        .status { border-radius: 14px; padding: 22px; display: grid; gap: 6px; }
        .status.pending { background: #fffbeb; border: 1px solid #fcd34d; color: #92400e; }
        .status.approved { background: #f0fdf4; border: 1px solid #86efac; color: #166534; }
        .status.rejected { background: #fef2f2; border: 1px solid #fca5a5; color: #991b1b; }
        .status h2 { font-size: 22px; font-weight: 900; }
        .kv { display: grid; grid-template-columns: 150px 1fr; gap: 8px 14px; font-size: 14px; }
        .kv dt { color: var(--muted); }
        .kv dd { font-weight: 600; }
        table.items { width: 100%; border-collapse: collapse; font-size: 14px; }
        table.items th { text-align: left; font-size: 12px; text-transform: uppercase; color: var(--muted); padding: 8px; border-bottom: 1px solid var(--line); }
        table.items td { padding: 10px 8px; border-bottom: 1px solid #f1f5f9; }
        table.items .r { text-align: right; }

        /* Buttons */
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 22px; border-radius: 8px; font-weight: 700; font-size: 15px; border: 2px solid transparent; cursor: pointer; white-space: nowrap; }
        .btn-red { background: var(--red); color: #fff; }
        .btn-red:hover { background: var(--red-dark); }
        .btn-ghost { border-color: #fff; color: #fff; background: transparent; }
        .btn-ghost:hover { background: rgba(255,255,255,.12); }
        .btn-sm { padding: 9px 14px; font-size: 14px; width: 100%; }

        /* Hero */
        .hero { position: relative; overflow: hidden; background: linear-gradient(100deg, #0b1f4b 0%, #1e293b 40%, #b91c1c 100%); color: #fff; min-height: 300px; }
        .hero::after { content: ""; position: absolute; right: -80px; bottom: -120px; width: 480px; height: 480px; border-radius: 50%; border: 90px solid rgba(250,204,21,.12); }
        .hero .container { position: relative; z-index: 1; display: grid; grid-template-columns: 1.1fr 1fr; align-items: center; gap: 30px; padding: 56px 0 90px; }
        .hero h1 { font-size: clamp(34px, 4.6vw, 58px); font-weight: 900; line-height: 1.05; }
        .hero h1 .yellow { display: block; color: var(--yellow); font-style: italic; }
        .hero .sub { margin-top: 16px; font-size: 18px; font-weight: 600; }
        .hero .sub span { color: var(--yellow); margin: 0 8px; }
        .hero .btn-row { margin-top: 26px; display: flex; gap: 14px; flex-wrap: wrap; }
        .hero-art { min-height: 240px; display: grid; place-items: center; }
        .hero-art img { max-height: 300px; width: auto; }
        .hero-art .brandmark { font-size: 64px; font-weight: 900; font-style: italic; color: rgba(255,255,255,.9); }

        /* Search bar */
        .search-wrap { position: relative; z-index: 5; margin-top: -48px; }
        .search-bar { background: #fff; border-radius: 12px; box-shadow: 0 10px 30px rgba(15,23,42,.12); padding: 14px; display: grid; grid-template-columns: 1.4fr 1fr 1fr auto; gap: 12px; }
        .search-bar input, .search-bar select { width: 100%; border: 1px solid #d1d5db; border-radius: 8px; padding: 12px 14px; font-size: 15px; background: #fff; color: var(--ink); }
        .search-bar .btn { padding: 12px 34px; }

        /* Sections */
        section { padding: 44px 0; }
        .title { font-size: 30px; font-weight: 900; line-height: 1.1; }
        .title .red { color: var(--red); display: block; }
        .title-underline { width: 60px; height: 3px; background: var(--red); margin-top: 8px; border-radius: 3px; }
        .muted { color: var(--muted); }

        /* Categories */
        .cat-grid { display: grid; grid-template-columns: repeat(8, 1fr); gap: 14px; margin-top: 26px; }
        .cat-card { background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 22px 10px 16px; text-align: center; display: flex; flex-direction: column; align-items: center; gap: 10px; transition: transform .15s, box-shadow .15s; }
        .cat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 22px rgba(15,23,42,.08); }
        .cat-icon { width: 72px; height: 72px; border-radius: 50%; background: #fff1f2; display: grid; place-items: center; font-size: 36px; }
        .cat-card h3 { font-size: 14px; font-weight: 700; }
        .cat-card small { color: var(--muted); font-size: 12px; }

        /* Featured */
        .featured { display: grid; grid-template-columns: 220px 1fr; gap: 26px; align-items: start; }
        .featured-intro .title { font-size: 28px; }
        .featured-intro p { margin: 14px 0 18px; color: var(--muted); }
        .product-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 16px; }
        .product { background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 14px; display: flex; flex-direction: column; gap: 6px; }
        .product .thumb { height: 130px; border-radius: 10px; background: linear-gradient(160deg, #f8fafc, #e2e8f0); display: grid; place-items: center; font-size: 56px; position: relative; }
        .product .sale { position: absolute; top: 8px; left: 8px; background: var(--red); color: #fff; font-size: 11px; font-weight: 800; padding: 3px 8px; border-radius: 6px; }
        .product h3 { font-size: 15px; font-weight: 700; margin-top: 6px; min-height: 40px; }
        .product .fits { font-size: 13px; color: var(--muted); }
        .product .price { color: var(--red); font-weight: 800; font-size: 18px; margin-top: 2px; }
        .product .price s { color: #9ca3af; font-size: 13px; font-weight: 500; margin-left: 6px; }
        .stock { font-size: 13px; font-weight: 600; color: var(--green); }
        .stock.out { color: #b91c1c; }
        .product .btn { margin-top: auto; padding: 10px; font-size: 14px; }
        .empty { background: #fff; border: 1px dashed #cbd5e1; border-radius: 14px; padding: 40px; text-align: center; color: var(--muted); grid-column: 1 / -1; }

        /* Brands + why */
        .split { display: grid; grid-template-columns: 1.6fr 1fr; gap: 26px; }
        .brand-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-top: 22px; }
        .brand-tile { background: #fff; border: 1px solid var(--line); border-radius: 14px; height: 96px; display: grid; place-items: center; font-weight: 900; font-size: 20px; letter-spacing: .5px; color: var(--navy); text-align: center; padding: 8px; }
        .brand-tile.other { color: var(--muted); font-size: 15px; flex-direction: column; }
        .why { background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 22px; }
        .why h3 { font-size: 22px; font-weight: 900; margin-bottom: 16px; }
        .why h3 .red { color: var(--red); }
        .why-items { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; text-align: center; }
        .why-item .ico { font-size: 32px; }
        .why-item p { font-size: 13px; font-weight: 700; margin-top: 6px; }

        /* Promo + help */
        .promo-row { display: grid; grid-template-columns: 1.3fr 1fr; gap: 20px; }
        .promo { border-radius: 14px; padding: 34px; background: linear-gradient(100deg, #0b1f4b, #1e3a8a); color: #fff; min-height: 170px; display: flex; flex-direction: column; justify-content: center; }
        .promo h3 { font-size: 30px; font-weight: 900; line-height: 1.1; }
        .promo h3 span { color: var(--yellow); font-style: italic; }
        .promo p { margin-top: 10px; color: #cbd5e1; }
        .help { border-radius: 14px; padding: 26px; background: var(--red); color: #fff; display: flex; flex-direction: column; justify-content: center; gap: 6px; }
        .help h3 { font-size: 26px; font-weight: 900; }
        .help p { font-size: 15px; opacity: .95; }
        .wa { margin-top: 10px; display: inline-flex; align-items: center; gap: 8px; background: #fff; color: #15803d; padding: 10px 16px; border-radius: 8px; font-weight: 700; width: fit-content; }

        /* Contact */
        .contact { background: var(--navy-dark); color: #e2e8f0; border-radius: 18px; padding: 36px; display: grid; grid-template-columns: 1.2fr 1fr; gap: 26px; align-items: center; }
        .contact h2 { color: #fff; font-size: 26px; font-weight: 900; }
        .contact p { color: #cbd5e1; margin-top: 8px; }
        .contact ul { list-style: none; display: grid; gap: 10px; font-size: 15px; }
        .contact li strong { color: #fff; display: inline-block; width: 80px; }

        /* Footer */
        footer { background: var(--navy); color: #cbd5e1; margin-top: 30px; }
        footer .cols { display: grid; grid-template-columns: 1.4fr 1fr 1fr 1fr; gap: 30px; padding: 44px 0 30px; }
        footer h4 { color: #fff; font-size: 15px; margin-bottom: 14px; }
        footer ul { list-style: none; display: grid; gap: 8px; font-size: 14px; }
        footer a:hover { color: var(--yellow); }
        footer .tagline { color: var(--yellow); font-style: italic; font-weight: 700; margin-top: 12px; font-size: 14px; }
        footer .socials { display: flex; gap: 10px; margin-top: 14px; }
        footer .socials a { width: 34px; height: 34px; border-radius: 50%; background: rgba(255,255,255,.1); display: grid; place-items: center; font-size: 12px; font-weight: 800; color: #fff; }
        footer .bottom { border-top: 1px solid rgba(255,255,255,.12); padding: 16px 0; font-size: 13px; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px; }

        /* Bike / parts pages */
        .page-head { padding: 36px 0 6px; }
        .page-head h1 { font-size: 34px; font-weight: 900; }
        .crumbs { font-size: 14px; color: var(--muted); margin-bottom: 10px; }
        .crumbs a:hover { color: var(--red); }
        .filters { background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 14px; display: flex; gap: 10px; flex-wrap: wrap; align-items: center; margin-bottom: 22px; }
        .filters input, .filters select { border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px 12px; font-size: 14px; background: #fff; min-width: 200px; }
        .filters .btn { padding: 10px 18px; font-size: 14px; }
        .pagination { margin-top: 26px; }
        .make-title { font-size: 20px; font-weight: 900; margin: 30px 0 14px; }
        .make-title:first-child { margin-top: 0; }
        .card { background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 22px; display: flex; flex-direction: column; gap: 8px; }
        a.card:hover { box-shadow: 0 8px 24px rgba(15,23,42,.08); }
        .pill { display: inline-block; font-size: 12px; font-weight: 700; padding: 3px 9px; border-radius: 999px; background: #f1f5f9; color: #334155; width: fit-content; }
        .card .meta { margin-top: auto; display: flex; justify-content: space-between; font-size: 13px; color: var(--muted); padding-top: 10px; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; }

        @media (max-width: 1100px) {
            .cat-grid { grid-template-columns: repeat(4, 1fr); }
            .product-grid { grid-template-columns: repeat(3, 1fr); }
            .featured { grid-template-columns: 1fr; }
            .split, .promo-row, .contact { grid-template-columns: 1fr; }
            nav.menu { display: none; }
            footer .cols { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 760px) {
            .hero .container { grid-template-columns: 1fr; padding-bottom: 70px; }
            .hero-art { display: none; }
            .search-bar { grid-template-columns: 1fr; }
            .product-grid, .grid-3, .grid-4, .brand-grid { grid-template-columns: repeat(2, 1fr); }
            .cat-grid { grid-template-columns: repeat(2, 1fr); }
            .why-items { grid-template-columns: repeat(2, 1fr); }
            .topbar .tagline { display: none; }
            .header-actions .login span { display: none; }
            footer .cols { grid-template-columns: 1fr; }
            .filters input, .filters select { min-width: 0; width: 100%; }
        }
        /* Mobile menu + language switch */
        .lang-switch { display: inline-flex; align-items: center; gap: 6px; padding: 7px 12px; border: 1px solid var(--line); border-radius: 999px; font-size: 14px; font-weight: 700; color: var(--navy); white-space: nowrap; }
        .lang-switch:hover { border-color: var(--red); color: var(--red); }
        .menu-toggle { display: none; width: 40px; height: 40px; border: 1px solid var(--line); border-radius: 10px; background: #fff; cursor: pointer; place-items: center; color: var(--ink); }
        .mobile-menu { display: none; border-top: 1px solid var(--line); background: #fff; }
        .mobile-menu.open { display: block; }
        .mobile-menu a { display: block; padding: 13px 4%; font-weight: 600; border-bottom: 1px solid #f1f5f9; }
        .mobile-menu a:hover, .mobile-menu a.active { color: var(--red); }
        .mobile-menu .lang-row { padding: 14px 4%; }
        @media (max-width: 1100px) {
            nav.menu { display: none; }
            .menu-toggle { display: grid; }
        }
        /* Urdu: Nastaliq script needs taller lines; numbers and Latin stay as they are */
        html[lang="ur"] body { font-family: "Noto Nastaliq Urdu", "Jameel Noori Nastaleeq", serif; line-height: 2.1; }
        html[lang="ur"] .title, html[lang="ur"] .hero h1, html[lang="ur"] .page-head h1 { line-height: 1.7; }
        html[dir="rtl"] .toast { right: auto; left: 20px; }
        html[dir="rtl"] .toast.ok { border-left: 0; border-right: 5px solid #22c55e; }
        html[dir="rtl"] .toast.err { border-left: 0; border-right: 5px solid var(--red); }
        html[dir="rtl"] .mobile-menu a { text-align: right; }
        @media (max-width: 760px) {
            .topbar .info span:nth-child(n+2) { display: none; }
            header.site .container { height: 64px; }
            .header-actions .login span { display: none; }
            .lang-switch .lang-long { display: none; }
        }
        @media (max-width: 480px) {
            .header-actions .icon-btn { display: none; }
            .header-actions { gap: 8px; }
            .lang-switch { padding: 6px 10px; font-size: 13px; }
            .logo-text strong { font-size: 18px; }
            .logo-text span { display: none; }
        }
    </style>
</head>
<body>
    @php
        $whatsapp = 'https://wa.me/'.$site['whatsapp'];
        $social = array_filter($site['social']);
    @endphp

    <div class="topbar">
        <div class="container">
            <div class="info">
                <span>📍 {{ $site['address'] }}</span>
                <span>📞 {{ $site['phone'] }}</span>
                <span>✉️ {{ $site['email'] }}</span>
            </div>
            <div class="tagline">{{ $site['tagline'] }}</div>
        </div>
    </div>

    <header class="site">
        <div class="container">
            <a href="{{ route('store.home') }}" class="logo" aria-label="{{ $site['name'] }}">
                @if ($site['logo'])
                    <img src="{{ $site['logo'] }}" alt="{{ $site['name'] }}" class="site-logo">
                @else
                    <span class="logo-mark">{{ $site['name'] }}</span>
                    <span class="logo-text">
                        <strong>{{ $site['name'] }}</strong>
                        <span>{{ $site['full_name'] }}</span>
                    </span>
                @endif
            </a>

            <nav class="menu">
                <a href="{{ route('store.home') }}" class="{{ request()->routeIs('store.home') ? 'active' : '' }}">{{ __('store.nav.home') }}</a>
                <a href="{{ route('store.parts') }}" class="{{ request()->routeIs('store.parts') ? 'active' : '' }}">{{ __('store.nav.shop') }}</a>
                <a href="{{ route('store.home') }}#categories">{{ __('store.nav.categories') }}</a>
                <a href="{{ route('store.bikes') }}" class="{{ request()->routeIs('store.bike*') ? 'active' : '' }}">{{ __('store.nav.brands') }}</a>
                <a href="{{ route('store.home') }}#why">{{ __('store.nav.about') }}</a>
                <a href="{{ route('store.home') }}#contact">{{ __('store.nav.contact') }}</a>
                <a href="{{ route('store.home') }}#contact">{{ __('store.nav.faq') }}</a>
            </nav>

            <div class="header-actions">
                <a href="{{ route('store.parts') }}" class="icon-btn" aria-label="{{ __('store.header.search') }}">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
                </a>
                @auth
                    @if (auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="login"><span>{{ __('store.header.admin') }}</span></a>
                    @else
                        <a href="{{ route('dashboard') }}" class="login"><span>{{ __('store.header.account') }}</span></a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="login">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                        <span>{{ __('store.header.login') }}</span>
                    </a>
                @endauth
                <a href="{{ route('cart.index') }}" class="cart-link" aria-label="{{ __('store.header.cart') }}">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.6 12.2a2 2 0 002 1.6h8.8a2 2 0 002-1.6L22 7H6"/></svg>
                    <span id="cart-count" class="cart-badge" data-count="{{ $cartCount }}">{{ $cartCount }}</span>
                </a>
                <a href="{{ route('locale.switch', $otherLocale) }}" class="lang-switch" hreflang="{{ $otherLocale }}" aria-label="{{ __('store.header.language') }}">
                    <span>{{ __('store.lang.'.$otherLocale) }}</span>
                </a>
                <button type="button" class="menu-toggle" id="menu-toggle" aria-controls="mobile-menu" aria-expanded="false" aria-label="{{ __('store.header.menu') }}">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
            </div>
        </div>

        <nav class="mobile-menu" id="mobile-menu" aria-label="Mobile">
            <a href="{{ route('store.home') }}">{{ __('store.nav.home') }}</a>
            <a href="{{ route('store.parts') }}">{{ __('store.nav.shop') }}</a>
            <a href="{{ route('store.home') }}#categories">{{ __('store.nav.categories') }}</a>
            <a href="{{ route('store.bikes') }}">{{ __('store.nav.brands') }}</a>
            <a href="{{ route('store.home') }}#why">{{ __('store.nav.about') }}</a>
            <a href="{{ route('store.home') }}#contact">{{ __('store.nav.contact') }}</a>
            <a href="{{ route('store.home') }}#contact">{{ __('store.nav.faq') }}</a>
            @guest
                <a href="{{ route('login') }}">{{ __('store.header.login') }}</a>
            @endguest
            <div class="lang-row">
                <a href="{{ route('locale.switch', $otherLocale) }}" class="lang-switch" style="border-bottom:0;padding:8px 14px">{{ __('store.lang.'.$otherLocale) }}</a>
            </div>
        </nav>
    </header>

    <div id="toast" class="toast" role="status" aria-live="polite"></div>

    <main>
        @yield('content')
    </main>

    <footer id="footer">
        <div class="container cols">
            <div>
                <a href="{{ route('store.home') }}" class="logo">
                    @if ($site['logo'])
                        <img src="{{ $site['logo'] }}" alt="{{ $site['name'] }}" class="site-logo">
                    @else
                        <span class="logo-mark">{{ $site['name'] }}</span>
                        <span class="logo-text">
                            <strong style="font-size:24px">{{ $site['name'] }}</strong>
                            <span style="color:#fff">{{ $site['full_name'] }}</span>
                        </span>
                    @endif
                </a>
                <p class="tagline">{{ $site['tagline'] }}</p>
                @if ($social)
                    <div class="socials">
                        @foreach ($social as $network => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}">{{ strtoupper(substr($network, 0, 2)) }}</a>
                        @endforeach
                    </div>
                @endif
            </div>
            <div>
                <h4>{{ __('store.footer.quick_links') }}</h4>
                <ul>
                    <li><a href="{{ route('store.home') }}">{{ __('store.nav.home') }}</a></li>
                    <li><a href="{{ route('store.parts') }}">{{ __('store.nav.shop') }}</a></li>
                    <li><a href="{{ route('store.home') }}#categories">{{ __('store.nav.categories') }}</a></li>
                    <li><a href="{{ route('store.bikes') }}">{{ __('store.nav.brands') }}</a></li>
                    <li><a href="{{ route('store.home') }}#why">{{ __('store.nav.about') }}</a></li>
                </ul>
            </div>
            <div>
                <h4>{{ __('store.footer.customer_care') }}</h4>
                <ul>
                    <li><a href="{{ route('store.home') }}#contact">{{ __('store.nav.contact') }}</a></li>
                    <li><a href="{{ route('store.home') }}#contact">{{ __('store.nav.faq') }}</a></li>
                    <li><a href="{{ $whatsapp }}" target="_blank" rel="noopener">{{ __('store.footer.whatsapp_support') }}</a></li>
                </ul>
            </div>
            <div>
                <h4>{{ __('store.footer.get_in_touch') }}</h4>
                <ul>
                    <li>{{ $site['address'] }}</li>
                    <li>{{ $site['phone'] }}</li>
                    <li>{{ $site['email'] }}</li>
                    <li>{{ $site['hours'] }}</li>
                </ul>
            </div>
        </div>
        <div class="container bottom">
            <span>{{ __('store.footer.copyright', ['year' => date('Y'), 'name' => $site['name'], 'full_name' => $site['full_name']]) }}</span>
        </div>
    </footer>
<script>
window.RPM_I18N = @json(__('store.js'));
(function () {
    var badge = document.getElementById('cart-count');
    var toast = document.getElementById('toast');
    var timer = null;

    function setCount(n) {
        badge.textContent = n;
        badge.style.display = n > 0 ? 'inline-flex' : 'none';
    }

    function notify(message, type) {
        toast.textContent = message;
        toast.className = 'toast show ' + (type || '');
        clearTimeout(timer);
        timer = setTimeout(function () { toast.className = 'toast'; }, 2800);
    }

    // Add to Cart, cart quantity and remove forms post in the background.
    // The cart page listens for 'cart:updated' to change its rows in place.
    document.addEventListener('submit', function (event) {
        var form = event.target.closest('form.js-add-to-cart, form.js-cart-update, form.js-cart-remove');
        if (!form) return;
        event.preventDefault();

        // Use the clicked button's value (e.g. the + / - stepper value).
        var body = new FormData(form);
        var submitter = event.submitter;
        if (submitter && submitter.name) body.set(submitter.name, submitter.value);

        form.classList.add('is-busy');

        fetch(form.action, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: body
        })
        .then(function (res) {
            return res.json().catch(function () { return {}; }).then(function (data) {
                if (typeof data.count === 'number') setCount(data.count);
                if (res.ok) {
                    notify(data.message, 'ok');
                    document.dispatchEvent(new CustomEvent('cart:updated', { detail: { data: data, form: form } }));
                } else {
                    notify(data.message || RPM_I18N.update_failed, 'err');
                }
            });
        })
        .catch(function () { notify(RPM_I18N.network, 'err'); })
        .finally(function () { form.classList.remove('is-busy'); });
    });

    // Mobile menu
    var menuBtn = document.getElementById('menu-toggle');
    var mobileMenu = document.getElementById('mobile-menu');
    menuBtn.addEventListener('click', function () {
        var open = mobileMenu.classList.toggle('open');
        menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    setCount(parseInt(badge.dataset.count || '0', 10));
})();
</script>
</body>
</html>
