<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Selection</title>
    <style>body{font-family:system-ui,sans-serif;background:#f7f7f7;color:#111;margin:0;display:flex;align-items:center;justify-content:center;height:100vh}.card{background:#fff;padding:2rem 2.5rem;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,.08);max-width:360px;width:100%}.card h1{margin:0 0 1.5rem;font-size:1.5rem}.card a{display:block;text-decoration:none;color:#fff;background:#1f2937;padding:.9rem 1.2rem;border-radius:8px;text-align:center;font-weight:600;margin-bottom:.75rem}.card a.secondary{background:#6b7280}.card p{margin:.5rem 0 0;font-size:.95rem;color:#6b7280}</style>
</head>
<body>
    <main class="card">
        <h1>Choose a login page</h1>
        <a href="{{ route('login.user') }}">User login</a>
        <a href="{{ route('login.admin') }}" class="secondary">Admin login</a>
        <p>Use separate login pages for user and admin access.</p>
    </main>
</body>
</html>
