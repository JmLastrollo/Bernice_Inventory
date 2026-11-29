@extends('layouts.app')

@section('title', 'Profit reports')

@section('content')
<div class="page-header">
  <div>
    <h1 class="page-title">Profit reports</h1>
    <p class="page-subtitle">Know what you earn, without the handwritten totals.</p>
  </div>
  <form method="GET" action="{{ route('reports.index') }}" class="page-actions">
    <input type="date" name="from" value="{{ $from }}" class="form-control" style="inline-size: auto;" aria-label="From date" onchange="this.form.submit()" required>
    <input type="date" name="to" value="{{ $to }}" class="form-control" style="inline-size: auto;" aria-label="To date" onchange="this.form.submit()" required>
    <a href="{{ route('reports.export', ['from' => $from, 'to' => $to, 'format' => 'excel']) }}" class="btn btn-primary">Export Excel</a>
    <button type="button" class="btn btn-secondary" onclick="window.print()">Export PDF</button>
  </form>
</div>

{{-- 3 KPI Cards --}}
<div class="kpi-grid-3">
  <div class="kpi-card">
    <div class="kpi-card-top"><span>Total sales</span></div>
    <div class="kpi-value tabular-nums">₱{{ number_format($sales, 0) }}</div>
    <div class="kpi-meta tabular-nums">{{ $salesCount }} {{ Str::plural('sale', $salesCount) }} recorded</div>
  </div>

  <div class="kpi-card">
    <div class="kpi-card-top"><span>Cost of goods sold</span></div>
    <div class="kpi-value tabular-nums">₱{{ number_format($cost, 0) }}</div>
    <div class="kpi-meta">Buying cost of the products sold</div>
  </div>

  <div class="kpi-card kpi-highlight">
    <div class="kpi-card-top"><span>Gross profit</span></div>
    <div class="kpi-value tabular-nums">₱{{ number_format($gross, 0) }}</div>
    <div class="kpi-meta tabular-nums">{{ number_format($margin, 2) }}% gross profit margin · Net after expenses: ₱{{ number_format($net, 0) }}</div>
  </div>
</div>

{{-- Chart + How your profit is calculated --}}
@php
  $maxProfit = max(1, collect($dailyProfit)->max('amount'));
  $weeklyTotal = collect($dailyProfit)->sum('amount');
@endphp
<div class="split-chart-alerts">
  <section class="card card-pad">
    <div class="card-header">
      <div>
        <h2 class="card-title">{{ $isThisWeek ? 'Weekly profit' : 'Period profit' }}</h2>
        <p class="card-subtitle">{{ $periodLabel }}</p>
      </div>
      <span class="btn btn-secondary btn-sm" style="cursor: default;">{{ $isThisWeek ? 'This week' : 'Custom range' }}</span>
    </div>

    <div class="chart-wrap">
      <div>
        <div class="chart-summary-val tabular-nums">₱{{ number_format($weeklyTotal, 0) }}</div>
        <div class="cell-sub" style="margin-block-end: 14px;">Total gross profit</div>
        <div style="display: flex; align-items: center; gap: 7px; font-size: 12px; color: var(--text-muted); margin-block-end: 10px;">
          <span style="inline-size: 8px; block-size: 8px; border-radius: 50%; background: var(--accent);"></span>
          <span>Daily profit</span>
        </div>
        <div style="font-size: 11.5px; color: var(--text-faint);">Weeks run Sunday to Saturday</div>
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

  <section class="card card-pad">
    <div class="card-header" style="margin-block-end: 12px;">
      <div>
        <h2 class="card-title">How your profit is calculated</h2>
        <p class="card-subtitle">Selling amount − buying cost = gross profit</p>
      </div>
    </div>

    <div class="calc-box">
      @if($sampleSale && $sampleSale->items->first())
        @php $item = $sampleSale->items->first(); @endphp
        <div class="cell-sub" style="margin-block-end: 8px;">{{ $item->product?->name ?? 'Sample sale' }} · {{ rtrim(rtrim(number_format($item->quantity, 2), '0'), '.') }} sold</div>
        <div style="display: flex; align-items: baseline; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
          <span class="tabular-nums" style="font-size: 17px; font-weight: 700;">₱{{ number_format($item->subtotal_sales, 0) }} − ₱{{ number_format($item->subtotal_cost, 0) }}</span>
          <span class="tabular-nums text-accent" style="font-size: 17px; font-weight: 700;">= ₱{{ number_format($item->gross_profit, 0) }}</span>
        </div>
      @else
        <div class="cell-sub" style="margin-block-end: 8px;">Selected period summary</div>
        <div style="display: flex; align-items: baseline; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
          <span class="tabular-nums" style="font-size: 17px; font-weight: 700;">₱{{ number_format($sales, 0) }} − ₱{{ number_format($cost, 0) }}</span>
          <span class="tabular-nums text-accent" style="font-size: 17px; font-weight: 700;">= ₱{{ number_format($gross, 0) }}</span>
        </div>
      @endif
    </div>

    <p class="cell-sub" style="line-height: 1.55;">
      Only sold items count toward gross profit. Recorded expenses (₱{{ number_format($expenses, 2) }}) are deducted to compute Net Profit (₱{{ number_format($net, 2) }}).
    </p>
  </section>
