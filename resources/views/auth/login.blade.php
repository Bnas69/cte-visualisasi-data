<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - CTE Visualisasi Data</title>
    @vite(['resources/js/app.js'])
</head>
<body class="login-page">
    <main class="login-wrapper">
        <div class="login-card">
            <div class="mb-4 text-center">
                <div class="login-badge mx-auto mb-3">CTE</div>
                <h1 class="h4 fw-bold mb-1">Login Dashboard</h1>
                <p class="text-muted mb-0">Masuk untuk melihat visualisasi data penjualan.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="admin@cte.test"
                        required
                        autofocus
                    >
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="password"
                        required
                    >
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>

            <div class="login-help mt-4">
                <div class="small text-muted">Akun default</div>
                <div class="small"><strong>Email:</strong> admin@cte.test</div>
                <div class="small"><strong>Password:</strong> password</div>
            </div>
        </div>
    </main>
</body>
</html>
