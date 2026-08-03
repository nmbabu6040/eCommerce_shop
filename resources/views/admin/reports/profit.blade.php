@extends('admin.layouts.app')
@section('title', 'Profit Report')

@section('content')
    <h3 class="mb-4">Income, Expense & Profit Report</h3>

    <form method="GET" class="d-flex gap-2 mb-4 flex-wrap align-items-end">
        <div>
            <label class="form-label small mb-1">Period</label>
            <select name="period" class="form-control" onchange="this.form.submit()">
                <option value="daily" {{ $period == 'daily' ? 'selected' : '' }}>Daily</option>
                <option value="weekly" {{ $period == 'weekly' ? 'selected' : '' }}>Weekly</option>
                <option value="monthly" {{ $period == 'monthly' ? 'selected' : '' }}>Monthly</option>
                <option value="yearly" {{ $period == 'yearly' ? 'selected' : '' }}>Yearly</option>
            </select>
        </div>
        <div>
            <label class="form-label small mb-1">Start Date</label>
            <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
        </div>
        <div>
            <label class="form-label small mb-1">End Date</label>
            <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
        </div>
        <button class="btn btn-primary">Apply</button>
    </form>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="stat-card stat-blue">
                <i class="bi bi-cash-stack"></i>
                <h4>৳{{ number_format($totalRevenue, 2) }}</h4>
                <p>Revenue (Sales)</p>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card stat-amber">
                <i class="bi bi-box-seam"></i>
                <h4>৳{{ number_format($totalCogs, 2) }}</h4>
                <p>Cost of Goods Sold</p>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card stat-teal">
                <i class="bi bi-graph-up"></i>
                <h4>৳{{ number_format($totalGrossProfit, 2) }}</h4>
                <p>Gross Profit</p>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card {{ $totalNetProfit >= 0 ? 'stat-green' : 'stat-pink' }}">
                <i class="bi bi-graph-up-arrow"></i>
                <h4>৳{{ number_format($totalNetProfit, 2) }}</h4>
                <p>Net Profit</p>
            </div>
        </div>
    </div>

    <div class="alert alert-secondary small">
        <strong>Formula:</strong> Gross Profit = Revenue − Cost of Goods Sold &nbsp;|&nbsp; Net Profit = Gross Profit −
        Operating Expenses
    </div>

    <div class="row">
        <div class="col-md-8 mb-4">
            <div class="card p-4">
                <h5>Revenue vs COGS vs Expense vs Net Profit ({{ ucfirst($period) }})</h5>
                <canvas id="profitChart" height="100"></canvas>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card p-4">
                <h5>Expense by Category</h5>
                <canvas id="expenseCategoryChart" height="100"></canvas>
            </div>
        </div>
    </div>

    <div class="card p-4">
        <h5>Detailed Breakdown</h5>
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Period</th>
                    <th class="text-end">Revenue</th>
                    <th class="text-end">COGS</th>
                    <th class="text-end">Gross Profit</th>
                    <th class="text-end">Expense</th>
                    <th class="text-end">Net Profit</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($chartData as $row)
                    <tr>
                        <td>{{ $row['label'] }}</td>
                        <td class="text-end">৳{{ number_format($row['revenue'], 2) }}</td>
                        <td class="text-end text-warning">৳{{ number_format($row['cogs'], 2) }}</td>
                        <td class="text-end text-info">৳{{ number_format($row['gross_profit'], 2) }}</td>
                        <td class="text-end text-danger">৳{{ number_format($row['expense'], 2) }}</td>
                        <td class="text-end fw-bold {{ $row['net_profit'] >= 0 ? 'text-success' : 'text-danger' }}">
                            ৳{{ number_format($row['net_profit'], 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No data for this period.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const chartData = @json($chartData);

        new Chart(document.getElementById('profitChart'), {
            type: 'bar',
            data: {
                labels: chartData.map(d => d.label),
                datasets: [{
                        label: 'Revenue',
                        data: chartData.map(d => d.revenue),
                        backgroundColor: '#2563EB',
                    },
                    {
                        label: 'COGS',
                        data: chartData.map(d => d.cogs),
                        backgroundColor: '#D97706',
                    },
                    {
                        label: 'Expense',
                        data: chartData.map(d => d.expense),
                        backgroundColor: '#DB2777',
                    },
                    {
                        label: 'Net Profit',
                        type: 'line',
                        data: chartData.map(d => d.net_profit),
                        borderColor: '#2D6A4F',
                        backgroundColor: 'rgba(45,106,79,0.1)',
                        tension: 0.3,
                        fill: true,
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                }
            }
        });

        const expenseCategoryData = @json($expenseByCategory);
        new Chart(document.getElementById('expenseCategoryChart'), {
            type: 'doughnut',
            data: {
                labels: Object.keys(expenseCategoryData),
                datasets: [{
                    data: Object.values(expenseCategoryData),
                    backgroundColor: ['#DB2777', '#C1440E', '#2563EB', '#7C3AED', '#D97706', '#0D9488',
                        '#6B7280'
                    ]
                }]
            },
            options: {
                responsive: true
            }
        });
    </script>
@endsection