</div>

{{-- Weekly History --}}
<section class="card card-pad" style="margin-block-end: 20px;">
  <div class="card-header">
    <div>
      <h2 class="card-title">Weekly history</h2>
      <p class="card-subtitle">Weeks run Sunday to Saturday</p>
    </div>
  </div>

  <div class="table-wrapper" tabindex="0" role="region" aria-label="Weekly history">
    <table class="data-table">
      <thead>
        <tr>
          <th>Week</th>
          <th>Sales</th>
          <th>Buying cost</th>
          <th>Gross profit</th>
          <th class="text-right">Status</th>
        </tr>
      </thead>
      <tbody>
        @foreach($weeklyHistory as $w)
          <tr>
            <td class="cell-primary">{{ $w['label'] }}</td>
            <td class="tabular-nums">₱{{ number_format($w['sales'], 0) }}</td>
            <td class="tabular-nums">₱{{ number_format($w['cost'], 0) }}</td>
            <td class="tabular-nums text-accent">₱{{ number_format($w['gross'], 0) }}</td>
            <td class="text-right">
              @if($w['isCurrent'])
                <span class="badge badge-green">This week</span>
              @else
                <span class="badge badge-neutral">Closed</span>
              @endif
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</section>

{{-- Period Stock-Out Transactions --}}
<section class="card card-pad">
  <div class="card-header">
    <div>
      <h2 class="card-title">Sales in selected range</h2>
      <p class="card-subtitle">{{ $from }} to {{ $to }}</p>
    </div>
  </div>

  <div class="table-wrapper" tabindex="0" role="region" aria-label="Sales in selected range">
    <table class="data-table">
      <thead>
        <tr>
          <th>Date</th>
          <th>Reference</th>
          <th>Sales</th>
          <th>Cost</th>
          <th class="text-right">Gross profit</th>
        </tr>
      </thead>
      <tbody>
        @forelse($transactions as $t)
          <tr>
            <td class="tabular-nums">{{ $t->transaction_date->format('M d, Y') }}</td>
            <td><span class="badge badge-slate">{{ $t->reference_no }}</span></td>
            <td class="tabular-nums">₱{{ number_format($t->total_sales, 2) }}</td>
            <td class="tabular-nums">₱{{ number_format($t->total_cost, 2) }}</td>
            <td class="text-right tabular-nums text-accent">₱{{ number_format($t->gross_profit, 2) }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 24px;">No sales recorded for this period.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
<style>
@media print {
  .sidebar, .topbar, .page-actions { display: none !important; }
  .app-shell { display: block !important; }
  .main-wrap { margin-inline-start: 0 !important; }
  .card { break-inside: avoid; box-shadow: none !important; }
}
</style>
@endsection
