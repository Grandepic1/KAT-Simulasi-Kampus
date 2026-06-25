<header class="stats-topbar">
    <div class="topbar-brand">
        <span class="material-symbols-outlined">school</span>
        <strong>Campus Survival</strong>
    </div>
    <div class="stats-top-actions">
        <span class="material-symbols-outlined">coffee</span>
        <span class="material-symbols-outlined">alarm</span>
        <span class="avatar-dot">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
    </div>
</header>

<nav class="stats-sidenav">
    <div class="student-id-card">
        <img src="{{ asset('stitch-campus/game-logo.png') }}" alt="Student ID">
        <div>
            <h3>{{ $user->name }}</h3>
            <p>GPA: {{ $save ? number_format($save['gpa'], 2) : '3.00' }} | Student</p>
        </div>
    </div>
    <a class="{{ $active === 'dashboard' ? 'active' : '' }}" href="{{ route('game.gameplay') }}"><span class="material-symbols-outlined">dashboard</span>Dashboard</a>
    <a href="#"><span class="material-symbols-outlined">menu_book</span>Study</a>
    <a class="{{ $active === 'stats' ? 'active' : '' }}" href="{{ route('game.statistics') }}"><span class="material-symbols-outlined">analytics</span>Stats</a>
    <a class="{{ $active === 'leaderboard' ? 'active' : '' }}" href="{{ route('game.leaderboard') }}"><span class="material-symbols-outlined">emoji_events</span>Leaderboard</a>
    <a href="{{ route('game.menu') }}"><span class="material-symbols-outlined">home</span>Menu</a>
</nav>
