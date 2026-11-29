@extends('layouts.app')

@section('title', 'Settings')

@section('content')
<div class="page-header">
  <div>
    <h1 class="page-title">Settings</h1>
    <p class="page-subtitle">Keep your store preferences and business data in order.</p>
  </div>
  <div class="page-actions">
    <button type="submit" form="general-settings-form" class="btn btn-primary">Save changes</button>
  </div>
</div>

<div class="tabs">
  <div class="tablist" role="tablist" aria-label="Settings sections">
    <button type="button" role="tab" id="tab-general" aria-selected="true" class="tab-btn">General</button>
    <button type="button" role="tab" id="tab-alerts" aria-selected="false" class="tab-btn">Stock alerts</button>
    <button type="button" role="tab" id="tab-backup" aria-selected="false" class="tab-btn">Backup &amp; sync</button>
  </div>

  <div role="tabpanel" aria-labelledby="tab-general" tabindex="0">
    <div class="card card-pad" style="max-inline-size: 720px;">
      <h2 class="card-title">Store profile</h2>
      <p class="card-subtitle" style="margin-block-end: 18px;">Basic workspace details for {{ auth()->user()->name }}.</p>
      <form id="general-settings-form" method="POST" action="{{ route('settings.profile') }}">
        @csrf
        <div class="form-row-2">
          <div class="form-group">
            <label class="form-label" for="account_name">Account name</label>
            <input id="account_name" name="name" class="form-control" value="{{ old('name', auth()->user()->name) }}" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="currency">Currency</label>
            <input id="currency" class="form-control" value="PHP (₱)" readonly>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label" for="owner_email">Account email (used for alerts)</label>
          <input id="owner_email" type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email) }}" required>
        </div>
        <div style="margin-block-start: 16px;">
          <button type="submit" class="btn btn-primary">Save account details</button>
        </div>
      </form>
    </div>
  </div>

  <div role="tabpanel" aria-labelledby="tab-alerts" hidden="until-found">
    <div class="split-main-side">
      <section class="card card-pad">
        <h2 class="card-title">Email stock alerts</h2>
        <p class="card-subtitle" style="margin-block-end: 18px;">Automatically send an email alert to the registered account email when a sale drops a product at or below its minimum stock threshold.</p>

        <form method="POST" action="{{ route('settings.alerts') }}">
          @csrf
          <div style="display: flex; align-items: center; justify-content: space-between; padding: 14px 0; border-block-end: 1px solid var(--border); margin-block-end: 16px;">
            <div>
              <div class="cell-primary">Enable email stock alerts</div>
              <div class="cell-sub">Send alert when stock reaches minimum threshold.</div>
            </div>
            <label class="toggle-switch">
              <input type="checkbox" name="email_enabled" value="1" @checked($emailEnabled ?? true) aria-label="Enable email stock alerts">
              <span class="toggle-slider"></span>
            </label>
          </div>

          <div class="form-group">
            <label class="form-label" for="email_recipient">Alert recipient email</label>
            <input id="email_recipient" type="email" name="email_recipient" class="form-control" value="{{ old('email_recipient', $customRecipient ?? '') }}" placeholder="{{ auth()->user()->email }}">
            <div class="cell-sub" style="margin-block-start: 6px;">Currently sending to <strong>{{ $emailRecipient ?? auth()->user()->email }}</strong>. Enter any email above to override, or leave blank to use your registered email.</div>
          </div>

          <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-block-start: 16px;">
            <button type="submit" class="btn btn-primary">Save alert settings</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Edit product thresholds</a>
          </div>
        </form>
      </section>

      <aside class="card card-pad">
        <h2 class="card-title" style="margin-block-end: 8px;">Email gateway</h2>
        <span class="badge {{ ($mailer ?? 'log') !== 'log' ? 'badge-green' : 'badge-slate' }}" style="margin-block-end: 14px;">
          Mailer: {{ strtoupper($mailer ?? 'log') }}
        </span>
        <p class="cell-sub" style="margin-block-end: 16px;">
          Uses Laravel's <code>log</code> mailer by default (writes emails to <code>storage/logs/laravel.log</code>). Set <code>MAIL_MAILER=smtp</code> with your SMTP credentials in <code>.env</code> to send live emails.
        </p>
        <form method="POST" action="{{ route('settings.test-alert') }}">
          @csrf
          <button type="submit" class="btn btn-secondary btn-block">Send test email alert</button>
        </form>
      </aside>
    </div>
  </div>

  <div role="tabpanel" aria-labelledby="tab-backup" hidden="until-found">
    <div class="split-main-side">
      <section class="card card-pad">
        <div class="card-header">
          <div>
            <h2 class="card-title">Database backup</h2>
            <p class="card-subtitle">Protect your inventory, sales, and profit records.</p>
          </div>
        </div>

        <div style="display: flex; align-items: center; justify-content: space-between; padding: 14px 0; border-block-end: 1px solid var(--border);">
          <div>
            <div class="cell-primary">Automatic local backup</div>
            <div class="cell-sub">Save a backup on this device after each change.</div>
          </div>
          <label class="toggle-switch">
            <input type="checkbox" checked aria-label="Automatic local backup">
            <span class="toggle-slider"></span>
          </label>
        </div>

        <div style="display: flex; align-items: center; justify-content: space-between; padding: 14px 0;">
          <div>
            <div class="cell-primary">Backup notifications</div>
            <div class="cell-sub">Show backup status updates after changes.</div>
          </div>
          <label class="toggle-switch">
            <input type="checkbox" checked aria-label="Backup notifications">
            <span class="toggle-slider"></span>
          </label>
        </div>
      </section>

      <aside class="card card-pad">
        <h2 class="card-title" style="margin-block-end: 10px;">Connection &amp; sync</h2>
        <span class="badge badge-green" style="margin-block-end: 16px;">Connected · Local MySQL</span>
        <div class="calc-row">
          <span>Database</span>
          <strong>{{ config('database.connections.mysql.database') }}</strong>
        </div>
        <div class="calc-row" style="margin-block-end: 16px;">
          <span>Last checked</span>
          <strong>{{ now()->format('g:i A') }}</strong>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-block">Return to overview</a>
      </aside>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
  const tabs = Array.from(document.querySelectorAll('[role="tab"]'));
  const panels = Array.from(document.querySelectorAll('[role="tabpanel"]'));

  function selectTab(target) {
    tabs.forEach((tab) => {
      const active = tab === target;
      tab.setAttribute('aria-selected', String(active));
    });
    panels.forEach((panel) => {
      const match = panel.getAttribute('aria-labelledby') === target.id;
      if (match) {
        panel.removeAttribute('hidden');
        panel.setAttribute('tabindex', '0');
      } else {
        panel.hidden = 'until-found';
        panel.removeAttribute('tabindex');
      }
    });
  }

  tabs.forEach((tab, idx) => {
    tab.addEventListener('click', () => selectTab(tab));
    tab.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowRight') {
        const next = tabs[(idx + 1) % tabs.length];
        next.focus();
        selectTab(next);
      } else if (e.key === 'ArrowLeft') {
        const prev = tabs[(idx - 1 + tabs.length) % tabs.length];
        prev.focus();
        selectTab(prev);
      }
    });
  });

  panels.forEach((panel) => {
    panel.addEventListener('beforematch', () => {
      const tab = document.getElementById(panel.getAttribute('aria-labelledby'));
      if (tab) selectTab(tab);
    });
  });
})();
</script>
@endpush
