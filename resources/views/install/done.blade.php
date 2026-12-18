<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Installed — Trust Bridge Funding</title>
<style>
  :root { --navy:#061021; --royal:#1665D8; --line:#e2e8f0; --ok:#047857; }
  * { box-sizing:border-box; }
  body { margin:0; font:15px/1.6 system-ui,-apple-system,"Segoe UI",sans-serif; color:var(--navy); background:#f6f8fb; }
  .wrap { max-width:760px; margin:0 auto; padding:40px 20px 64px; }
  h1 { font-size:26px; margin:0 0 6px; }
  .sub { color:#475569; margin:0 0 28px; }
  .card { background:#fff; border:1px solid var(--line); border-radius:14px; padding:22px 24px; margin-bottom:20px; }
  .card h2 { font-size:16px; margin:0 0 14px; }
  ul { margin:0; padding-left:20px; }
  li { margin:8px 0; }
  .ok { color:var(--ok); font-weight:700; }
  a.btn { display:inline-block; background:var(--royal); color:#fff; text-decoration:none; border-radius:10px; padding:12px 24px; font-weight:700; margin-top:8px; }
  code { background:#f1f5f9; padding:2px 7px; border-radius:6px; font-size:13px; }
</style>
</head>
<body>
<div class="wrap">
  <h1><span class="ok">✔</span> Installation complete</h1>
  <p class="sub">The site is ready. This installer is now locked and cannot run again.</p>

  <div class="card">
    <h2>Next steps</h2>
    <ul>
      <li>Sign in at <a href="{{ $appUrl }}/login">{{ $appUrl }}/login</a> with <strong>{{ $adminEmail }}</strong> and the password <strong style="user-select:all">{{ $adminPassword }}</strong>.</li>
      <li><strong style="color:#b91c1c">Change this password right after your first login</strong> (dashboard → your profile) — it is a known default.</li>
      <li>If login ever rejects the password: create an empty file <code>laravel-app/storage/reset-admin</code> in File Manager, open <code>/install</code>, and set a new password — the file removes itself afterwards.</li>
      <li>Check the public site at <a href="{{ $appUrl }}">{{ $appUrl }}</a>.</li>
      <li>If you use Cloudflare, set SSL mode to <strong>Full (strict)</strong> and leave HTML caching off (the site handles its own page cache).</li>
    </ul>
    <a class="btn" href="{{ $appUrl }}/login">Go to the dashboard login</a>
  </div>

  <div class="card">
    <h2>What was configured</h2>
    <ul>
      <li><code>.env</code> written with a generated application key and production settings.</li>
      <li>Database tables created and seeded (site content + funding options + industries + blog).</li>
      <li>Administrator account created for the email above.</li>
    </ul>
  </div>
</div>
</body>
</html>
