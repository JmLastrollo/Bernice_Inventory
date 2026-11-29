@extends('layouts.app')

@section('title', 'Stock movements')

@section('content')
<div class="page-header">
  <div>
    <h1 class="page-title">Stock movements</h1>
    <p class="page-subtitle">Track every stock-in and sale in one place.</p>
  </div>
  <div class="page-actions">
    <a href="{{ route('stockin.form') }}" class="btn btn-secondary">Stock-in log</a>
    <a href="{{ route('reports.index') }}" class="btn btn-secondary">Profit reports</a>
  </div>
</div>

{{-- 3 KPI Cards --}}
<div class="kpi-grid-3">
  <div class="kpi-card">
    <div class="kpi-card-top"><span>Stock received this week</span></div>
    <div class="kpi-value tabular-nums">+{{ rtrim(rtrim(number_format($receivedUnits, 2), '0'), '.') }} units</div>
    <div class="kpi-meta tabular-nums">{{ $receivedEntries }} stock-in {{ Str::plural('entry', $receivedEntries) }}</div>
  </div>

  <div class="kpi-card">
    <div class="kpi-card-top"><span>Stock sold this week</span></div>
    <div class="kpi-value tabular-nums">-{{ rtrim(rtrim(number_format($soldUnits, 2), '0'), '.') }} units</div>
    <div class="kpi-meta tabular-nums">{{ $soldEntries }} {{ Str::plural('sale', $soldEntries) }} recorded</div>
  </div>

  <div class="kpi-card">
    <div class="kpi-card-top"><span>Sales this week</span></div>
    <div class="kpi-value tabular-nums">₱{{ number_format($salesTotal, 0) }}</div>
    <div class="kpi-meta tabular-nums">Buying cost of sold items: ₱{{ number_format($costTotal, 0) }}</div>
  </div>
</div>

