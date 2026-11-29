@extends('layouts.app')

@section('title', 'Inventory')

@section('content')
<div class="page-header">
  <div>
    <h1 class="page-title">Inventory</h1>
    <p class="page-subtitle">Manage your products, prices, and available stock.</p>
  </div>
  <div class="page-actions">
    <a href="{{ route('stockin.form') }}" class="btn btn-secondary">Stock-in history</a>
    <a href="{{ route('products.create') }}" class="btn btn-primary">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
      <span>Add product</span>
    </a>
  </div>
</div>

{{-- 3 KPI Cards --}}
<div class="kpi-grid-3">
  <div class="kpi-card">
    <div class="kpi-card-top"><span>Inventory value</span></div>
    <div class="kpi-value tabular-nums">₱{{ number_format($inventoryValue, 0) }}</div>
    <div class="kpi-meta">Total buying value of stock on hand</div>
  </div>

  <div class="kpi-card">
    <div class="kpi-card-top"><span>Products &amp; units</span></div>
    <div class="kpi-value tabular-nums">{{ $totalProducts }} {{ Str::plural('product', $totalProducts) }}</div>
    <div class="kpi-meta tabular-nums">{{ number_format($totalUnits, 0) }} units currently available</div>
  </div>

  <div class="kpi-card">
    <div class="kpi-card-top"><span>Low-stock products</span></div>
    <div class="kpi-value tabular-nums">{{ $lowStockCount }} {{ Str::plural('product', $lowStockCount) }}</div>
    <div class="kpi-meta">At or below minimum stock alert</div>
  </div>
</div>

{{-- Split Layout: All products + Stock in --}}
<div class="split-main-side">
  <section class="card card-pad">
    <div class="card-header">
      <h2 class="card-title">All products</h2>
    </div>

    <form method="GET" action="{{ route('products.index') }}" style="display: flex; flex-wrap: wrap; gap: 10px; margin-block-end: 16px;">
      <div class="search-input-wrap">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
        <input type="search" name="q" value="{{ $searchQuery }}" class="form-control" placeholder="Search by product name or SKU..." aria-label="Search by product name or SKU">
      </div>
      <select name="category_id" class="form-select" style="inline-size: auto; min-inline-size: 165px;" onchange="this.form.submit()" aria-label="Filter by category">
        <option value="">All categories</option>
        @foreach($categories as $c)
          <option value="{{ $c->id }}" @selected((string)$selectedCategory === (string)$c->id)>{{ $c->name }}</option>
        @endforeach
      </select>
      <button type="submit" class="btn btn-secondary">Filter</button>
    </form>

    <div class="table-wrapper" tabindex="0" role="region" aria-label="All products">
      <table class="data-table">
        <thead>
          <tr>
            <th>Product</th>
            <th>Stock</th>
            <th>Last Cost</th>
            <th>Status</th>
            <th class="text-right">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($products as $p)
            @php
              $isLow = (float) $p->quantity <= (float) $p->minimum_stock;
              $cost = $latestCosts[$p->id] ?? null;
            @endphp
            <tr>
              <td>
                <div class="cell-primary">{{ $p->name }}</div>
                <div class="cell-sub">{{ $p->sku ?? 'No SKU' }} · {{ $p->category?->name ?? 'Uncategorized' }}</div>
              </td>
              <td class="tabular-nums">{{ rtrim(rtrim(number_format($p->quantity, 2), '0'), '.') }} {{ $p->unit }}</td>
              <td class="tabular-nums">{{ $cost !== null ? '₱' . number_format($cost, 2) : '—' }}</td>
              <td>
                @if($isLow)
                  <span class="badge badge-amber">Low stock</span>
                @else
                  <span class="badge badge-green">In stock</span>
                @endif
              </td>
              <td class="text-right" style="white-space: nowrap;">
                <a href="{{ route('products.edit', $p) }}" class="btn btn-ghost btn-sm">Edit</a>
                <form class="d-inline" style="display: inline;" method="POST" action="{{ route('products.destroy', $p) }}" onsubmit="return confirm('Archive this product?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-ghost btn-sm" style="color: var(--danger-text);">Archive</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 28px;">No products found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="pagination-bar">
      <span>Showing {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} products</span>
      <div>{{ $products->links() }}</div>
    </div>
  </section>

  {{-- Right Panel: Stock in --}}
  <aside class="card card-pad">
    <div class="card-header" style="margin-block-end: 14px;">
      <div>
        <h2 class="card-title">Stock in</h2>
        <p class="card-subtitle">Add purchased stock to your inventory.</p>
      </div>
    </div>

    <form method="POST" action="{{ route('stockin.store') }}" id="quick-stockin-form">
      @csrf
      <input type="hidden" name="transaction_date" value="{{ now()->toDateString() }}">

      <div class="form-group">
        <label class="form-label" for="si_product">Product</label>
        <select id="si_product" name="product_id" class="form-select" required>
          <option value="">Select product</option>
          @foreach($allProducts as $p)
            <option
              value="{{ $p->id }}"
              data-qty="{{ (float) $p->quantity }}"
              data-unit="{{ $p->unit }}"
              data-cost="{{ (float) ($latestCosts[$p->id] ?? 0) }}"
            >{{ $p->name }} · {{ $p->unit }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-row-2">
        <div class="form-group">
          <label class="form-label" for="si_qty">Quantity received</label>
          <input id="si_qty" type="number" step="0.01" min="0.01" name="quantity" value="1" class="form-control tabular-nums" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="si_cost">Buying price / unit</label>
          <input id="si_cost" type="number" step="0.01" min="0" name="unit_cost" value="0.00" class="form-control tabular-nums" required>
        </div>
      </div>

      <div class="calc-box">
        <div style="font-size: 12px; color: var(--text-muted); margin-block-end: 4px;">Total buying amount</div>
        <div id="si_total" class="calc-big tabular-nums" style="color: var(--text-primary); margin-block-end: 8px;">₱0.00</div>
        <div class="calc-row">
          <span>Stock after saving</span>
          <strong id="si_after" class="text-accent tabular-nums">—</strong>
        </div>
      </div>

      <button type="submit" class="btn btn-primary btn-block" style="padding: 12px 16px;">Save stock-in</button>
      <p class="cell-sub" style="margin-block-start: 10px;">Quantity increases only after saving.</p>
    </form>
  </aside>
</div>
@endsection

@push('scripts')
<script>
(() => {
  const sel = document.getElementById('si_product');
  const qtyEl = document.getElementById('si_qty');
  const costEl = document.getElementById('si_cost');
  const totalEl = document.getElementById('si_total');
  const afterEl = document.getElementById('si_after');
  if (!sel) return;

  function updateCalc(fillCost) {
    const opt = sel.selectedOptions[0];
    if (fillCost && opt && opt.dataset.cost && parseFloat(opt.dataset.cost) > 0) {
      costEl.value = parseFloat(opt.dataset.cost).toFixed(2);
    }
    const q = parseFloat(qtyEl.value) || 0;
    const c = parseFloat(costEl.value) || 0;
    totalEl.textContent = '₱' + (q * c).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    if (opt && opt.value) {
      const cur = parseFloat(opt.dataset.qty) || 0;
      const unit = opt.dataset.unit || 'units';
      afterEl.textContent = `${cur} → ${(cur + q).toFixed(2).replace(/\.00$/, '')} ${unit}`;
    } else {
      afterEl.textContent = '—';
    }
  }

  sel.addEventListener('change', () => updateCalc(true));
  qtyEl.addEventListener('input', () => updateCalc(false));
  costEl.addEventListener('input', () => updateCalc(false));
})();
</script>
@endpush
