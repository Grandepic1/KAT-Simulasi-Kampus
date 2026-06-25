<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ending - Campus Survival Simulator</title>
    <link href="https://fonts.googleapis.com/css2?family=Domine:wght@400;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>{!! file_get_contents(resource_path('css/app.css')) !!}</style>
</head>
<body class="ending-body paper-grid">
    <main class="ending-page">
        <section class="ending-hero-card">
            <img src="{{ asset('stitch-campus/game-logo.png') }}" alt="Campus Survival logo">
            <p class="mono-label">SEMESTER COMPLETE</p>
            <h1>{{ $save['ending_key'] ?? 'Belum Ada Ending' }}</h1>
            <p>{{ $save['ending_text'] ?? 'Selesaikan 16 minggu atau capai kondisi akhir untuk membuka ending.' }}</p>
        </section>

        <section class="ending-stats-grid">
            <article><span class="material-symbols-outlined">school</span><p>IPK</p><strong>{{ $save ? number_format($save['gpa'], 2) : '3.00' }}</strong></article>
            <article><span class="material-symbols-outlined">bolt</span><p>Energi</p><strong>{{ $save['energy'] ?? 100 }}</strong></article>
            <article class="danger-card"><span class="material-symbols-outlined">sentiment_dissatisfied</span><p>Stress</p><strong>{{ $save['stress'] ?? 20 }}</strong></article>
            <article><span class="material-symbols-outlined">group</span><p>Relasi</p><strong>{{ $save['relation'] ?? 50 }}</strong></article>
            <article><span class="material-symbols-outlined">payments</span><p>Uang</p><strong>{{ $save ? 'Rp '.number_format($save['money'], 0, ',', '.') : 'Rp 1.000.000' }}</strong></article>
        </section>

        <section class="ending-columns">
            <article class="paper-card">
                <h3><span class="material-symbols-outlined">emoji_events</span> Achievements</h3>
                @forelse (($save['achievements'] ?? []) as $achievement)
                    <p class="ending-row">{{ $achievement['title'] }} <small>Minggu {{ $achievement['week'] }}</small></p>
                @empty
                    <p class="ending-row">Belum ada achievement terbuka.</p>
                @endforelse
            </article>
            <article class="paper-card">
                <h3><span class="material-symbols-outlined">history</span> Timeline Highlight</h3>
                @forelse (($save['history'] ?? []) as $history)
                    <p class="ending-row">{{ $history['text'] }} <small>Minggu {{ $history['week'] }}</small></p>
                @empty
                    <p class="ending-row">Belum ada timeline.</p>
                @endforelse
            </article>
        </section>

        <section class="ending-actions">
            <a class="stitch-primary-wide" href="{{ route('game.gameplay') }}"><span class="material-symbols-outlined">play_arrow</span>Main Lagi</a>
            <a class="stitch-secondary-link" href="{{ route('game.leaderboard') }}"><span class="material-symbols-outlined">leaderboard</span>Lihat Leaderboard</a>
            <a class="stitch-secondary-link" href="{{ route('game.menu') }}"><span class="material-symbols-outlined">home</span>Menu Utama</a>
        </section>
    </main>
</body>
</html>
