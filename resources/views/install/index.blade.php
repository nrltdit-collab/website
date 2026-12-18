<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Install — Trust Bridge Funding</title>
<style>
  :root { --navy:#061021; --royal:#1665D8; --line:#e2e8f0; --ok:#047857; --bad:#b91c1c; }
  * { box-sizing:border-box; }
  body { margin:0; font:15px/1.6 system-ui,-apple-system,"Segoe UI",sans-serif; color:var(--navy); background:#f6f8fb; }
  .wrap { max-width:760px; margin:0 auto; padding:40px 20px 64px; }
  h1 { font-size:26px; margin:0 0 6px; }
  .sub { color:#475569; margin:0 0 28px; }
  .card { background:#fff; border:1px solid var(--line); border-radius:14px; padding:22px 24px; margin-bottom:20px; }
  .card h2 { font-size:16px; margin:0 0 14px; }
  table { width:100%; border-collapse:collapse; font-size:14px; }
  td { padding:7px 4px; border-bottom:1px solid #f1f5f9; }
  td:last-child { text-align:right; color:#64748b; }
  .ok { color:var(--ok); font-weight:700; }
  .bad { color:var(--bad); font-weight:700; }
  label { display:block; font-size:13px; font-weight:700; margin:14px 0 5px; }
  input { width:100%; padding:10px 12px; border:1px solid var(--line); border-radius:9px; font-size:15px; background:#fff; }
  input:focus { outline:2px solid var(--royal); border-color:var(--royal); }
  .grid { display:grid; grid-template-columns:1fr 1fr; gap:0 16px; }
  @media (max-width:640px) { .grid { grid-template-columns:1fr; } }
  .hint { font-size:12px; color:#64748b; margin-top:4px; }
  .err { background:#fef2f2; border:1px solid #fecaca; color:var(--bad); border-radius:9px; padding:11px 14px; margin-bottom:16px; font-size:14px; }
  button { margin-top:22px; background:var(--royal); color:#fff; border:0; border-radius:10px; padding:13px 26px; font-size:16px; font-weight:700; cursor:pointer; }
  button[disabled] { background:#94a3b8; cursor:not-allowed; }
  .foot { color:#94a3b8; font-size:12px; margin-top:26px; }
</style>
</head>
<body>
<div class="wrap">
  <h1>Install Trust Bridge Funding</h1>
  <p class="sub">One-time setup. After it finishes this page locks itself automatically.</p>

  @if ($errors->any())
    <div class="err">
      @foreach ($errors->all() as $error)
        <div>{{ $error }}</div>
      @endforeach
    </div>
  @endif

  <div class="card">
    <h2>Server requirements</h2>
    <table>
      @foreach ($checks as $check)
        <tr>
          <td><span class="{{ $check['ok'] ? 'ok' : 'bad' }}">{{ $check['ok'] ? '✔' : '✘' }}</span> {{ $check['label'] }}</td>
          <td>{{ $check['detail'] }}</td>
        </tr>
      @endforeach
    </table>
  </div>

  <form method="POST" action="{{ url('/install') }}">
    <input type="hidden" name="install_token" value="{{ $token }}">

    <div class="card">
      <h2>Site</h2>
      <label for="app_name">Site name</label>
      <input id="app_name" name="app_name" value="{{ old('app_name', $suggestedName) }}" required maxlength="100">
      <label for="app_url">Site URL</label>
      <input id="app_url" name="app_url" value="{{ old('app_url', $suggestedUrl) }}" required maxlength="200">
      <div class="hint">Use the final https:// address (e.g. https://yourdomain.com) — required for secure cookies behind Cloudflare.</div>
    </div>

    <div class="card">
      <h2>Database (from cPanel → MySQL Databases)</h2>
      <div class="grid">
        <div>
          <label for="db_host">Host</label>
          <input id="db_host" name="db_host" value="{{ old('db_host', 'localhost') }}" required maxlength="100">
        </div>
        <div>
          <label for="db_port">Port</label>
          <input id="db_port" name="db_port" value="{{ old('db_port', '3306') }}" required inputmode="numeric">
        </div>
        <div>
          <label for="db_database">Database name</label>
          <input id="db_database" name="db_database" value="{{ old('db_database') }}" required maxlength="64">
        </div>
        <div>
          <label for="db_username">Username</label>
          <input id="db_username" name="db_username" value="{{ old('db_username') }}" required maxlength="64">
        </div>
      </div>
      <label for="db_password">Password</label>
      <input id="db_password" name="db_password" type="password" maxlength="200">
    </div>

    <div class="card">
      <h2>Dashboard administrator</h2>
      <div class="grid">
        <div>
          <label for="admin_name">Name</label>
          <input id="admin_name" name="admin_name" value="{{ old('admin_name', 'Admin') }}" required maxlength="100">
        </div>
        <div>
          <label for="admin_email">Email</label>
          <input id="admin_email" name="admin_email" type="email" value="{{ old('admin_email') }}" required maxlength="190">
        </div>
        <div>
          <label for="admin_password">Password (min 10 characters)</label>
          <input id="admin_password" name="admin_password" type="password" required minlength="10" maxlength="200">
        </div>
        <div>
          <label for="admin_password_confirmation">Confirm password</label>
          <input id="admin_password_confirmation" name="admin_password_confirmation" type="password" required minlength="10" maxlength="200">
        </div>
      </div>
    </div>

    <button type="submit" @disabled(! $allPassed)>Install</button>
    @if (! $allPassed)
      <div class="hint">Fix the failed requirements above to enable the install button.</div>
    @endif
  </form>

  <p class="foot">The installer writes .env, runs the migrations and seeds the site content and admin user.</p>
</div>
</body>
</html>
