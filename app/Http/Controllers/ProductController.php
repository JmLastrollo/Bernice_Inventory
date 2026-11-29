<?php

namespace App\Http\Controllers;

use App\Models\{AuditLog, Category, Product, StockInItem};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $categoryId = $request->query('category_id');

        $query = Product::with('category')->where('is_active', true)->orderBy('name');
        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")->orWhere('sku', 'like', "%{$q}%");
            });
        }
        if (!empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        $allActive = Product::where('is_active', true)->orderBy('name')->get();
        $latestCosts = StockInItem::select('product_id', 'unit_cost')
            ->latest('id')
            ->get()
            ->unique('product_id')
            ->pluck('unit_cost', 'product_id');

        $inventoryValue = $allActive->sum(function ($p) use ($latestCosts) {
            return (float) $p->quantity * (float) ($latestCosts[$p->id] ?? 0);
        });

        return view('products.index', [
            'products' => $query->paginate(10)->withQueryString(),
            'allProducts' => $allActive,
            'categories' => Category::orderBy('name')->get(),
            'totalProducts' => $allActive->count(),
            'totalUnits' => (float) $allActive->sum('quantity'),
            'lowStockCount' => $allActive->filter(fn ($p) => (float) $p->quantity <= (float) $p->minimum_stock)->count(),
            'inventoryValue' => $inventoryValue,
            'latestCosts' => $latestCosts,
            'searchQuery' => $q,
            'selectedCategory' => $categoryId,
        ]);
    }

    public function create()
    {
        return view('products.create', ['categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'category_id' => 'nullable|exists:categories,id',
            'sku' => 'nullable|string|max:80|unique:products,sku',
            'name' => 'required|string|max:180',
            'unit' => 'required|string|max:40',
            'minimum_stock' => 'required|numeric|min:0',
        ]);
        $p = Product::create($d + ['quantity' => 0, 'is_active' => true]);
        AuditLog::record('Inventory', 'Created product', "Added product {$p->name} ({$p->unit})");
        return redirect()->route('products.index')->with('success', 'Product saved. Enter opening stock using Stock In.');
    }

    public function edit(Product $product)
    {
        return view('products.edit', ['product' => $product, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $r, Product $product)
    {
        $d = $r->validate([
            'category_id' => 'nullable|exists:categories,id',
            'sku' => ['nullable', 'string', 'max:80', Rule::unique('products', 'sku')->ignore($product->id)],
            'name' => 'required|string|max:180',
            'unit' => 'required|string|max:40',
            'minimum_stock' => 'required|numeric|min:0',
        ]);
        $product->update($d);
        AuditLog::record('Inventory', 'Updated product', "Updated product {$product->name}");
        return redirect()->route('products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        $product->update(['is_active' => false]);
        AuditLog::record('Inventory', 'Archived product', "Archived product {$product->name}");
        return back()->with('success', 'Product archived.');
    }
}
