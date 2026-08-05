<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 13px; color: #1A1A2E; }
        .header { display: table; width: 100%; margin-bottom: 20px; border-bottom: 3px solid #C1440E; padding-bottom: 15px; }
        .header-left { display: table-cell; width: 60%; vertical-align: top; }
        .header-right { display: table-cell; width: 40%; text-align: right; vertical-align: top; }
        .logo { height: 45px; margin-bottom: 5px; }
        .company-name { font-size: 20px; font-weight: bold; color: #C1440E; }
        .doc-title { font-size: 22px; font-weight: bold; text-transform: uppercase; color: #1A1A2E; }
        .doc-meta { font-size: 12px; color: #555; margin-top: 5px; }
        .section-title { font-size: 13px; font-weight: bold; text-transform: uppercase; color: #888; margin-bottom: 5px; border-bottom: 1px solid #eee; padding-bottom: 3px; }
        table.items { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.items th { background: #F5F6FA; text-align: left; padding: 8px; font-size: 11px; text-transform: uppercase; color: #666; }
        table.items td { padding: 8px; border-bottom: 1px solid #eee; }
        .text-end { text-align: right; }
        .total-box { width: 280px; margin-left: auto; margin-top: 15px; }
        .total-box table { width: 100%; }
        .total-box td { padding: 5px 0; }
        .grand-total { font-size: 16px; font-weight: bold; color: #C1440E; border-top: 2px solid #1A1A2E; padding-top: 8px; }
        .footer-note { margin-top: 40px; text-align: center; color: #888; font-size: 11px; border-top: 1px solid #eee; padding-top: 10px; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 3px; font-size: 11px; background: #2D6A4F; color: #fff; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            @if (\App\Models\Setting::get('header_logo'))
                <img src="{{ public_path('storage/' . \App\Models\Setting::get('header_logo')) }}" class="logo">
            @else
                <div class="company-name">{{ \App\Models\Setting::get('site_name', 'MyShop') }}</div>
            @endif
            <div class="doc-meta">
                {{ \App\Models\Setting::get('address', '') }}<br>
                {{ \App\Models\Setting::get('contact_phone', '') }} | {{ \App\Models\Setting::get('contact_email', '') }}
            </div>
        </div>
        <div class="header-right">
            <div class="doc-title">@yield('doc-title')</div>
            <div class="doc-meta">@yield('doc-meta')</div>
        </div>
    </div>

    @yield('body')

    <div class="footer-note">
        Generated on {{ now()->format('d M, Y h:i A') }} — {{ \App\Models\Setting::get('site_name', 'MyShop') }}
    </div>
</body>
</html>
