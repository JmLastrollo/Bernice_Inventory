<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign in | bernice</title>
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
  <style>
    body {
      min-block-size: 100dvh;
      display: grid;
      place-items: center;
      padding: 24px;
      background:
        radial-gradient(circle at 15% 15%, rgba(13, 122, 102, 0.10), transparent 45%),
        radial-gradient(circle at 85% 85%, rgba(13, 122, 102, 0.08), transparent 45%),
        var(--bg-app);
    }
    .login-shell {
      inline-size: min(880px, 100%);
      display: grid;
      grid-template-columns: 1fr 1.05fr;
      background: var(--bg-surface);
      border: 1px solid var(--border);
      border-radius: 22px;
      overflow: hidden;
      box-shadow: 0 24px 60px rgba(16, 24, 40, 0.12), 0 6px 18px rgba(13, 122, 102, 0.08);
    }
    .login-aside {
      background: linear-gradient(155deg, #0d7a66 0%, #095849 100%);
      color: #ffffff;
      padding: 42px 36px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      position: relative;
      overflow: hidden;
    }
    .login-aside::after {
      content: "";
      position: absolute;
      inset-inline-end: -60px;
      inset-block-end: -60px;
      inline-size: 220px;
      block-size: 220px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.07);
      pointer-events: none;
    }
    .login-brand {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .login-brand-badge {
      background: rgba(255, 255, 255, 0.96);
      border-radius: 12px;
      padding: 6px;
      display: grid;
      place-items: center;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
    }
    .login-brand img {
      block-size: 38px;
      inline-size: 38px;
      object-fit: contain;
    }
    .login-aside-title {
      font-size: 24px;
      font-weight: 700;
      line-height: 1.25;
      letter-spacing: -0.02em;
      margin: 28px 0 10px;
    }
    .login-aside-copy {
      font-size: 13.5px;
      line-height: 1.6;
      color: rgba(255, 255, 255, 0.84);
      margin: 0 0 24px;
    }
    .login-features {
      display: grid;
      gap: 10px;
      font-size: 13px;
      color: rgba(255, 255, 255, 0.92);
    }
    .login-feature {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .login-feature-dot {
      inline-size: 20px;
      block-size: 20px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.16);
      display: grid;
      place-items: center;
      font-size: 11px;
      flex-shrink: 0;
    }
    .login-form-panel {
      padding: 44px 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .login-title {
      margin: 0;
      font-size: 23px;
      font-weight: 700;
      letter-spacing: -0.02em;
    }
    .login-sub {
      margin: 6px 0 26px;
      font-size: 13.5px;
      color: var(--text-muted);
    }
    .pw-wrap {
      position: relative;
    }
    .pw-toggle {
      position: absolute;
      inset-inline-end: 10px;
      inset-block-start: 50%;
      transform: translateY(-50%);
      border: 0;
      background: transparent;
      color: var(--text-muted);
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      padding: 4px 6px;
    }
    @media (max-width: 740px) {
      .login-shell { grid-template-columns: 1fr; }
      .login-aside { padding: 28px 24px; }
      .login-form-panel { padding: 30px 24px; }
    }
  </style>
</head>
<body>
  <main class="login-shell">
    <section class="login-aside">
      <div>
        <div class="login-brand">
          <div class="login-brand-badge">
            <img src="{{ asset('images/bernice-logo.png') }}" alt="BERNICE logo">
          </div>
          <div>
            <div style="font-size: 20px; font-weight: 700; letter-spacing: -0.02em; line-height: 1.1;">bernice</div>
            <div style="font-size: 10.5px; color: rgba(255,255,255,0.78); font-weight: 600; letter-spacing: 0.06em; text-transform: uppercase;">Construction &amp; Supplies Trading</div>
          </div>
        </div>

        <h2 class="login-aside-title">Your business,<br>in clear view.</h2>
        <p class="login-aside-copy">Track hardware &amp; construction supplies, monitor daily sales and gross profit, and get instant low-stock email alerts.</p>
      </div>

      <div class="login-features">
        <div class="login-feature"><span class="login-feature-dot">✓</span><span>Real-time stock &amp; low-stock alerts</span></div>
        <div class="login-feature"><span class="login-feature-dot">✓</span><span>Automatic gross &amp; net profit tracking</span></div>
        <div class="login-feature"><span class="login-feature-dot">✓</span><span>Excel &amp; PDF profit report exports</span></div>
      </div>
    </section>

    <section class="login-form-panel">
      <h1 class="login-title">Welcome back</h1>
      <p class="login-sub">Sign in to your account to continue.</p>

      @if($errors->any())
        <div class="flash-banner flash-error" role="alert" style="margin-block-end: 18px;">
          <span>{{ $errors->first() }}</span>
        </div>
      @endif

      <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <div class="form-group">
          <label class="form-label" for="email">Email address</label>
          <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="you@example.com" autocomplete="email" required autofocus>
        </div>
        <div class="form-group" style="margin-block-end: 22px;">
          <label class="form-label" for="password">Password</label>
          <div class="pw-wrap">
            <input id="password" type="password" name="password" class="form-control" placeholder="••••••••" autocomplete="current-password" style="padding-inline-end: 58px;" required>
            <button type="button" class="pw-toggle" onclick="const p=document.getElementById('password');const s=p.type==='password';p.type=s?'text':'password';this.textContent=s?'Hide':'Show';">Show</button>
          </div>
        </div>
        <button type="submit" class="btn btn-primary btn-block" style="padding: 12px 16px; font-size: 14.5px;">Sign in</button>
      </form>
    </section>
  </main>
</body>
</html>
