@extends('layouts.app')

@section('title', 'Expenses')

@section('content')
<div class="page-header">
  <div>
    <h1 class="page-title">Expenses</h1>
    <p class="page-subtitle">Record operating expenses deducted from gross profit in net profit reports.</p>
  </div>
  <div class="page-actions">
    <a href="{{ route('reports.index') }}" class="btn btn-secondary">Profit reports</a>
  </div>
</div>

<div class="split-main-side">
  <section class="card card-pad">
    <div class="card-header">
      <div>
        <h2 class="card-title">Expense history</h2>
        <p class="card-subtitle">This week's total: <strong class="tabular-nums">₱{{ number_format($weeklyExpenses, 2) }}</strong></p>
      </div>
    </div>

    <div class="table-wrapper" tabindex="0" role="region" aria-label="Expense history">
      <table class="data-table">
        <thead>
          <tr>
            <th>Date</th>
            <th>Description</th>
            <th class="text-right">Amount</th>
          </tr>
        </thead>
        <tbody>
          @forelse($expenses as $e)
            <tr>
              <td class="tabular-nums">{{ $e->expense_date->format('M d, Y') }}</td>
              <td class="cell-primary">{{ $e->description }}</td>
              <td class="text-right tabular-nums cell-primary">₱{{ number_format($e->amount, 2) }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="3" style="text-align: center; color: var(--text-muted); padding: 28px;">No expenses recorded yet.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="pagination-bar">
      <span>Showing {{ $expenses->firstItem() ?? 0 }}–{{ $expenses->lastItem() ?? 0 }} of {{ $expenses->total() }} expenses</span>
      <div>{{ $expenses->links() }}</div>
    </div>
  </section>

  <aside class="card card-pad">
    <div class="card-header" style="margin-block-end: 14px;">
      <div>
        <h2 class="card-title">Record expense</h2>
        <p class="card-subtitle">Keep track of utilities, transport, and store costs.</p>
      </div>
    </div>

    <form method="POST" action="{{ route('expenses.store') }}">
      @csrf
      <div class="form-group">
        <label class="form-label" for="expense_date">Date</label>
        <input id="expense_date" type="date" name="expense_date" value="{{ old('expense_date', now()->toDateString()) }}" class="form-control" required>
      </div>
      <div class="form-group">
        <label class="form-label" for="description">Description</label>
        <input id="description" name="description" value="{{ old('description') }}" class="form-control" placeholder="e.g. Delivery fuel, electricity" required>
      </div>
      <div class="form-group">
        <label class="form-label" for="amount">Amount (₱)</label>
        <input id="amount" type="number" step="0.01" min="0.01" name="amount" value="{{ old('amount') }}" class="form-control tabular-nums" required>
      </div>
      <button type="submit" class="btn btn-primary btn-block" style="padding: 12px 16px;">Save expense</button>
    </form>
  </aside>
</div>
@endsection
