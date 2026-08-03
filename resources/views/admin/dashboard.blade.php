@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')
    <h3 class="mb-4">Dashboard</h3>

    <!-- Core Stats -->
    <div class="row mb-3">
        <div class="col-md-3 mb-3">
            <div class="stat-card stat-orange">
                <i class="bi bi-cash-stack"></i>
                <h4>৳{{ number_format($totalSales, 2) }}</h4>
                <p>Total Sales</p>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card stat-blue">
                <i class="bi bi-receipt"></i>
                <h4>{{ $totalOrders }}</h4>
                <p>Total Orders</p>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card stat-teal">
                <i class="bi bi-people"></i>
                <h4>{{ $totalCustomers }}</h4>
                <p>Customers</p>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card stat-purple">
                <i class="bi bi-box-seam"></i>
                <h4>{{ $totalProducts }}</h4>
                <p>Products</p>
            </div>
        </div>
    </div>

    <!-- This Month Stats -->
    <div class="row mb-3">
        <div class="col-md-3 mb-3">
            <div class="mini-stat-card p-3">
                <p class="text-muted mb-1 small">This Month Sales</p>
                <h5 class="mb-1">৳{{ number_format($thisMonthSales, 2) }}</h5>
                <small class="{{ $salesGrowth >= 0 ? 'text-success' : 'text-danger' }}">
                    <i class="bi bi-arrow-{{ $salesGrowth >= 0 ? 'up' : 'down' }}"></i>
                    {{ number_format(abs($salesGrowth), 1) }}% vs last month
                </small>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="mini-stat-card border-blue p-3">
                <p class="text-muted mb-1 small">This Month Orders</p>
                <h5 class="mb-0">{{ $thisMonthOrders }}</h5>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="mini-stat-card border-teal p-3">
                <p class="text-muted mb-1 small">New Customers</p>
                <h5 class="mb-0">{{ $newCustomersThisMonth }}</h5>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="mini-stat-card border-purple p-3">
                <p class="text-muted mb-1 small">Avg. Order Value</p>
                <h5 class="mb-0">৳{{ number_format($avgOrderValue, 2) }}</h5>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    <div class="row mb-4">
        <div class="col-md-3 mb-2">
            <div class="stat-card stat-indigo py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-clock-history"></i> Pending Orders</span>
                    <h4 class="mb-0">{{ $pendingOrders }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-2">
            <div class="stat-card stat-amber py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-exclamation-triangle"></i> Low Stock</span>
                    <h4 class="mb-0">{{ $lowStockProducts }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-2">
            <div class="stat-card stat-pink py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-x-circle"></i> Out of Stock</span>
                    <h4 class="mb-0">{{ $outOfStockProducts->count() }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-2">
            <a href="{{ route('admin.subscribers.index') }}" class="text-decoration-none">
                <div class="stat-card stat-green py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-envelope-paper"></i> Subscribers</span>
                        <h4 class="mb-0">{{ $totalSubscribers }}</h4>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-7 mb-4">
            <div class="card p-4">
                <h5>Sales (Last 7 Days)</h5>
                <canvas id="salesChart" height="90"></canvas>
            </div>
        </div>
        <div class="col-md-5 mb-4">
            <div class="card p-4">
                <h5>Order Status Breakdown</h5>
                <canvas id="statusChart" height="90"></canvas>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-7 mb-4">
            <div class="card p-4">
                <h5>Recent Orders</h5>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentOrders as $order)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a></td>
                                <td>{{ $order->user->name }}</td>
                                <td>৳{{ number_format($order->total, 2) }}</td>
                                <td><span class="badge bg-secondary">{{ ucfirst($order->status) }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">No orders yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary">View All Orders</a>
            </div>
        </div>

        <div class="col-md-5 mb-4">
            <div class="card p-4">
                <h5>Top Selling Products</h5>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Sold</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($topProducts as $product)
                            <tr>
                                <td>{{ Str::limit($product->name, 25) }}</td>
                                <td>{{ $product->total_sold ?? 0 }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center">No sales data yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if ($outOfStockProducts->count() > 0)
        <div class="card p-4 mb-4 border-danger">
            <h5 class="text-danger">⚠️ Out of Stock Products</h5>
            <ul class="mb-0">
                @foreach ($outOfStockProducts as $product)
                    <li><a href="{{ route('admin.products.edit', $product) }}">{{ $product->name }}</a></li>
                @endforeach
            </ul>
        </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Sales Line Chart
        const salesData = @json($salesChart);
        new Chart(document.getElementById('salesChart'), {
            type: 'line',
            data: {
                labels: salesData.map(d => d.date),
                datasets: [{
                    label: 'Sales (৳)',
                    data: salesData.map(d => parseFloat(d.total)),
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13,110,253,0.1)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Order Status Pie Chart
        const statusData = @json($statusBreakdown);
        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: Object.keys(statusData),
                datasets: [{
                    data: Object.values(statusData),
                    backgroundColor: ['#6c757d', '#0dcaf0', '#0d6efd', '#198754', '#dc3545']
                }]
            },
            options: {
                responsive: true
            }
        });
    </script>
@endsection
