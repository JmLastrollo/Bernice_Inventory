@extends('layouts.app')

@section('title', 'Overview')

@section('content')
<div class="page-header">
  <div>
    <h1 class="page-title">Business overview</h1>
    <p class="page-subtitle">A clear view of your stock, sales, and what you earn.</p>
  </div>
  <div class="page-actions">
    <a href="{{ route('stockin.form') }}" class="btn btn-secondary">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
      <span>Stock in</span>
    </a>
    <a href="{{ route('stockout.form') }}" class="btn btn-primary">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5"/><path d="m5 12 7-7 7 7"/></svg>
      <span>Record sale</span>
    </a>
  </div>
</div>

{{-- 4 KPI Cards --}}
<div class="kpi-grid-4">
  <div class="kpi-card">
    <div class="kpi-card-top">
      <span>Inventory value</span>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
    </div>
    <div class="kpi-value tabular-nums">₱{{ number_format($inventoryValue, 0) }}</div>
    <div class="kpi-meta tabular-nums">{{ number_format($stockCount, 0) }} units across {{ $productCount }} products</div>
  </div>

  <div class="kpi-card">
    <div class="kpi-card-top">
      <span>Sales this week</span>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7 15 5 5 5-5"/><path d="m7 9 5-5 5 5"/></svg>
    </div>
    <div class="kpi-value tabular-nums">₱{{ number_format($weeklySales, 0) }}</div>
    <div class="kpi-meta tabular-nums">{{ $weeklySalesCount }} {{ Str::plural('sale', $weeklySalesCount) }} recorded</div>
  </div>

  <div class="kpi-card kpi-highlight">
    <div class="kpi-card-top">
      <span>Profit this week</span>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="m19 9-5 5-4-4-3 3"/></svg>
    </div>
    <div class="kpi-value tabular-nums">₱{{ number_format($weeklyGross, 0) }}</div>
    <div class="kpi-meta">Sales minus cost of goods sold</div>
  </div>

  <div class="kpi-card">
    <div class="kpi-card-top">
      <span>Low-stock items</span>
      <svg viewBox="0 0 24 24" fill="none" stroke="#b45309" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
    </div>
    <div class="kpi-value tabular-nums">{{ $lowStock->count() }} {{ Str::plural('item', $lowStock->count()) }}</div>
    <div class="kpi-meta kpi-meta-amber">At or below minimum threshold</div>
  </div>
</div>

{{-- Weekly Profit Chart + Low-stock alerts --}}
@php
  $maxProfit = max(1, collect($dailyProfit)->max('amount'));