{{-- Split Layout: Movement history + Record a sale --}}
<div class="split-main-side">
  <section class="card card-pad">
    <div class="card-header">
      <h2 class="card-title">Movement history</h2>
    </div>

    <form method="GET" action="{{ route('stockout.form') }}" style="display: flex; flex-wrap: wrap; gap: 10px; margin-block-end: 16px;">
      <select name="type" class="form-select" style="inline-size: auto; min-inline-size: 170px;" onchange="this.form.submit()" aria-label="Filter movement type">
        <option value="all" @selected($filterType === 'all')>All movements</option>
        <option value="sale" @selected($filterType === 'sale')>Sales only</option>
        <option value="in" @selected($filterType === 'in')>Stock in only</option>
      </select>
      <span class="btn btn-secondary" style="cursor: default; font-weight: 500;">{{ $weekLabel }}</span>
    </form>

    <div class="table-wrapper" tabindex="0" role="region" aria-label="Movement history">
      <table class="data-table">
        <thead>
          <tr>
            <th>Product / Date</th>
            <th>Type</th>
            <th>Qty</th>
            <th>Amount</th>
            <th class="text-right">Profit</th>
          </tr>
        </thead>
        <tbody>
          @forelse($movements as $m)
            <tr>
              <td>
                <div class="cell-primary">{{ $m['product'] }}</div>
                <div class="cell-sub">{{ $m['date']?->format('M d, Y') ?? '—' }} · {{ $m['ref'] }}</div>
              </td>
              <td>
                @if($m['type'] === 'sale')
                  <span class="badge badge-green">Sale</span>
                @else
                  <span class="badge badge-slate">Stock in</span>
                @endif
              </td>
              <td class="tabular-nums">{{ $m['qty'] > 0 ? '+' : '' }}{{ rtrim(rtrim(number_format($m['qty'], 2), '0'), '.') }}</td>
              <td class="tabular-nums">₱{{ number_format($m['amount'], 2) }}</td>
              <td class="text-right tabular-nums">
                @if($m['profit'] !== null)
                  <span class="text-accent">₱{{ number_format($m['profit'], 2) }}</span>
                @else
                  <span style="color: var(--text-faint);">—</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 28px;">No stock movements recorded yet.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  {{-- Right Panel: Record a sale --}}
  <aside class="card card-pad">
    <div class="card-header" style="margin-block-end: 14px;">
      <div>
        <h2 class="card-title">Record a sale</h2>
        <p class="card-subtitle">Stock and profit update after saving.</p>
      </div>
    </div>

    <form method="POST" action="{{ route('stockout.store') }}">
      @csrf
      <div class="form-group">
        <label class="form-label" for="so_date">Transaction date</label>
        <input id="so_date" type="date" name="transaction_date" value="{{ old('transaction_date', now()->toDateString()) }}" class="form-control" required>
      </div>

      <div class="form-group">
        <label class="form-label" for="so_product_btn">Product</label>
        <div id="so_dropdown" style="position: relative;">
          <button type="button" id="so_product_btn" class="form-select" style="text-align: left; display: flex; align-items: center; justify-content: space-between; cursor: pointer;" aria-expanded="false">
            <span id="so_product_label">Select product</span>
          </button>
          <div id="so_product_menu" hidden style="position: absolute; top: calc(100% + 4px); left: 0; right: 0; background: #fff; border: 1px solid var(--border); border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,.1); z-index: 60; overflow: hidden;">
            <div style="padding: 8px; border-bottom: 1px solid var(--border);">
              <input type="text" id="so_product_search" class="form-control" placeholder="Search product..." style="padding: 6px 10px; font-size: 13px;">
            </div>
            <div id="so_product_list" style="max-height: 240px; overflow-y: auto;">
              @foreach($products as $p)
                <button type="button" class="so-opt" data-value="{{ $p->id }}" data-label="{{ $p->name }} · {{ $p->unit }}"
                  style="width: 100%; text-align: left; padding: 9px 12px; border: 0; background: transparent; cursor: pointer; font-size: 13.5px; display: block;">
                  {{ $p->name }} · {{ $p->unit }}
                </button>
              @endforeach
            </div>
          </div>
          <select id="so_product" name="product_id" required style="position: absolute; opacity: 0; pointer-events: none; height: 0; width: 0;" tabindex="-1">
            <option value="">Select product</option>
          @foreach($products as $p)
            <option
              value="{{ $p->id }}"
              data-qty="{{ (float) $p->quantity }}"
              data-unit="{{ $p->unit }}"
              data-cost="{{ (float) ($latestCosts[$p->id] ?? 0) }}"
            >{{ $p->name }} · {{ $p->unit }}</option>
          @endforeach
        </select>
        </div>
        <div id="so_avail" class="cell-sub" style="color: var(--accent); margin-block-start: 5px;">Select a product to view available stock</div>
      </div>

      <div class="form-row-2">
        <div class="form-group">
          <label class="form-label" for="so_qty">Quantity sold</label>
          <input id="so_qty" type="number" step="0.01" min="0.01" name="quantity" value="{{ old('quantity', 1) }}" class="form-control tabular-nums" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="so_cost">Cost / unit (₱)</label>
          <input id="so_cost" type="number" step="0.01" min="0" name="unit_cost" value="{{ old('unit_cost', 0) }}" class="form-control tabular-nums" required>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="so_sales">Total selling amount (₱)</label>
        <input id="so_sales" type="number" step="0.01" min="0" name="selling_amount" value="{{ old('selling_amount', 0) }}" class="form-control tabular-nums" required>
      </div>

      <div class="form-group">
        <label class="form-label" for="so_notes">Notes (optional)</label>
        <input id="so_notes" name="notes" value="{{ old('notes') }}" class="form-control" placeholder="Customer or receipt note">
      </div>

      <div class="calc-box">
        <div class="calc-row">
          <span>Sales amount</span>
          <strong id="so_preview_sales" class="tabular-nums">₱0.00</strong>
        </div>
        <div class="calc-row">
          <span>Buying cost</span>
          <span id="so_preview_cost" class="tabular-nums">− ₱0.00</span>
        </div>
        <div class="calc-divider"></div>
        <div style="font-size: 12px; color: var(--accent); font-weight: 600; margin-block-end: 2px;">Profit from this sale</div>
        <div id="so_preview_profit" class="calc-big tabular-nums">₱0.00</div>
      </div>

      <div id="so_remaining" class="cell-sub" style="margin-block-end: 12px;">Remaining stock after sale: —</div>
      <button type="submit" class="btn btn-primary btn-block" style="padding: 12px 16px;">Save sale</button>
      <p class="cell-sub" style="margin-block-start: 10px;">Added to this week's profit once saved.</p>
    </form>
  </aside>
