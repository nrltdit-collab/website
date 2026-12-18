<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Reset admin password — Trust Bridge Funding</title>
<style>
  :root { --navy:#061021; --royal:#1665D8; --line:#e2e8f0; --ok:#047857; --bad:#b91c1c; }
  * { box-sizing:border-box; }
  body { margin:0; font:15px/1.6 system-ui,-apple-system,"Segoe UI",sans-serif; color:var(--navy); background:#f6f8fb; }
  .wrap { max-width:760px; margin:0 auto; padding:40px 20px 64px; }
  h1 { font-size:26px; margin:0 0 6px; }
  .sub { color:#475569; margin:0 0 28px; }
  .card { background:#fff; border:1px solid var(--line); border-radius:14px; padding:22px 24px; margin-bottom:20px; }
  .card h2 { font-size:16px; margin:0 0 14px; }
  .ok { color:var(--ok); font-weight:700; }
  .bad { color:var(--bad); font-weight:700; }
  label { display:block; font-size:13px; font-weight:700; margin:14px 0 5px; }
  input { width:100%; padding:10px 12px; border:1px solid var(--line); border-radius:9px; font-size:15px; background:#fff; }
  input:focus { outline:2px solid var(--royal); border-color:var(--royal); }
  .hint { font-size:12px; color:#64748b; margin-top:4px; }
  .err { background:#fef2f2; border:1px solid #fecaca; color:var(--bad); border-radius:9px; padding:11px 14px; margin-bottom:16px; font-size:14px; }
  .good { background:#f0fdf4; border:1px solid #bbf7d0; color:var(--ok); border-radius:9px; padding:11px 14px; margin-bottom:16px; font-size:14px; }
  button { margin-top:22px; background:var(--royal); color:#fff; border:0; border-radius:10px; padding:13px 26px; font-size:16px; font-weight:700; cursor:pointer; }
  .foot { color:#94a3b8; font-size:12px; margin-top:26px; }
</style>
</head>
<body>
<div class="wrap">
  <h1>Reset admin password</h1>
  <p class="sub">Recovery mode is active (the <code>reset-admin</code> file is present). Choose the dashboard account and set a new password. The recovery file is removed automatically after a successful reset.</p>

  @if ($errors->any())
    <div class="err">
      @foreach ($errors->all() as $error)
        <div>{{ $error }}</div>
      @endforeach
    </div>
  @endif

  @if (! empty($success))
    <div class="good">Password updated. You can sign in at <a href="{{ url('/login') }}">{{ url('/login') }}</a>. The recovery file has been removed.</div>
  @else
    <form method="POST" action="{{ url('/install') }}">
      <input type="hidden" name="install_token" value="{{ $token }}">
      <input type="hidden" name="mode" value="reset-admin">

      <div class="card">
        <h2>Dashboard account</h2>
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ $form['email'] }}" required maxlength="190">

        <label for="password">New password (min 10 characters)</label>
        <input id="password" name="password" type="password" required minlength="10" maxlength="200" value="Password@99@">
        <div class="hint">Pre-filled with the default Password@99@ — clear it to type your own, or keep it.</div>

        <label for="password_confirmation">Confirm new password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" required minlength="10" maxlength="200" value="Password@99@">

        <button type="submit">Update password</button>
      </div>
    </form>
  @endif

  <p class="foot">Recovery mode turns itself off after a successful reset or after 24 hours.</p>
</div>
</body>
</html>
