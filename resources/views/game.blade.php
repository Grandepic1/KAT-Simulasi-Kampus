<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Campus Survival Simulator</title>
    <link href="https://fonts.googleapis.com/css2?family=Domine:wght@400;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>
        {!! file_get_contents(resource_path('css/app.css')) !!}
    </style>
</head>
<body class="stitch-body">
@if (! $user)
    <main class="auth-screen">
        <section class="auth-hero">
            <div class="auth-hero-art">
                <div class="student-stack">🎓</div>
            </div>
            <div class="auth-hero-copy">
                <h1>Survive your semester.</h1>
                <p>Setiap tugas, ujian, dan secangkir kopi adalah langkah menuju kelulusan. Mulai perjalanan akademismu sekarang.</p>
            </div>
        </section>

        <section class="auth-panel" id="login-panel">
            <div class="auth-logo">
                <span class="material-symbols-outlined">school</span>
                <div>
                    <h1>Campus Survival</h1>
                    <p>Semester Simulator</p>
                </div>
            </div>

            <div class="auth-forms">
                <form class="paper-card login-card" action="{{ route('game.login') }}" method="POST">
                    @csrf
                    <p class="mono-label">LOGIN SAVE</p>
                    <h2>Selamat datang kembali</h2>
                    <label>
                        Username
                        <input name="username" value="{{ old('username') }}" required>
                    </label>
                    <label>
                        Password
                        <input name="password" type="password" required>
                    </label>
                    @if ($errors->any())
                        <p class="form-error">{{ $errors->first() }}</p>
                    @endif
                    <button class="primary-action" type="submit">LOGIN</button>
                </form>

                <form class="paper-card register-card" action="{{ route('game.register') }}" method="POST">
                    @csrf
                    <p class="mono-label">NEW STUDENT</p>
                    <h2>Buat mahasiswa baru</h2>
                    <label>
                        Nama
                        <input name="name" value="{{ old('name') }}" required>
                    </label>
                    <label>
                        Username
                        <input name="username" required>
                    </label>
                    <label>
                        Password
                        <input name="password" type="password" minlength="6" required>
                    </label>
                    <button class="secondary-action" type="submit">REGISTER</button>
                </form>
            </div>
        </section>
    </main>