</div>
@endsection

@push('scripts')
<script>
(() => {
  const sel = document.getElementById('so_product');
  const qtyEl = document.getElementById('so_qty');
  const costEl = document.getElementById('so_cost');
  const salesEl = document.getElementById('so_sales');
  const availEl = document.getElementById('so_avail');
  const remEl = document.getElementById('so_remaining');
  const pSales = document.getElementById('so_preview_sales');
  const pCost = document.getElementById('so_preview_cost');
  const pProfit = document.getElementById('so_preview_profit');
  if (!sel) return;

  const fmt = (n) => '₱' + n.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

  function updateSaleCalc(fillCost) {
    const opt = sel.selectedOptions[0];
    if (fillCost && opt && opt.dataset.cost && parseFloat(opt.dataset.cost) > 0) {
      costEl.value = parseFloat(opt.dataset.cost).toFixed(2);
    }
    const q = parseFloat(qtyEl.value) || 0;
    const c = parseFloat(costEl.value) || 0;
    const s = parseFloat(salesEl.value) || 0;
    const totalCost = q * c;
    const profit = s - totalCost;

    pSales.textContent = fmt(s);
    pCost.textContent = '− ' + fmt(totalCost);
    pProfit.textContent = fmt(profit);
    pProfit.style.color = profit < 0 ? 'var(--danger-text)' : 'var(--accent)';

    if (opt && opt.value) {
      const cur = parseFloat(opt.dataset.qty) || 0;
      const unit = opt.dataset.unit || 'units';
      availEl.textContent = `Available: ${cur} ${unit}`;
      remEl.textContent = `Remaining stock after sale: ${(cur - q).toFixed(2).replace(/\.00$/, '')} ${unit}`;
    } else {
      availEl.textContent = 'Select a product to view available stock';
      remEl.textContent = 'Remaining stock after sale: —';
    }
  }

  sel.addEventListener('change', () => updateSaleCalc(true));
  qtyEl.addEventListener('input', () => updateSaleCalc(false));
  costEl.addEventListener('input', () => updateSaleCalc(false));
  salesEl.addEventListener('input', () => updateSaleCalc(false));

  // Custom downward-only dropdown
  const ddBtn = document.getElementById('so_product_btn');
  const ddMenu = document.getElementById('so_product_menu');
  const ddLabel = document.getElementById('so_product_label');
  const ddSearch = document.getElementById('so_product_search');
  const ddOpts = Array.from(document.querySelectorAll('.so-opt'));

  ddBtn?.addEventListener('click', () => {
    const open = ddMenu.hidden;
    ddMenu.hidden = !open;
    ddBtn.setAttribute('aria-expanded', String(open));
    if (open) {
      ddSearch.value = '';
      ddOpts.forEach(o => o.style.display = 'block');
      ddSearch.focus();
    }
  });

  ddSearch?.addEventListener('input', () => {
    const q = ddSearch.value.trim().toLowerCase();
    ddOpts.forEach(o => {
      o.style.display = o.dataset.label.toLowerCase().includes(q) ? 'block' : 'none';
    });
  });

  ddOpts.forEach(o => {
    o.addEventListener('mouseenter', () => o.style.background = '#f3f4f6');
    o.addEventListener('mouseleave', () => o.style.background = 'transparent');
    o.addEventListener('click', () => {
      sel.value = o.dataset.value;
      ddLabel.textContent = o.dataset.label;
      ddMenu.hidden = true;
      ddBtn.setAttribute('aria-expanded', 'false');
      sel.dispatchEvent(new Event('change'));
    });
  });

  document.addEventListener('click', (e) => {
    if (!document.getElementById('so_dropdown')?.contains(e.target)) {
      ddMenu.hidden = true;
      ddBtn?.setAttribute('aria-expanded', 'false');
    }
  });
})();
</script>
@endpush
