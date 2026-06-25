<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - Campus Survival Simulator</title>
    <link href="https://fonts.googleapis.com/css2?family=Domine:wght@400;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>{!! file_get_contents(resource_path('css/app.css')) !!}</style>
</head>
<body class="register-body">
    <main class="stitch-register-page paper-texture">
        <section class="register-card-exact">
            <img src="{{ asset('stitch-campus/game-logo.png') }}" alt="Campus Survival Simulator logo">
            <p class="mono-label">NEW STUDENT PROFILE</p>
            <h1>Buat Akun Mahasiswa</h1>
            <p class="register-copy">Siapkan identitasmu sebelum masuk ke semester survival 16 minggu.</p>

            <form class="stitch-form" action="{{ route('game.register') }}" method="POST">
                @csrf
                <label>
                    <span>Nama Lengkap</span>
                    <div class="stitch-input">
                        <span class="material-symbols-outlined">badge</span>
                        <input name="name" value="{{ old('name') }}" placeholder="Nama mahasiswa" required>
                    </div>
                </label>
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
                        <input name="password" type="password" placeholder="Minimal 6 karakter" minlength="6" required>
                    </div>
                </label>

                @if ($errors->any())
                    <p class="form-error">{{ $errors->first() }}</p>
                @endif

                <button class="stitch-primary-wide" type="submit">
                    <span class="material-symbols-outlined">how_to_reg</span>
                    <span>REGISTER</span>
                </button>
            </form>

            <p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></p>
        </section>
    </main>
</body>
</html>
