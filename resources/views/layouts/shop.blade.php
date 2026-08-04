<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', \App\Models\Setting::get('site_name', 'Shopora')) — {{ \App\Models\Setting::get('tagline', 'Online Shopping') }}</title>
    <meta name="description" content="@yield('meta_description', \App\Models\Setting::get('tagline', 'Shop the best products online.'))">
    <meta name="keywords" content="@yield('meta_keywords', 'online shop, ecommerce, buy online')">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph (Facebook/WhatsApp share preview) -->
    <meta property="og:title" content="@yield('og_title', \App\Models\Setting::get('site_name', 'MyShop'))">
    <meta property="og:description" content="@yield('meta_description', \App\Models\Setting::get('tagline', ''))">
    <meta property="og:image" content="@yield('og_image', \App\Models\Setting::get('header_logo') ? asset('storage/' . \App\Models\Setting::get('header_logo')) : '')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', \App\Models\Setting::get('site_name', 'MyShop'))">
    <meta name="twitter:description" content="@yield('meta_description', \App\Models\Setting::get('tagline', ''))">

    @if (\App\Models\Setting::get('favicon'))
        <link rel="icon" href="{{ asset('storage/' . \App\Models\Setting::get('favicon')) }}">
    @endif

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/shop-theme.css') }}">

    @yield('schema')
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark px-3">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                @if (\App\Models\Setting::get('header_logo'))
                    <img src="{{ asset('storage/' . \App\Models\Setting::get('header_logo')) }}" width="160">
                @else
                    {{ \App\Models\Setting::get('site_name', 'MyShop') }}
                @endif
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav me-auto ms-lg-3">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Shop</a></li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Categories
                        </a>
                        <ul class="dropdown-menu">
                            @foreach (\App\Models\Category::where('is_active', true)->get() as $cat)
                                <li><a class="dropdown-item"
                                        href="{{ route('products.index', ['category' => $cat->id]) }}">{{ $cat->name }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </li>

                    <li class="nav-item"><a class="nav-link" href="{{ route('compare.index') }}">Compare</a></li>

                    @auth
                        <li class="nav-item"><a class="nav-link" href="{{ route('wishlist.index') }}">Wishlist</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('orders.my') }}">Track Order</a></li>
                    @endauth
                </ul>

                <form action="{{ route('products.index') }}" method="GET" class="d-flex me-3 my-2 my-lg-0"
                    style="max-width: 320px;">
                    <input type="text" name="search" class="form-control form-control-sm"
                        placeholder="Search products..." value="{{ request('search') }}">
                    <button class="btn btn-sm btn-outline-light ms-1"><i class="bi bi-search"></i></button>
                </form>

                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-light btn-sm position-relative">
                        <i class="bi bi-cart"></i> Cart
                    </a>

                    @auth
                        <div class="dropdown">
                            <button class="btn btn-outline-light btn-sm dropdown-toggle" type="button"
                                data-bs-toggle="dropdown">
                                {{ auth()->user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li><a class="dropdown-item" href="{{ route('orders.my') }}">My Orders</a></li>
                                <li><a class="dropdown-item" href="{{ route('addresses.index') }}">Addresses</a></li>
                                <li><a class="dropdown-item" href="{{ route('wishlist.index') }}">Wishlist</a></li>
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile Settings</a></li>
                                @if (auth()->user()->role === 'admin')
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Admin Panel</a>
                                    </li>
                                @endif
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-light btn-sm">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>

    <!-- ===== Footer ===== -->
    <footer class="bg-dark text-white pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col-md-4 mb-4">
                    @php $footerLogo = \App\Models\Setting::get('footer_logo') ?: \App\Models\Setting::get('header_logo'); @endphp
                    @if ($footerLogo)
                        <img src="{{ asset('storage/' . $footerLogo) }}" width="160" class="mb-3">
                    @else
                        <h5>{{ \App\Models\Setting::get('site_name', 'Shopora') }}</h5>
                    @endif

                    @if (\App\Models\Setting::get('tagline'))
                        <p class="text-white-50 small mb-2">{{ \App\Models\Setting::get('tagline') }}</p>
                    @endif

                    @if (\App\Models\Setting::get('footer_about_text'))
                        <p class="text-white-50 small">{{ \App\Models\Setting::get('footer_about_text') }}</p>
                    @endif

                    <div class="d-flex gap-2 mt-3">
                        @if (\App\Models\Setting::get('facebook_url'))
                            <a href="{{ \App\Models\Setting::get('facebook_url') }}" target="_blank"
                                class="text-white"><i class="bi bi-facebook fs-5"></i></a>
                        @endif
                        @if (\App\Models\Setting::get('instagram_url'))
                            <a href="{{ \App\Models\Setting::get('instagram_url') }}" target="_blank"
                                class="text-white"><i class="bi bi-instagram fs-5"></i></a>
                        @endif
                        @if (\App\Models\Setting::get('twitter_url'))
                            <a href="{{ \App\Models\Setting::get('twitter_url') }}" target="_blank"
                                class="text-white"><i class="bi bi-twitter-x fs-5"></i></a>
                        @endif
                        @if (\App\Models\Setting::get('youtube_url'))
                            <a href="{{ \App\Models\Setting::get('youtube_url') }}" target="_blank"
                                class="text-white"><i class="bi bi-youtube fs-5"></i></a>
                        @endif
                        @if (\App\Models\Setting::get('linkedin_url'))
                            <a href="{{ \App\Models\Setting::get('linkedin_url') }}" target="_blank"
                                class="text-white"><i class="bi bi-linkedin fs-5"></i></a>
                        @endif
                        @if (\App\Models\Setting::get('whatsapp_number'))
                            <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number') }}" target="_blank"
                                class="text-white"><i class="bi bi-whatsapp fs-5"></i></a>
                        @endif
                    </div>
                </div>

                @php $footerLinks = \App\Models\FooterLink::orderBy('group')->orderBy('sort_order')->get()->groupBy('group'); @endphp
                @foreach ($footerLinks as $group => $links)
                    <div class="col-md-2 col-6 mb-4">
                        <h6 class="text-white text-uppercase small fw-bold mb-3">{{ $group }}</h6>
                        <ul class="list-unstyled">
                            @foreach ($links as $link)
                                <li class="mb-2"><a href="{{ $link->url }}"
                                        class="text-white-50 text-decoration-none small">{{ $link->title }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach

                <div class="col-md-3 col-6 mb-4">
                    <h6 class="text-white text-uppercase small fw-bold mb-3">Newsletter</h6>
                    <p class="text-white-50 small">Subscribe to get updates on new arrivals and offers.</p>

                    @if (session('success'))
                        <p class="text-success small">{{ session('success') }}</p>
                    @endif
                    @if (session('error'))
                        <p class="text-warning small">{{ session('error') }}</p>
                    @endif

                    <form action="{{ route('subscribe') }}" method="POST" class="d-flex gap-1">
                        @csrf
                        <input type="email" name="email" class="form-control form-control-sm"
                            placeholder="Your email" required>
                        <button class="btn btn-sm btn-primary">Join</button>
                    </form>
                </div>

                <div class="col-md-3 mb-4">
                    <h6 class="text-white text-uppercase small fw-bold mb-3">Contact</h6>
                    @if (\App\Models\Setting::get('contact_email'))
                        <p class="text-white-50 small mb-1"><i class="bi bi-envelope"></i>
                            {{ \App\Models\Setting::get('contact_email') }}</p>
                    @endif
                    @if (\App\Models\Setting::get('contact_phone'))
                        <p class="text-white-50 small mb-1"><i class="bi bi-telephone"></i>
                            {{ \App\Models\Setting::get('contact_phone') }}</p>
                    @endif
                    @if (\App\Models\Setting::get('address'))
                        <p class="text-white-50 small"><i class="bi bi-geo-alt"></i>
                            {{ \App\Models\Setting::get('address') }}</p>
                    @endif
                </div>
            </div>

            <hr class="border-secondary">

            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <p class="mb-0 text-white-50 small">&copy; {{ date('Y') }}
                    {{ \App\Models\Setting::get('site_name', 'MyShop') }}.
                    {{ \App\Models\Setting::get('footer_text', 'All rights reserved.') }}</p>
                @if (\App\Models\Setting::get('author_name'))
                    <p class="mb-0 text-white-50 small d-flex align-items-center gap-2">
                        @if (\App\Models\Setting::get('author_image'))
                            <img src="{{ asset('storage/' . \App\Models\Setting::get('author_image')) }}"
                                width="24" height="24" class="rounded-circle">
                        @endif
                        {{ \App\Models\Setting::get('author_name') }}
                    </p>
                @endif
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
