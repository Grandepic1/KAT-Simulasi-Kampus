<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Campus Survival - Main Menu</title>
    <link href="https://fonts.googleapis.com/css2?family=Domine:wght@400;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>{!! file_get_contents(resource_path('css/app.css')) !!}</style>
</head>
<body class="menu-body paper-grid">
    <header class="menu-topbar">
        <div>
            <h1>Campus Survival</h1>
            <span>Semester Simulator</span>
        </div>
        <div class="menu-user">
            <img src="{{ asset('stitch-campus/game-logo.png') }}" alt="User Avatar">
            <span>{{ $user->name }}</span>
            <form action="{{ route('game.logout') }}" method="POST">@csrf<button type="submit" class="icon-button"><span class="material-symbols-outlined">logout</span></button></form>
        </div>
    </header>

    <main class="menu-main">
        <section class="continue-card">
            <div class="school-watermark"><span class="material-symbols-outlined">school</span></div>
            <div class="continue-content">
                <h2>Semester {{ $save ? 1 : 1 }}, Week {{ $save['week'] ?? 1 }} / 16</h2>
                <div class="menu-progress"><div style="width: {{ $save ? round((($save['week'] - 1) / 16) * 100) : 0 }}%"></div></div>
                <div class="continue-meta">
                    <span>{{ $save ? 'Midterms Approaching' : 'Belum ada save aktif' }}</span>
                    <span>{{ $save ? round((($save['week'] - 1) / 16) * 100) : 0 }}% Selesai</span>
                </div>
            </div>
            <a class="continue-button" href="{{ route('game.gameplay') }}">
                <span class="material-symbols-outlined">play_arrow</span>
                CONTINUE GAME
            </a>
        </section>

        <section class="menu-grid">
            <a class="menu-tile" href="{{ route('game.gameplay') }}">
                <span class="tile-icon blue"><span class="material-symbols-outlined">school</span></span>
                <strong>New Game</strong>
            </a>
            <a class="menu-tile" href="{{ route('game.statistics') }}">
                <span class="tile-icon gold"><span class="material-symbols-outlined">bar_chart</span></span>
                <strong>Statistics</strong>
            </a>
            <a class="menu-tile" href="{{ route('game.ending') }}">
                <span class="tile-icon blue"><span class="material-symbols-outlined">star</span></span>
                <strong>Achievements</strong>
            </a>
            <a class="menu-tile" href="{{ route('game.leaderboard') }}">
                <span class="tile-icon gold"><span class="material-symbols-outlined">emoji_events</span></span>
                <strong>Leaderboard</strong>
            </a>
        </section>

        <aside class="menu-side-card">
            <h3>Game Stats</h3>
            <div><span class="material-symbols-outlined">sports_esports</span><strong>{{ $save ? '1' : '0' }}</strong><small>Active Save</small></div>
            <div><span class="material-symbols-outlined">grade</span><strong>{{ $save ? number_format($save['gpa'], 2) : '3.00' }}</strong><small>Current GPA</small></div>
            <div><span class="material-symbols-outlined">public</span><strong>{{ count($leaderboard) }}</strong><small>Ranked Players</small></div>
        </aside>
    </main>
</body>
</html>
