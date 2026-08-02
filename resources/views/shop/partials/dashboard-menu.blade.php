<div class="card p-3">
    <ul class="nav flex-column">
        <li class="nav-item mb-2">
            <a href="{{ route('dashboard') }}"
                class="nav-link {{ request()->routeIs('dashboard') ? 'fw-bold text-primary' : 'text-dark' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="{{ route('orders.my') }}"
                class="nav-link {{ request()->routeIs('orders.*') ? 'fw-bold text-primary' : 'text-dark' }}">
                <i class="bi bi-bag"></i> My Orders
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="{{ route('wishlist.index') }}"
                class="nav-link {{ request()->routeIs('wishlist.*') ? 'fw-bold text-primary' : 'text-dark' }}">
                <i class="bi bi-heart"></i> Wishlist
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="{{ route('addresses.index') }}"
                class="nav-link {{ request()->routeIs('addresses.*') ? 'fw-bold text-primary' : 'text-dark' }}">
                <i class="bi bi-geo-alt"></i> Addresses
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="{{ route('profile.edit') }}"
                class="nav-link {{ request()->routeIs('profile.*') ? 'fw-bold text-primary' : 'text-dark' }}">
                <i class="bi bi-person"></i> Profile Settings
            </a>
        </li>
    </ul>
</div>
