<?php

namespace App\Http\Controllers;

use App\Models\{AuditLog, Expense, StockOut};
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    public function index(Request $r)
    {
        $weekStart = Carbon::now()->startOfWeek(Carbon::SUNDAY);
        $weekEnd = Carbon::now()->endOfWeek(Carbon::SATURDAY);

        [$fromDate, $toDate] = $this->resolveRange($r, $weekStart, $weekEnd);
        $from = $fromDate->toDateString();
        $to = $toDate->toDateString();

        $sales = (float) StockOut::whereDate('transaction_date', '>=', $from)->whereDate('transaction_date', '<=', $to)->sum('total_sales');
        $cost = (float) StockOut::whereDate('transaction_date', '>=', $from)->whereDate('transaction_date', '<=', $to)->sum('total_cost');
        $gross = (float) StockOut::whereDate('transaction_date', '>=', $from)->whereDate('transaction_date', '<=', $to)->sum('gross_profit');
        $expenses = (float) Expense::whereDate('expense_date', '>=', $from)->whereDate('expense_date', '<=', $to)->sum('amount');
        $salesCount = StockOut::whereDate('transaction_date', '>=', $from)->whereDate('transaction_date', '<=', $to)->count();
        $margin = $sales > 0 ? round(($gross / $sales) * 100, 2) : 0;

        // Build daily profit bars for the selected range (up to last 14 days of the range for clean bar layout)
        $chartStart = $fromDate->copy();
        if ($chartStart->diffInDays($toDate) > 13) {
            $chartStart = $toDate->copy()->subDays(13);
        }

        $dailyRows = StockOut::whereDate('transaction_date', '>=', $chartStart->toDateString())
            ->whereDate('transaction_date', '<=', $to)
            ->selectRaw('DATE(transaction_date) as day, SUM(gross_profit) as profit')
            ->groupBy('day')
            ->pluck('profit', 'day');

        $dailyProfit = [];
        $daysCount = $chartStart->diffInDays($toDate) + 1;
        for ($i = 0; $i < $daysCount; $i++) {
            $d = $chartStart->copy()->addDays($i);
            $key = $d->toDateString();
            $dailyProfit[] = [
                'label' => $daysCount <= 7 ? $d->format('D') : $d->format('M j'),
                'amount' => (float) ($dailyRows[$key] ?? 0),
                'isToday' => $d->isToday(),
            ];
        }

        $weeklyHistory = [];
        for ($w = 0; $w < 4; $w++) {
            $ws = $weekStart->copy()->subWeeks($w);
            $we = $ws->copy()->endOfWeek(Carbon::SATURDAY);
            $wSales = (float) StockOut::whereDate('transaction_date', '>=', $ws->toDateString())->whereDate('transaction_date', '<=', $we->toDateString())->sum('total_sales');
            $wCost = (float) StockOut::whereDate('transaction_date', '>=', $ws->toDateString())->whereDate('transaction_date', '<=', $we->toDateString())->sum('total_cost');
            $wGross = (float) StockOut::whereDate('transaction_date', '>=', $ws->toDateString())->whereDate('transaction_date', '<=', $we->toDateString())->sum('gross_profit');
            $weeklyHistory[] = [
                'label' => $ws->format('j') . '–' . $we->format('j M Y'),
                'sales' => $wSales,
                'cost' => $wCost,
                'gross' => $wGross,
                'isCurrent' => $w === 0,
            ];
        }

        $sampleSale = StockOut::with('items.product')
            ->whereDate('transaction_date', '>=', $from)
            ->whereDate('transaction_date', '<=', $to)
            ->latest('id')
            ->first();

        $isThisWeek = $from === $weekStart->toDateString() && $to === $weekEnd->toDateString();
        $periodLabel = $fromDate->format('j M Y') . ' – ' . $toDate->format('j M Y');

        return view('reports.index', [
            'from' => $from,
            'to' => $to,
            'sales' => $sales,
            'cost' => $cost,
            'gross' => $gross,
            'expenses' => $expenses,
            'net' => $gross - $expenses,
            'salesCount' => $salesCount,
            'margin' => $margin,
            'dailyProfit' => $dailyProfit,
            'periodLabel' => $periodLabel,
            'isThisWeek' => $isThisWeek,
            'weeklyHistory' => $weeklyHistory,
            'sampleSale' => $sampleSale,
            'transactions' => StockOut::whereDate('transaction_date', '>=', $from)
                ->whereDate('transaction_date', '<=', $to)
                ->orderByDesc('transaction_date')
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    public function export(Request $r)
    {
        $weekStart = Carbon::now()->startOfWeek(Carbon::SUNDAY);
        $weekEnd = Carbon::now()->endOfWeek(Carbon::SATURDAY);
        [$fromDate, $toDate] = $this->resolveRange($r, $weekStart, $weekEnd);
        $from = $fromDate->toDateString();
        $to = $toDate->toDateString();

        $transactions = StockOut::whereDate('transaction_date', '>=', $from)
            ->whereDate('transaction_date', '<=', $to)
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get();

        $sales = (float) $transactions->sum('total_sales');
        $cost = (float) $transactions->sum('total_cost');
        $gross = (float) $transactions->sum('gross_profit');
        $expenses = (float) Expense::whereDate('expense_date', '>=', $from)->whereDate('expense_date', '<=', $to)->sum('amount');
        $net = $gross - $expenses;
        $margin = $sales > 0 ? round(($gross / $sales) * 100, 2) : 0;

        AuditLog::record('Reports', 'Exported report', "Exported profit report Excel ({$from} to {$to})");

        $filename = "bernice-profit-report-{$from}-to-{ $to }";
        $filename = "bernice-profit-report-{$from}-to-{$to}.xls";

        return response()->streamDownload(function () use ($from, $to, $sales, $cost, $gross, $expenses, $net, $margin, $transactions) {
            echo '<html><head><meta charset="UTF-8"></head><body>';
            echo '<h2>BERNICE Construction and Supplies Trading - Profit Report</h2>';
            echo '<p><strong>Period:</strong> ' . e($from) . ' to ' . e($to) . '</p>';
            echo '<table border="1" cellpadding="6" cellspacing="0" style="border-collapse:collapse;margin-bottom:16px;">';
            echo '<tr><th align="left">Total Sales</th><td align="right">' . number_format($sales, 2) . '</td></tr>';
            echo '<tr><th align="left">Cost of Goods Sold</th><td align="right">' . number_format($cost, 2) . '</td></tr>';
            echo '<tr><th align="left">Gross Profit</th><td align="right">' . number_format($gross, 2) . '</td></tr>';
            echo '<tr><th align="left">Gross Margin (%)</th><td align="right">' . number_format($margin, 2) . '%</td></tr>';
            echo '<tr><th align="left">Operating Expenses</th><td align="right">' . number_format($expenses, 2) . '</td></tr>';
            echo '<tr><th align="left">Net Profit</th><td align="right">' . number_format($net, 2) . '</td></tr>';
            echo '</table>';

            echo '<table border="1" cellpadding="6" cellspacing="0" style="border-collapse:collapse;">';
            echo '<thead><tr style="background:#0d7a66;color:#ffffff;"><th>Date</th><th>Reference No</th><th>Notes</th><th>Sales</th><th>Cost</th><th>Gross Profit</th></tr></thead><tbody>';
            foreach ($transactions as $t) {
                echo '<tr>';
                echo '<td>' . e($t->transaction_date->format('Y-m-d')) . '</td>';
                echo '<td>' . e($t->reference_no) . '</td>';
                echo '<td>' . e($t->notes ?? '') . '</td>';
                echo '<td align="right">' . number_format((float) $t->total_sales, 2) . '</td>';
                echo '<td align="right">' . number_format((float) $t->total_cost, 2) . '</td>';
                echo '<td align="right">' . number_format((float) $t->gross_profit, 2) . '</td>';
                echo '</tr>';
            }
            echo '</tbody></table></body></html>';
        }, $filename, ['Content-Type' => 'application/vnd.ms-excel; charset=UTF-8']);
    }

    private function resolveRange(Request $r, Carbon $defaultStart, Carbon $defaultEnd): array
    {
        try {
            $from = $r->filled('from') ? Carbon::parse($r->input('from'))->startOfDay() : $defaultStart->copy();
        } catch (\Throwable) {
            $from = $defaultStart->copy();
        }

        try {
            $to = $r->filled('to') ? Carbon::parse($r->input('to'))->startOfDay() : $defaultEnd->copy();
        } catch (\Throwable) {
            $to = $defaultEnd->copy();
        }

        if ($from->gt($to)) {
            return [$to, $from];
        }

        return [$from, $to];
    }
}
