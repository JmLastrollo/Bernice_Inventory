<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Overview') | bernice</title>
  <link rel="icon" type="image/png" href="{{ asset('images/bernice-logo.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('images/bernice-logo.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/bernice.css') }}">
  <script>
    (function(){
      var t = localStorage.getItem('bernice_theme');
      if (t === 'dark') document.documentElement.dataset.theme = 'dark';
    })();
  </script>
  @stack('styles')
</head>
<body>
  <div class="app-shell">
    <aside id="app-sidebar" class="sidebar" aria-label="Sidebar">
      <div class="brand-block">
        <a href="{{ route('dashboard') }}" class="brand-row" style="gap: 10px;">
          <img
            src="{{ asset('images/bernice-logo.png') }}"
            alt="BERNICE logo"
            style="block-size: 36px; inline-size: auto; object-fit: contain; flex-shrink: 0;"
          >
          <span class="brand-name">bernice</span>
        </a>
        <div class="brand-tagline">Construction &amp; Supplies Trading</div>
      </div>

      <nav class="nav-section" aria-label="Primary">
        <a class="nav-link" href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>
          <span>Overview</span>
        </a>

        <a class="nav-link" href="{{ route('products.index') }}" @if(request()->routeIs('products.*')) aria-current="page" @endif>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
          <span>Inventory</span>
        </a>

        <a class="nav-link" href="{{ route('stockout.form') }}" @if(request()->routeIs('stockout.*') || request()->routeIs('stockin.*')) aria-current="page" @endif>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7 15 5 5 5-5"/><path d="m7 9 5-5 5 5"/></svg>
          <span>Stock movements</span>
        </a>

        <a class="nav-link" href="{{ route('expenses.index') }}" @if(request()->routeIs('expenses.*')) aria-current="page" @endif>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/></svg>
          <span>Expenses</span>
        </a>

        <a class="nav-link" href="{{ route('reports.index') }}" @if(request()->routeIs('reports.*')) aria-current="page" @endif>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="m19 9-5 5-4-4-3 3"/></svg>
          <span>Profit reports</span>
        </a>
        <a class="nav-link" href="{{ route('audit-logs.index') }}" @if(request()->routeIs('audit-logs.*')) aria-current="page" @endif>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
          <span>Audit logs</span>
        </a>
      </nav>

      <div class="nav-divider"></div>

      <nav class="nav-section" aria-label="System">
        <a class="nav-link" href="{{ route('settings') }}" @if(request()->routeIs('settings')) aria-current="page" @endif>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
          <span>Settings</span>
        </a>
      </nav>

      <div class="sidebar-spacer"></div>

      <div class="sync-card">
        <div class="sync-card-title">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
          <span>All changes synced</span>
        </div>
        <div class="sync-card-desc">Your inventory, up to date on every device.</div>
      </div>

      <div class="store-footer">
        <div>
          <div class="store-name">My store</div>
          <div class="store-role">{{ auth()->user()->name }}</div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="btn btn-ghost btn-sm" title="Sign out">Sign out</button>
        </form>
      </div>
    </aside>

    <div class="main-area">
      <header class="topbar">
        <div class="topbar-left">
          <button type="button" class="mobile-menu-btn" aria-label="Toggle navigation" onclick="document.getElementById('app-sidebar').classList.toggle('is-open')">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
          </button>
          <div class="breadcrumb">
            <span>Workspace</span>
            <span>/</span>
            <strong>My store</strong>
          </div>
        </div>

        <div class="topbar-right">
          <button
            type="button"
            id="theme-toggle"
            class="icon-btn"
            aria-label="Toggle dark mode"
            title="Toggle dark mode"
            onclick="const d=document.documentElement;const next=d.dataset.theme==='dark'?'light':'dark';d.dataset.theme=next;localStorage.setItem('bernice_theme',next);"
          >
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
          </button>
          <div class="date-pill">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
            <span>{{ now()->format('D, d M Y') }}</span>
          </div>
          <div style="position: relative;">
            <button
              type="button"
              class="icon-btn"
              popovertarget="notif-popover"
              aria-label="Low stock notifications ({{ $navLowStock->count() }})"
              title="Low stock notifications"
            >
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
              @if($navLowStock->isNotEmpty())
                <span class="alert-dot" aria-hidden="true"></span>
              @endif
            </button>

            <div
              id="notif-popover"
              popover="auto"
              style="position: fixed; inset: auto; inset-block-start: 64px; inset-inline-end: 24px; inline-size: min(340px, calc(100dvw - 32px)); background: var(--bg-surface); border: 1px solid var(--border); border-radius: 14px; box-shadow: var(--shadow-md); padding: 14px 16px; margin: 0;"
            >
              <div style="display: flex; align-items: center; justify-content: space-between; margin-block-end: 10px;">
                <strong style="font-size: 13.5px;">Stock alerts</strong>
                <span class="badge badge-amber tabular-nums">{{ $navLowStock->count() }}</span>
              </div>

              @forelse($navLowStock->take(5) as $item)
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 8px 0; border-block-end: 1px solid var(--border); font-size: 12.5px;">
                  <div>
                    <div class="cell-primary">{{ $item->name }}</div>
                    <div class="cell-sub">Min: {{ rtrim(rtrim(number_format($item->minimum_stock, 2), '0'), '.') }} {{ $item->unit }}</div>
                  </div>
                  <span class="badge badge-amber tabular-nums">{{ rtrim(rtrim(number_format($item->quantity, 2), '0'), '.') }} left</span>
                </div>
              @empty
                <p class="cell-sub" style="padding: 8px 0;">All products are well stocked.</p>
              @endforelse

              <div style="margin-block-start: 10px; display: flex; justify-content: space-between; align-items: center;">
                <a href="{{ route('products.index') }}" class="text-accent" style="font-size: 12.5px;">Manage inventory →</a>
                <a href="{{ route('settings') }}" class="cell-sub" style="font-size: 12px;">Alert settings</a>
              </div>
            </div>
          </div>
        </div>
      </header>

      <main class="page-body">
        @if(session('success'))
          <div class="flash-banner flash-success" role="status">
            <span>{{ session('success') }}</span>
          </div>
        @endif

        @if($errors->any())
          <div class="flash-banner flash-error" role="alert">
            <div>
              @foreach($errors->all() as $e)
                <div>{{ $e }}</div>
              @endforeach
            </div>
          </div>
        @endif

        @yield('content')
      </main>
    </div>
  </div>
  @stack('scripts')
</body>
</html>
