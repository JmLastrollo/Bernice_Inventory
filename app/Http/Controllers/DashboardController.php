<?php

namespace App\Http\Controllers;

use App\Models\{Expense, Product, StockInItem, StockOut};
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $weekStart = Carbon::now()->startOfWeek(Carbon::SUNDAY);
        $weekEnd = Carbon::now()->endOfWeek(Carbon::SATURDAY);
        $from = $weekStart->toDateString();
        $to = $weekEnd->toDateString();

        $gross = (float) StockOut::whereBetween('transaction_date', [$from, $to])->sum('gross_profit');
        $expenses = (float) Expense::whereBetween('expense_date', [$from, $to])->sum('amount');
        $weeklySales = (float) StockOut::whereBetween('transaction_date', [$from, $to])->sum('total_sales');
        $weeklySalesCount = StockOut::whereBetween('transaction_date', [$from, $to])->count();

        $activeProducts = Product::where('is_active', true)->orderBy('name')->get();
        $latestCosts = StockInItem::select('product_id', 'unit_cost')
            ->latest('id')
            ->get()
            ->unique('product_id')
            ->pluck('unit_cost', 'product_id');

        $inventoryValue = $activeProducts->sum(function ($p) use ($latestCosts) {
            return (float) $p->quantity * (float) ($latestCosts[$p->id] ?? 0);
        });

        $dailyRows = StockOut::whereBetween('transaction_date', [$from, $to])
            ->selectRaw('DATE(transaction_date) as day, SUM(gross_profit) as profit')
            ->groupBy('day')
            ->pluck('profit', 'day');

        $dailyProfit = [];
        for ($i = 0; $i < 7; $i++) {
            $d = $weekStart->copy()->addDays($i);
            $key = $d->toDateString();
            $dailyProfit[] = [
                'label' => $d->format('D'),
                'amount' => (float) ($dailyRows[$key] ?? 0),
                'isToday' => $d->isToday(),
            ];
        }

        $q = trim((string) $request->query('q', ''));
        $previewQuery = Product::with('category')->where('is_active', true)->orderBy('name');
        if ($q !== '') {
            $previewQuery->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")->orWhere('sku', 'like', "%{$q}%");
            });
        }

        return view('dashboard', [
            'productCount' => $activeProducts->count(),
            'stockCount' => (float) $activeProducts->sum('quantity'),
            'inventoryValue' => $inventoryValue,
            'weeklySales' => $weeklySales,
            'weeklySalesCount' => $weeklySalesCount,
            'weeklyGross' => $gross,
            'weeklyExpenses' => $expenses,
            'weeklyNet' => $gross - $expenses,
            'lowStock' => Product::where('is_active', true)
                ->whereColumn('quantity', '<=', 'minimum_stock')
                ->orderBy('quantity')
                ->get(),
            'dailyProfit' => $dailyProfit,
            'weekLabel' => $weekStart->format('j') . '–' . $weekEnd->format('j M Y'),
            'previewProducts' => $previewQuery->take(5)->get(),
            'latestCosts' => $latestCosts,
            'searchQuery' => $q,
        ]);
    }
}