@endphp
<div class="split-chart-alerts">
  <section class="card card-pad">
    <div class="card-header">
      <div>
        <h2 class="card-title">Weekly profit</h2>
        <p class="card-subtitle">{{ $weekLabel }}</p>
      </div>
      <a href="{{ route('reports.index') }}" class="btn btn-secondary btn-sm">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
        <span>This week</span>
      </a>
    </div>

    <div class="chart-wrap">
      <div>
        <div class="chart-summary-val tabular-nums">₱{{ number_format($weeklyGross, 0) }}</div>
        <div class="cell-sub" style="margin-block-end: 14px;">Total gross profit</div>
        <div style="display: flex; align-items: center; gap: 7px; font-size: 12px; color: var(--text-muted); margin-block-end: 10px;">
          <span style="inline-size: 8px; block-size: 8px; border-radius: 50%; background: var(--accent);"></span>
          <span>Daily profit</span>
        </div>
        <div style="font-size: 11.5px; color: var(--text-faint);">
          Net after ₱{{ number_format($weeklyExpenses, 0) }} expenses: <strong style="color: var(--text-secondary);">₱{{ number_format($weeklyNet, 0) }}</strong>
        </div>
      </div>

      <div class="chart-bars-area">
        <div class="chart-bars">
          @foreach($dailyProfit as $day)
            @php
              $pct = $day['amount'] > 0 ? max(10, round(($day['amount'] / $maxProfit) * 100)) : 6;
            @endphp
            <div class="chart-bar-col" title="{{ $day['label'] }}: ₱{{ number_format($day['amount'], 2) }}">
              <div class="chart-bar {{ $day['isToday'] ? 'is-today' : '' }}" style="height: {{ $pct }}%;"></div>
            </div>
          @endforeach
        </div>
        <div class="chart-labels">
          @foreach($dailyProfit as $day)
            <span class="{{ $day['isToday'] ? 'is-today' : '' }}">{{ $day['label'] }}</span>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  <section id="low-stock-alerts" class="card card-pad">
    <div class="card-header">
      <div style="display: flex; align-items: center; gap: 10px;">
        <span class="badge badge-amber" style="padding: 6px;">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
        </span>
        <div>
          <h2 class="card-title">Low-stock alerts</h2>
          <p class="card-subtitle">Time to restock these products.</p>
        </div>
      </div>
      <span class="badge badge-amber tabular-nums">{{ $lowStock->count() }}</span>
    </div>

    <div style="display: flex; flex-direction: column;">
      @forelse($lowStock->take(4) as $p)
        <div style="display: flex; align-items: center; justify-content: space-between; padding: 10px 0; border-block-end: 1px solid var(--border);">
          <div>
            <span class="cell-primary">{{ $p->name }}</span>
            <span class="cell-sub"> · {{ $p->unit }}</span>
          </div>
          <span class="badge badge-amber tabular-nums">{{ rtrim(rtrim(number_format($p->quantity, 2), '0'), '.') }} left</span>
        </div>
      @empty
        <p class="cell-sub" style="padding: 12px 0;">All products are well stocked.</p>
      @endforelse
    </div>

    <div style="margin-block-start: 14px;">
      <a href="{{ route('products.index') }}" class="text-accent" style="font-size: 13px; display: inline-flex; align-items: center; gap: 6px;">
        <span>Manage stock alerts</span>
        <span aria-hidden="true">→</span>
      </a>
    </div>
  </section>
</div>

{{-- Bottom Inventory Preview Table --}}
<section class="card card-pad">
  <div class="card-header" style="flex-wrap: wrap;">
    <div style="display: flex; align-items: center; gap: 10px;">
      <h2 class="card-title">Inventory</h2>
      <span class="badge badge-neutral tabular-nums">{{ $productCount }} products</span>
    </div>
    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 10px;">
      <form method="GET" action="{{ route('dashboard') }}" class="search-input-wrap" style="min-inline-size: 220px;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
        <input type="search" name="q" value="{{ $searchQuery }}" class="form-control" placeholder="Search products..." aria-label="Search products">
      </form>
      <a href="{{ route('products.create') }}" class="btn btn-secondary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
        <span>Add product</span>
      </a>
    </div>
  </div>

  <div class="table-wrapper" tabindex="0" role="region" aria-label="Inventory overview">
    <table class="data-table">
      <thead>
        <tr>
          <th>Product</th>
          <th>Stock</th>
          <th>Last Buying Cost</th>
          <th>Status</th>
          <th class="text-right">Action</th>
        </tr>
      </thead>
      <tbody>
        @forelse($previewProducts as $p)
          @php
            $isLow = (float) $p->quantity <= (float) $p->minimum_stock;
            $lastCost = $latestCosts[$p->id] ?? null;
          @endphp
          <tr>
            <td>
              <div class="cell-primary">{{ $p->name }}</div>
              <div class="cell-sub">{{ $p->sku ?? 'No SKU' }} · {{ $p->unit }}</div>
            </td>
            <td class="tabular-nums cell-primary">{{ rtrim(rtrim(number_format($p->quantity, 2), '0'), '.') }} {{ $p->unit }}</td>
            <td class="tabular-nums">{{ $lastCost !== null ? '₱' . number_format($lastCost, 2) : '—' }}</td>
            <td>
              @if($isLow)
                <span class="badge badge-amber">Low stock</span>
              @else
                <span class="badge badge-green">In stock</span>
              @endif
            </td>
            <td class="text-right">
              <a href="{{ route('products.edit', $p) }}" class="text-accent" style="font-size: 13px;">View details</a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 24px;">No products found.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="pagination-bar">
    <span>Showing {{ $previewProducts->count() }} of {{ $productCount }} products</span>
    <a href="{{ route('products.index') }}" class="text-accent" style="font-size: 13px;">View all inventory →</a>
  </div>
</section>
@endsection
