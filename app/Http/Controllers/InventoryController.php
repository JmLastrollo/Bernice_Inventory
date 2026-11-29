<?php

namespace App\Http\Controllers;

use App\Models\{AuditLog, Expense, Product, StockIn, StockInItem, StockOut, StockOutItem};
use App\Services\EmailAlertService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class InventoryController extends Controller
{
    protected function weeklyMovementStats(): array
    {
        $from = Carbon::now()->startOfWeek(Carbon::SUNDAY)->toDateString();
        $to = Carbon::now()->endOfWeek(Carbon::SATURDAY)->toDateString();

        $receivedUnits = (float) StockInItem::whereHas('stockIn', fn ($q) => $q->whereBetween('transaction_date', [$from, $to]))->sum('quantity');
        $receivedEntries = StockIn::whereBetween('transaction_date', [$from, $to])->count();

        $soldUnits = (float) StockOutItem::whereHas('stockOut', fn ($q) => $q->whereBetween('transaction_date', [$from, $to]))->sum('quantity');
        $soldEntries = StockOut::whereBetween('transaction_date', [$from, $to])->count();

        $salesTotal = (float) StockOut::whereBetween('transaction_date', [$from, $to])->sum('total_sales');
        $costTotal = (float) StockOut::whereBetween('transaction_date', [$from, $to])->sum('total_cost');

        return [
            'receivedUnits' => $receivedUnits,
            'receivedEntries' => $receivedEntries,
            'soldUnits' => $soldUnits,
            'soldEntries' => $soldEntries,
            'salesTotal' => $salesTotal,
            'costTotal' => $costTotal,
            'weekLabel' => Carbon::parse($from)->format('j') . '–' . Carbon::parse($to)->format('j M Y'),
        ];
    }

    public function stockInForm()
    {
        return view('inventory.stock-in', array_merge($this->weeklyMovementStats(), [
            'products' => Product::where('is_active', true)->orderBy('name')->get(),
            'transactions' => StockIn::with('items.product')->latest()->paginate(10),
        ]));
    }

    public function stockOutForm(Request $request)
    {
        $type = $request->query('type', 'all');

        $salesItems = StockOutItem::with(['stockOut', 'product'])
            ->latest('id')
            ->take(40)
            ->get()
            ->map(fn ($i) => [
                'type' => 'sale',
                'product' => $i->product?->name ?? 'Deleted product',
                'date' => $i->stockOut?->transaction_date,
                'created_at' => $i->stockOut?->created_at ?? $i->created_at,
                'qty' => -(float) $i->quantity,
                'amount' => (float) $i->subtotal_sales,
                'profit' => (float) $i->gross_profit,
                'ref' => $i->stockOut?->reference_no,
            ]);

        $inItems = StockInItem::with(['stockIn', 'product'])
            ->latest('id')
            ->take(40)
            ->get()
            ->map(fn ($i) => [
                'type' => 'in',
                'product' => $i->product?->name ?? 'Deleted product',
                'date' => $i->stockIn?->transaction_date,
                'created_at' => $i->stockIn?->created_at ?? $i->created_at,
                'qty' => (float) $i->quantity,
                'amount' => (float) $i->subtotal,
                'profit' => null,
                'ref' => $i->stockIn?->reference_no,
            ]);

        $movements = collect();
        if ($type === 'sale') {
            $movements = $salesItems;
        } elseif ($type === 'in') {
            $movements = $inItems;
        } else {
            $movements = $salesItems->concat($inItems);
        }

        $movements = $movements->sortByDesc(fn ($m) => optional($m['created_at'])->timestamp ?? 0)->take(20)->values();

        $latestCosts = StockInItem::select('product_id', 'unit_cost')
            ->latest('id')
            ->get()
            ->unique('product_id')
            ->pluck('unit_cost', 'product_id');

        return view('inventory.stock-out', array_merge($this->weeklyMovementStats(), [
            'products' => Product::where('is_active', true)->orderBy('name')->get(),
            'movements' => $movements,
            'filterType' => $type,
            'latestCosts' => $latestCosts,
        ]));
    }

    public function stockIn(Request $r)
    {
        $d = $r->validate([
            'transaction_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|gt:0',
            'unit_cost' => 'required|numeric|min:0',
        ]);
        DB::transaction(function () use ($d) {
            $p = Product::whereKey($d['product_id'])->lockForUpdate()->firstOrFail();
            $q = (float) $d['quantity'];
            $cost = (float) $d['unit_cost'];
            $sub = round($q * $cost, 2);
            $t = StockIn::create([
                'reference_no' => 'IN-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
                'transaction_date' => $d['transaction_date'],
                'notes' => $d['notes'] ?? null,
                'total_cost' => $sub,
            ]);
            $t->items()->create([
                'product_id' => $p->id,
                'quantity' => $q,
                'unit_cost' => $cost,
                'subtotal' => $sub,
            ]);
            $p->increment('quantity', $q);
            AuditLog::record('Stock In', 'Recorded stock in', "Added {$q} {$p->unit} of {$p->name} (₱{$sub})");
        });
        return back()->with('success', 'Stock in saved; inventory increased.');
    }

    public function stockOut(Request $r, EmailAlertService $emailAlert)
    {
        $d = $r->validate([
            'transaction_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|gt:0',
            'unit_cost' => 'required|numeric|min:0',
            'selling_amount' => 'required|numeric|min:0',
        ]);
        $product = DB::transaction(function () use ($d) {
            $p = Product::whereKey($d['product_id'])->lockForUpdate()->firstOrFail();
            $q = (float) $d['quantity'];
            if ($q > (float) $p->quantity) {
                throw ValidationException::withMessages(['quantity' => 'Not enough stock. Available: ' . $p->quantity]);
            }
            $cost = (float) $d['unit_cost'];
            $sales = round((float) $d['selling_amount'], 2);
            $totalCost = round($q * $cost, 2);
            $profit = round($sales - $totalCost, 2);
            $t = StockOut::create([
                'reference_no' => 'OUT-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
                'transaction_date' => $d['transaction_date'],
                'notes' => $d['notes'] ?? null,
                'total_sales' => $sales,
                'total_cost' => $totalCost,
                'gross_profit' => $profit,
            ]);
            $t->items()->create([
                'product_id' => $p->id,
                'quantity' => $q,
                'unit_cost' => $cost,
                'subtotal_sales' => $sales,
                'subtotal_cost' => $totalCost,
                'gross_profit' => $profit,
            ]);
            $p->decrement('quantity', $q);
            AuditLog::record('Stock Out', 'Recorded sale', "Sold {$q} {$p->unit} of {$p->name} for ₱{$sales} (profit ₱{$profit})");
            return $p->fresh();
        });

        $msg = 'Sale recorded; stock and gross profit updated.';
        if ((float) $product->quantity <= (float) $product->minimum_stock) {
            $res = $emailAlert->sendLowStockAlert($product);
            if ($res['sent']) {
                $msg .= ' Low-stock email alert triggered.';
            }
        }

        return back()->with('success', $msg);
    }

    public function expenses()
    {
        return view('inventory.expenses', [
            'expenses' => Expense::latest('expense_date')->paginate(12),
            'weeklyExpenses' => (float) Expense::whereBetween('expense_date', [
                Carbon::now()->startOfWeek(Carbon::SUNDAY)->toDateString(),
                Carbon::now()->endOfWeek(Carbon::SATURDAY)->toDateString(),
            ])->sum('amount'),
        ]);
    }

    public function storeExpense(Request $r)
    {
        $d = $r->validate([
            'expense_date' => 'required|date',
            'description' => 'required|string|max:180',
            'amount' => 'required|numeric|gt:0',
        ]);
        Expense::create($d);
        AuditLog::record('Expenses', 'Recorded expense', "{$d['description']} (₱{$d['amount']})");
        return back()->with('success', 'Expense saved.');
    }
}
