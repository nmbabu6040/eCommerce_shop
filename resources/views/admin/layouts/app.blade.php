<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title')</title>
    @if (\App\Models\Setting::get('favicon'))
        <link rel="icon" href="{{ asset('storage/' . \App\Models\Setting::get('favicon')) }}">
    @endif
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/admin-theme.css') }}">
</head>

<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark px-3">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('admin.dashboard') }}">
            @if (\App\Models\Setting::get('favicon'))
                <img src="{{ asset('storage/' . \App\Models\Setting::get('favicon')) }}" width="28" height="28"
                    class="rounded">
            @endif
            {{ \App\Models\Setting::get('site_name', 'MyShop') }} Admin
        </a>
        <div class="d-flex align-items-center">
            <span class="text-white me-3">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-outline-light">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 bg-white border-end vh-100 p-3">
                <ul class="nav flex-column">
                    <li class="nav-item mb-2">
                        <a href="{{ route('admin.dashboard') }}"
                            class="nav-link {{ request()->routeIs('admin.dashboard') ? 'fw-bold text-primary' : 'text-dark' }}">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="{{ route('admin.products.index') }}"
                            class="nav-link {{ request()->routeIs('admin.products.*') ? 'fw-bold text-primary' : 'text-dark' }}">
                            <i class="bi bi-box-seam"></i> Products
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="{{ route('admin.categories.index') }}"
                            class="nav-link {{ request()->routeIs('admin.categories.*') ? 'fw-bold text-primary' : 'text-dark' }}">
                            <i class="bi bi-tags"></i> Categories
                        </a>
                    </li>

                    <li class="nav-item mb-2">
                        <a href="{{ route('admin.orders.index') }}"
                            class="nav-link {{ request()->routeIs('admin.orders.*') ? 'fw-bold text-primary' : 'text-dark' }}">
                            <i class="bi bi-receipt"></i> Orders
                        </a>
                    </li>

                    <li class="nav-item mb-2">
                        <a href="{{ route('admin.tags.index') }}"
                            class="nav-link {{ request()->routeIs('admin.tags.*') ? 'fw-bold text-primary' : 'text-dark' }}">
                            <i class="bi bi-tag"></i> Tags
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="{{ route('admin.coupons.index') }}"
                            class="nav-link {{ request()->routeIs('admin.coupons.*') ? 'fw-bold text-primary' : 'text-dark' }}">
                            <i class="bi bi-ticket-perforated"></i> Coupons
                        </a>
                    </li>

                    <li class="nav-item mb-2">
                        <a href="{{ route('admin.brands.index') }}"
                            class="nav-link {{ request()->routeIs('admin.brands.*') ? 'fw-bold text-primary' : 'text-dark' }}">
                            <i class="bi bi-award"></i> Brands
                        </a>
                    </li>

                    <li class="nav-item mb-2">
                        <a href="{{ route('admin.customers.index') }}"
                            class="nav-link {{ request()->routeIs('admin.customers.*') ? 'fw-bold text-primary' : 'text-dark' }}">
                            <i class="bi bi-people"></i> Customers
                        </a>
                    </li>

                    <li class="nav-item mb-2">
                        <a href="{{ route('admin.settings.index') }}"
                            class="nav-link {{ request()->routeIs('admin.settings.*') ? 'fw-bold text-primary' : 'text-dark' }}">
                            <i class="bi bi-gear"></i> Settings
                        </a>
                    </li>
                </ul>
            </div>

            <div class="col-md-10 p-4">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>
</body>

</html>