@else
    <header class="game-topbar">
        <div class="topbar-title">Campus Survival</div>
        <div class="topbar-actions">
            <span class="material-symbols-outlined">notifications</span>
            <span class="material-symbols-outlined">settings</span>
            <form action="{{ route('game.logout') }}" method="POST">
                @csrf
                <button class="avatar-button" type="submit" title="Keluar">{{ strtoupper(substr($user->name, 0, 1)) }}</button>
            </form>
        </div>
    </header>

    <nav class="side-nav">
        <div class="advisor-card">
            <img class="advisor-avatar" src="{{ asset('stitch-campus/game-logo.png') }}" alt="Campus Survival logo">
            <strong id="side-semester">Semester 1</strong>
            <span id="side-week">Week 1 of 16</span>
        </div>

        <div class="side-links">
            <a class="active" href="{{ route('game.gameplay') }}"><span class="material-symbols-outlined">dashboard</span>Dashboard</a>
            <a href="#"><span class="material-symbols-outlined">menu_book</span>Study</a>
            <a href="{{ route('game.statistics') }}"><span class="material-symbols-outlined">analytics</span>Stats</a>
            <a href="{{ route('game.leaderboard') }}"><span class="material-symbols-outlined">emoji_events</span>Leaderboard</a>
            <a href="{{ route('game.menu') }}"><span class="material-symbols-outlined">home</span>Menu</a>
        </div>

        <div class="side-start">
            <label>
                Jurusan
                <select id="major-select">
                    @foreach (array_keys($majors) as $major)
                        <option value="{{ $major }}">{{ $major }}</option>
                    @endforeach
                </select>
            </label>
            <button class="study-now" id="start-game" type="button">Semester Baru</button>
        </div>
    </nav>

    <main class="game-canvas" id="campus-game">
        <section class="progress-card">
            <div class="progress-copy">
                <div>
                    <h1 id="week-title">Minggu 1 / 16</h1>
                    <p id="week-subtitle">Ujian Tengah Semester Semakin Dekat</p>
                </div>
                <span id="progress-percent">Progress: 0%</span>
            </div>
            <div class="semester-meter">
                <div id="semester-meter-fill"></div>
            </div>
        </section>

        <section class="status-row" id="stats-grid"></section>

        <section class="content-split">
            <div class="assignments-column">
                <h2 class="section-title blue-title">TUGAS AKTIF</h2>
                <div class="task-list" id="assignment-list"></div>
            </div>

            <aside class="events-column">
                <h2 class="section-title gold-title">EVENT TERBARU</h2>
                <div class="event-feed" id="event-feed">
                    <article class="event-feed-card">
                        <span class="material-symbols-outlined danger">campaign</span>
                        <div>
                            <strong>Belum ada event</strong>
                            <p>Akhiri minggu untuk memunculkan event acak.</p>
                        </div>
                    </article>
                </div>
            </aside>
        </section>

        <section class="activity-section">
            <h2>PILIH AKTIVITAS</h2>
            <div class="activity-grid" id="action-grid"></div>
        </section>

        <section class="activity-log paper-card">
            <h3><span class="material-symbols-outlined">history</span>Activity Log</h3>
            <div id="history-list"></div>
        </section>

        <section class="ranking-strip">
            <div class="paper-card">
                <h3>Papan Peringkat</h3>
                <ol id="leaderboard-list"></ol>
            </div>
            <div class="paper-card">
                <h3>Achievement</h3>
                <div id="achievement-list"></div>
            </div>
        </section>

        <div class="week-footer">
            <p id="toast-message" role="status"></p>
            <span class="ap-chip" id="ap-chip">AP 0 / 10</span>
            <button class="secondary-action" id="end-week" type="button">Akhiri Minggu</button>
        </div>
    </main>

    <nav class="mobile-bottom-nav">
        <a class="active" href="{{ route('game.gameplay') }}"><span class="material-symbols-outlined">home</span>Home</a>
        <a href="{{ route('game.statistics') }}"><span class="material-symbols-outlined">analytics</span>Stats</a>
        <a href="{{ route('game.leaderboard') }}"><span class="material-symbols-outlined">emoji_events</span>Ranks</a>
        <a href="{{ route('game.menu') }}"><span class="material-symbols-outlined">account_circle</span>Menu</a>
    </nav>
@endif

<div class="modal-backdrop" id="event-modal" hidden>
    <section class="event-modal-card" role="dialog" aria-modal="true" aria-labelledby="event-title">
        <header>
            <span class="material-symbols-outlined">warning</span>
            <div>
                <h2 id="event-title">Quiz Dadakan</h2>
                <p>ACADEMIC EVENT DETECTED</p>
            </div>
        </header>
        <div class="event-modal-body">
            <p id="event-description"></p>
            <div class="event-options">
                <button class="event-choice" data-choice="a" type="button"></button>
                <button class="event-choice" data-choice="b" type="button"></button>
            </div>
        </div>
    </section>
</div>

<script>
    window.CAMPUS_GAME = {!! Illuminate\Support\Js::from([
        'authenticated' => (bool) $user,
        'save' => $save,
        'leaderboard' => $leaderboard,
        'routes' => [
            'state' => route('game.state'),
            'start' => route('game.start'),
            'action' => url('/game/action/__ACTIVITY__'),
            'endWeek' => route('game.end-week'),
            'resolveEvent' => route('game.resolve-event'),
        ],
    ]) !!};
</script>
<script>
    {!! file_get_contents(resource_path('js/app.js')) !!}
</script>
</body>
</html>
