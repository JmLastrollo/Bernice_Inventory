@extends('layouts.app')

@section('title', 'Audit Logs')

@section('content')
<div class="page-header">
  <div>
    <h1 class="page-title">Audit logs</h1>
    <p class="page-subtitle">Track every action made in the system.</p>
  </div>
  <div class="page-actions">
    <form method="POST" action="{{ route('audit-logs.clear') }}" onsubmit="return confirm('Delete audit logs older than 90 days?')">
      @csrf
      @method('DELETE')
      <input type="hidden" name="before_days" value="90">
      <button type="submit" class="btn btn-secondary" style="color:#b91c1c;border-color:#fecaca;">
        Clear old logs (90+ days)
      </button>
    </form>
  </div>
</div>

<div class="kpi-grid-3" style="margin-block-end: 18px;">
  <div class="kpi-card">
    <div class="kpi-card-top"><span>Total log entries</span></div>
    <div class="kpi-value tabular-nums">{{ number_format($total) }}</div>
    <div class="kpi-meta">All recorded actions</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-card-top"><span>Matching filter</span></div>
    <div class="kpi-value tabular-nums">{{ number_format($logs->total()) }}</div>
    <div class="kpi-meta">Showing {{ $logs->count() }} on this page</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-card-top"><span>Modules tracked</span></div>
    <div class="kpi-value tabular-nums">{{ $modules->count() }}</div>
    <div class="kpi-meta">Active audit categories</div>
  </div>
</div>

<div class="card card-pad" style="margin-block-end: 18px;">
  <form method="GET" action="{{ route('audit-logs.index') }}" style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;">
    <div style="flex:1;min-inline-size:180px;">
      <label class="form-label" for="audit_search">Search description</label>
      <input id="audit_search" type="text" name="search" class="form-control" placeholder="Search…" value="{{ request('search') }}">
    </div>
    <div style="min-inline-size:140px;">
      <label class="form-label" for="audit_module">Module</label>
      <select id="audit_module" name="module" class="form-control">
        <option value="">All modules</option>
        @foreach($modules as $m)
          <option value="{{ $m }}" @selected(request('module') === $m)>{{ $m }}</option>
        @endforeach
      </select>
    </div>
    <div style="min-inline-size:140px;">
      <label class="form-label" for="audit_action">Action</label>
      <select id="audit_action" name="action" class="form-control">
        <option value="">All actions</option>
        @foreach($actions as $a)
          <option value="{{ $a }}" @selected(request('action') === $a)>{{ $a }}</option>
        @endforeach
      </select>
    </div>
    <div style="min-inline-size:135px;">
      <label class="form-label" for="audit_from">Date from</label>
      <input id="audit_from" type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
    </div>
    <div style="min-inline-size:135px;">
      <label class="form-label" for="audit_to">Date to</label>
      <input id="audit_to" type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
    </div>
    <div style="display:flex;gap:8px;">
      <button type="submit" class="btn btn-primary">Filter</button>
      <a href="{{ route('audit-logs.index') }}" class="btn btn-secondary">Reset</a>
    </div>
  </form>
</div>

<div class="card card-pad">
  <div class="card-header">
    <div>
      <h2 class="card-title">Activity log</h2>
    </div>
    <span class="badge badge-slate">{{ $logs->total() }} {{ $logs->total() === 1 ? 'entry' : 'entries' }}</span>
  </div>
  <div style="overflow-x:auto;">
    <table class="data-table">
      <thead>
        <tr>
          <th>Date &amp; time</th>
          <th>User</th>
          <th>Module</th>
          <th>Action</th>
          <th>Description</th>
        </tr>
      </thead>
      <tbody>
        @forelse($logs as $log)
        <tr>
          <td style="white-space:nowrap;">
            <div class="cell-primary">{{ $log->created_at->format('M d, Y') }}</div>
            <div class="cell-sub">{{ $log->created_at->format('h:i A') }}</div>
          </td>
          <td>
            @if($log->user)
              <div class="cell-primary">{{ $log->user->name }}</div>
              <div class="cell-sub">{{ $log->user->email }}</div>
            @else
              <span class="cell-sub">System</span>
            @endif
          </td>
          <td>
            <span class="badge {{ $log->module === 'Inventory' ? 'badge-green' : ($log->module === 'Audit Logs' ? 'badge-amber' : 'badge-slate') }}">
              {{ $log->module }}
            </span>
          </td>
          <td>
            <span class="cell-primary" style="
              @if(str_contains(strtolower($log->action), 'delete') || str_contains(strtolower($log->action), 'clear')) color:#b91c1c;
              @elseif(str_contains(strtolower($log->action), 'create') || str_contains(strtolower($log->action), 'add')) color:#0d7a66;
              @elseif(str_contains(strtolower($log->action), 'update') || str_contains(strtolower($log->action), 'edit')) color:#b45309;
              @endif
            ">{{ $log->action }}</span>
          </td>
          <td style="max-inline-size:340px;">{{ $log->description }}</td>
        </tr>
        @empty
        <tr>
          <td colspan="5" style="text-align:center;padding:40px 16px;color:var(--text-muted);">
            No audit log entries found.
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if($logs->hasPages())
  <div style="margin-block-start:16px;padding-block-start:14px;border-block-start:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;font-size:13px;color:var(--text-muted);">
    <span>Showing {{ $logs->firstItem() }}–{{ $logs->lastItem() }} of {{ $logs->total() }} entries</span>
    <div style="display:flex;gap:6px;">
      @if($logs->onFirstPage())
        <span class="btn btn-secondary btn-sm" style="opacity:.45;pointer-events:none;">Prev</span>
      @else
        <a href="{{ $logs->previousPageUrl() }}" class="btn btn-secondary btn-sm">Prev</a>
      @endif

      @foreach($logs->getUrlRange(max(1,$logs->currentPage()-2), min($logs->lastPage(),$logs->currentPage()+2)) as $page => $url)
        <a href="{{ $url }}" class="btn btn-sm {{ $page === $logs->currentPage() ? 'btn-primary' : 'btn-secondary' }}">{{ $page }}</a>
      @endforeach

      @if($logs->hasMorePages())
        <a href="{{ $logs->nextPageUrl() }}" class="btn btn-secondary btn-sm">Next</a>
      @else
        <span class="btn btn-secondary btn-sm" style="opacity:.45;pointer-events:none;">Next</span>
      @endif
    </div>
  </div>
  @endif
</div>
@endsection
