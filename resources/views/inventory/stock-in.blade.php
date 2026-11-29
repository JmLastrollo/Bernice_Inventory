@extends('layouts.app')

@section('title', 'Stock in')

@section('content')
<div class="page-header">
  <div>
    <h1 class="page-title">Stock in</h1>
    <p class="page-subtitle">Record incoming stock purchases and review recent entries.</p>
  </div>
  <div class="page-actions">
    <a href="{{ route('stockout.form') }}" class="btn btn-secondary">All stock movements</a>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Inventory</a>
  </div>
</div>

<div class="split-main-side">
  <section class="card card-pad">
    <div class="card-header">
      <h2 class="card-title">Recent stock-in entries</h2>
    </div>

    <div class="table-wrapper" tabindex="0" role="region" aria-label="Recent stock in">
      <table class="data-table">
        <thead>
          <tr>
            <th>Product / Date</th>
            <th>Reference</th>
            <th>Qty</th>
            <th class="text-right">Total cost</th>
          </tr>
        </thead>
        <tbody>
          @forelse($transactions as $t)
            @foreach($t->items as $i)
              <tr>
                <td>
                  <div class="cell-primary">{{ $i->product?->name ?? 'Deleted product' }}</div>
                  <div class="cell-sub">{{ $t->transaction_date->format('M d, Y') }}</div>
                </td>
                <td><span class="badge badge-slate">{{ $t->reference_no }}</span></td>
                <td class="tabular-nums">+{{ rtrim(rtrim(number_format($i->quantity, 2), '0'), '.') }}</td>
                <td class="text-right tabular-nums cell-primary">₱{{ number_format($i->subtotal, 2) }}</td>
              </tr>
            @endforeach
          @empty
            <tr>
              <td colspan="4" style="text-align: center; color: var(--text-muted); padding: 28px;">No stock-in records yet.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="pagination-bar">
      <span>Showing {{ $transactions->firstItem() ?? 0 }}–{{ $transactions->lastItem() ?? 0 }} of {{ $transactions->total() }} entries</span>
      <div>{{ $transactions->links() }}</div>
    </div>
  </section>

  <aside class="card card-pad">
    <div class="card-header" style="margin-block-end: 14px;">
      <div>
        <h2 class="card-title">Record incoming stock</h2>
        <p class="card-subtitle">Add purchased stock to your inventory.</p>
      </div>
    </div>

    <form method="POST" action="{{ route('stockin.store') }}">
      @csrf
      <div class="form-group">
        <label class="form-label" for="transaction_date">Date</label>
        <input id="transaction_date" type="date" name="transaction_date" value="{{ old('transaction_date', now()->toDateString()) }}" class="form-control" required>
      </div>

      <div class="form-group">
        <label class="form-label" for="product_id">Product</label>
        <select id="product_id" name="product_id" class="form-select" required>
          <option value="">Select product</option>
          @foreach($products as $p)
            <option value="{{ $p->id }}">{{ $p->name }} ({{ rtrim(rtrim(number_format($p->quantity, 2), '0'), '.') }} {{ $p->unit }})</option>
          @endforeach
        </select>
      </div>

      <div class="form-row-2">
        <div class="form-group">
          <label class="form-label" for="quantity">Quantity</label>
          <input id="quantity" type="number" step="0.01" min="0.01" name="quantity" class="form-control tabular-nums" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="unit_cost">Buying cost / unit (₱)</label>
          <input id="unit_cost" type="number" step="0.01" min="0" name="unit_cost" class="form-control tabular-nums" required>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="notes">Notes (optional)</label>
        <input id="notes" name="notes" class="form-control" placeholder="Supplier or invoice note">
      </div>

      <button type="submit" class="btn btn-primary btn-block" style="padding: 12px 16px;">Save stock-in</button>
    </form>
  </aside>
</div>
@endsection
