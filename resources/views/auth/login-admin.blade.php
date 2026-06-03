<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style>body{font-family:system-ui,sans-serif;background:#f7f7f7;color:#111;margin:0;display:flex;align-items:center;justify-content:center;height:100vh}.card{background:#fff;padding:2rem;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,.08);width:100%;max-width:420px}.card h1{margin:0 0 1rem;font-size:1.5rem}.card form{display:grid;gap:1rem}.card input{width:100%;padding:.9rem 1rem;border:1px solid #d1d5db;border-radius:8px;font-size:1rem}.card button{width:100%;padding:.95rem 1rem;border:none;background:#111;color:#fff;font-weight:700;border-radius:8px;cursor:pointer}.card .links{display:flex;justify-content:space-between;font-size:.9rem;color:#6b7280}.card .error{color:#b91c1c;font-size:.95rem}</style>
</head>
<body>
    <main class="card">
        <h1>Admin login</h1>

        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.admin.submit') }}">
            @csrf
            <label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required autofocus>
            </label>

            <label>
                <input type="password" name="password" placeholder="Password" required>
            </label>

            <button type="submit">Sign in as admin</button>
        </form>

        <div class="links">
            <a href="{{ route('login.user') }}">User login</a>
            <a href="{{ route('login') }}">Back</a>
        </div>
    </main>
</body>
</html>
