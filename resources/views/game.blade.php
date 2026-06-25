<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Campus Survival Simulator</title>
    <style>
        {!! file_get_contents(resource_path('css/app.css')) !!}
    </style>
</head>
<body>
    <main class="game-shell" id="campus-game">
        <section class="hero-band">
            <nav class="topbar">
                <a class="brand-mark" href="{{ route('game.index') }}" aria-label="Campus Survival Simulator">
                    <span class="brand-icon">CSS</span>
                    <span>
                        <strong>Campus Survival</strong>
                        <small>Simulator</small>
                    </span>
                </a>

                @if ($user)
                    <form action="{{ route('game.logout') }}" method="POST">
                        @csrf
                        <button class="ghost-button" type="submit">Keluar</button>
                    </form>
                @else
                    <a class="ghost-button" href="#login-panel">Masuk</a>
                @endif
            </nav>

            <div class="hero-grid">
                <div class="hero-copy">
                    <p class="eyebrow">Semester survival board</p>
                    <h1>Campus Survival Simulator</h1>
                    <p>Kelola IPK, energi, stress, uang, relasi, event dadakan, dan deadline tugas selama 16 minggu.</p>
                </div>

                <div class="hero-card notebook-card gold-spine">
                    <span class="paper-label">Minggu 1 / 16</span>
                    <h2>Target Semester</h2>
                    <p>Lulus dengan IPK tinggi tanpa burnout, krisis uang, atau deadline yang meledak di akhir minggu.</p>
                    <div class="mini-stats">
                        <span>IPK 3.00</span>
                        <span>Energi 100</span>
                        <span>Stress 20</span>
                    </div>
                </div>
            </div>
        </section>

        @if (! $user)
            <section class="auth-layout" id="login-panel">
                <form class="notebook-card auth-card" action="{{ route('game.login') }}" method="POST">
                    @csrf
                    <p class="paper-label">Login</p>
                    <h2>Lanjutkan Save</h2>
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
                    <button class="primary-button" type="submit">Masuk Game</button>
                </form>

                <form class="notebook-card auth-card blue-spine" action="{{ route('game.register') }}" method="POST">
                    @csrf
                    <p class="paper-label">Register</p>
                    <h2>Buat Mahasiswa</h2>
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
                    <button class="primary-button gold-button" type="submit">Daftar</button>
                </form>
            </section>
        @else
            <section class="game-board">
                <aside class="sidebar notebook-card blue-spine">
                    <p class="paper-label">Player</p>
                    <h2>{{ $user->name }}</h2>
                    <p class="muted-text">Atur action point setiap minggu. Event akan muncul saat kamu mengakhiri minggu.</p>

                    <div class="start-panel">
                        <label>
                            Jurusan
                            <select id="major-select">
                                @foreach (array_keys($majors) as $major)
                                    <option value="{{ $major }}">{{ $major }}</option>
                                @endforeach
                            </select>
                        </label>
                        <button class="primary-button" id="start-game" type="button">Semester Baru</button>
                    </div>

                    <div class="leaderboard-block">
                        <div class="section-heading">
                            <p class="paper-label">Ranking</p>
                            <h3>Leaderboard</h3>
                        </div>
                        <ol class="leaderboard-list" id="leaderboard-list"></ol>
                    </div>

                    <div class="leaderboard-block">
                        <div class="section-heading">
                            <p class="paper-label">Bonus</p>
                            <h3>Achievement</h3>
                        </div>
                        <div class="leaderboard-list" id="achievement-list"></div>
                    </div>
                </aside>

                <section class="main-panel">
                    <div class="dashboard notebook-card">
                        <div class="dashboard-header">
                            <div>
                                <p class="paper-label">Dashboard</p>
                                <h2 id="week-title">Belum ada save</h2>
                            </div>
                            <span class="ap-chip" id="ap-chip">AP 0 / 10</span>
                        </div>

                        <div class="stats-grid" id="stats-grid"></div>
                    </div>

                    <div class="action-grid" id="action-grid"></div>

                    <div class="lower-grid">
                        <section class="notebook-card gold-spine">
                            <div class="section-heading">
                                <p class="paper-label">Deadline</p>
                                <h3>Planner Tugas</h3>
                            </div>
                            <div class="assignment-list" id="assignment-list"></div>
                        </section>

                        <section class="notebook-card blue-spine">
                            <div class="section-heading">
                                <p class="paper-label">Logbook</p>
                                <h3>Catatan Semester</h3>
                            </div>
                            <div class="history-list" id="history-list"></div>
                        </section>
                    </div>

                    <div class="week-actions">
                        <p id="toast-message" role="status"></p>
                        <button class="primary-button gold-button" id="end-week" type="button">Akhiri Minggu</button>
                    </div>
                </section>
            </section>
        @endif
    </main>

    <div class="modal-backdrop" id="event-modal" hidden>
        <section class="event-card notebook-card gold-spine" role="dialog" aria-modal="true" aria-labelledby="event-title">
            <p class="paper-label">Event Mingguan</p>
            <h2 id="event-title"></h2>
            <p id="event-description"></p>
            <div class="event-options">
                <button class="option-button" data-choice="a" type="button"></button>
                <button class="option-button" data-choice="b" type="button"></button>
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
