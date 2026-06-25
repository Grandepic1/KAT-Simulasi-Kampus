<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Campus Survival Simulator</title>
    <link href="https://fonts.googleapis.com/css2?family=Domine:wght@400;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>{!! file_get_contents(resource_path('css/app.css')) !!}</style>
</head>
<body>
    <main class="stitch-login-page">
        <section class="stitch-login-hero">
            <img src="{{ asset('stitch-campus/hero-illustration.png') }}" alt="Campus Survival illustration">
            <div class="stitch-login-overlay">
                <h1>Survive your semester.</h1>
                <p>Setiap tugas, ujian, dan secangkir kopi adalah langkah menuju kelulusan. Mulai perjalanan akademismu sekarang.</p>
            </div>
        </section>

        <section class="stitch-login-form paper-texture">
            <img class="stitch-logo-large" src="{{ asset('stitch-campus/game-logo.png') }}" alt="Campus Survival Simulator logo">
            <h2>Welcome Back</h2>
            <p class="mono-label">LOGIN TO CONTINUE</p>

            <form class="stitch-form" action="{{ route('game.login') }}" method="POST">
                @csrf
                <label>
                    <span>Username</span>
                    <div class="stitch-input">
                        <span class="material-symbols-outlined">person</span>
                        <input name="username" value="{{ old('username') }}" placeholder="student_id" required>
                    </div>
                </label>
                <label>
                    <span>Password</span>
                    <div class="stitch-input">
                        <span class="material-symbols-outlined">lock</span>
                        <input name="password" type="password" placeholder="••••••••" required>
                    </div>
                </label>

                @if ($errors->any())
                    <p class="form-error">{{ $errors->first() }}</p>
                @endif

                <button class="stitch-primary-wide" type="submit">
                    <span>LOGIN</span>
                    <span class="material-symbols-outlined">directions_run</span>
                </button>
            </form>

            <p class="auth-switch">Belum punya akun? <a href="{{ route('register') }}">Register mahasiswa baru</a></p>
        </section>
    </main>
</body>
</html>
