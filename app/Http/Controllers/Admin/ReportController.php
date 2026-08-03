<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function profit(Request $request)
    {
        $period = $request->get('period', 'monthly');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        if (!$startDate || !$endDate) {
            $endDate = now()->format('Y-m-d');
            $startDate = match ($period) {
                'daily' => now()->subDays(13)->format('Y-m-d'),
                'weekly' => now()->subWeeks(11)->format('Y-m-d'),
                'monthly' => now()->subMonths(11)->format('Y-m-d'),
                'yearly' => now()->subYears(4)->format('Y-m-d'),
                default => now()->subMonths(11)->format('Y-m-d'),
            };
        }

        $dateFormat = match ($period) {
            'daily' => '%Y-%m-%d',
            'weekly' => '%x-W%v',
            'monthly' => '%Y-%m',
            'yearly' => '%Y',
            default => '%Y-%m',
        };

        // Revenue: paid order total
        $revenueData = Order::where('payment_status', 'paid')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->select(DB::raw("DATE_FORMAT(created_at, '{$dateFormat}') as period_label"), DB::raw('SUM(total) as total'))
            ->groupBy('period_label')
            ->pluck('total', 'period_label');

        // Cost of Goods Sold: order_items theke (paid order gulor)
        $cogsData = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.payment_status', 'paid')
            ->whereDate('orders.created_at', '>=', $startDate)
            ->whereDate('orders.created_at', '<=', $endDate)
            ->select(DB::raw("DATE_FORMAT(orders.created_at, '{$dateFormat}') as period_label"), DB::raw('SUM(order_items.cost_price * order_items.quantity) as total'))
            ->groupBy('period_label')
            ->pluck('total', 'period_label');

        // Operating Expense: expense table
        $expenseData = Expense::whereDate('expense_date', '>=', $startDate)
            ->whereDate('expense_date', '<=', $endDate)
            ->select(DB::raw("DATE_FORMAT(expense_date, '{$dateFormat}') as period_label"), DB::raw('SUM(amount) as total'))
            ->groupBy('period_label')
            ->pluck('total', 'period_label');

        $allLabels = $revenueData->keys()->merge($cogsData->keys())->merge($expenseData->keys())->unique()->sort()->values();

        $chartData = $allLabels->map(function ($label) use ($revenueData, $cogsData, $expenseData) {
            $revenue = (float) ($revenueData[$label] ?? 0);
            $cogs = (float) ($cogsData[$label] ?? 0);
            $expense = (float) ($expenseData[$label] ?? 0);
            $grossProfit = $revenue - $cogs;
            $netProfit = $grossProfit - $expense;

            return [
                'label' => $label,
                'revenue' => $revenue,
                'cogs' => $cogs,
                'gross_profit' => $grossProfit,
                'expense' => $expense,
                'net_profit' => $netProfit,
            ];
        });

        $totalRevenue = $revenueData->sum();
        $totalCogs = $cogsData->sum();
        $totalGrossProfit = $totalRevenue - $totalCogs;
        $totalExpense = $expenseData->sum();
        $totalNetProfit = $totalGrossProfit - $totalExpense;

        $expenseByCategory = Expense::whereDate('expense_date', '>=', $startDate)
            ->whereDate('expense_date', '<=', $endDate)
            ->select('category', DB::raw('SUM(amount) as total'))
            ->groupBy('category')
            ->pluck('total', 'category');

        return view('admin.reports.profit', compact(
            'period',
            'startDate',
            'endDate',
            'chartData',
            'totalRevenue',
            'totalCogs',
            'totalGrossProfit',
            'totalExpense',
            'totalNetProfit',
            'expenseByCategory'
        ));
    }
}
