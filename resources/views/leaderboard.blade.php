<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Campus Survival - Papan Peringkat</title>
    <link href="https://fonts.googleapis.com/css2?family=Domine:wght@400;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>{!! file_get_contents(resource_path('css/app.css')) !!}</style>
</head>
<body class="leaderboard-body paper-grid">
    @include('partials.stitch-nav', ['active' => 'leaderboard'])

    <main class="stitch-page">
        <div class="page-heading">
            <h1>Papan Peringkat</h1>
            <p>Siapa mahasiswa terbaik semester ini?</p>
        </div>

        @php
            $period = $period ?? 'semester';
            $sort = $sort ?? 'overall';
            $periodOptions = [
                'semester' => 'Semester Ini',
                'month' => 'Bulan Ini',
                'all' => 'Sepanjang Waktu',
            ];
            $sortOptions = [
                'overall' => ['label' => 'Overall', 'icon' => 'stars'],
                'gpa' => ['label' => 'IPK Tertinggi', 'icon' => null],
                'money' => ['label' => 'Mahasiswa Terkaya', 'icon' => null],
            ];
            $metricValue = function (array $entry) use ($sort) {
                if ($sort === 'gpa') {
                    return number_format($entry['gpa'], 2);
                }

                if ($sort === 'money') {
                    return 'Rp '.number_format($entry['money'], 0, ',', '.');
                }

                return $entry['final_score'];
            };
            $metricIcon = $sort === 'gpa' ? 'school' : ($sort === 'money' ? 'payments' : 'star');
            $podium = collect($leaderboard)->take(3)->values();
        @endphp

        <section class="filter-row">
            <div class="filter-card spine-blue">
                @foreach ($periodOptions as $value => $label)
                    <a class="{{ $period === $value ? 'active' : '' }}" href="{{ route('game.leaderboard', ['period' => $value, 'sort' => $sort]) }}">{{ $label }}</a>
                @endforeach
            </div>
            <div class="filter-card spine-gold">
                @foreach ($sortOptions as $value => $option)
                    <a class="{{ $sort === $value ? 'active gold' : '' }}" href="{{ route('game.leaderboard', ['period' => $period, 'sort' => $value]) }}">
                        @if ($option['icon'])
                            <span class="material-symbols-outlined">{{ $option['icon'] }}</span>
                        @endif
                        {{ $option['label'] }}
                    </a>
                @endforeach
            </div>
        </section>

        @if ($podium->isNotEmpty())
            <section class="podium-grid">
                @foreach ($podium as $index => $entry)
                    <article class="podium-card {{ $index === 0 ? 'winner' : '' }}">
                        <span class="rank-badge">#{{ $index + 1 }}</span>
                        <span class="material-symbols-outlined podium-icon">{{ $index === 0 ? 'workspace_premium' : 'face' }}</span>
                        <h3>{{ $entry['player_name'] }}</h3>
                        <p>{{ $entry['major'] }}</p>
                        <strong>{{ $metricValue($entry) }} <span class="material-symbols-outlined">{{ $metricIcon }}</span></strong>
                    </article>
                @endforeach
            </section>
        @else
            <section class="paper-card empty-podium">
                <span class="material-symbols-outlined">emoji_events</span>
                <h3>Belum ada podium</h3>
                <p>Selesaikan salah satu ending untuk mengisi papan peringkat.</p>
            </section>
        @endif

        <section class="rank-list paper-card">
            <h3>Ranking Detail</h3>
            @forelse ($leaderboard as $index => $entry)
                <div class="rank-row">
                    <span class="rank-number">{{ $index + 1 }}</span>
                    <div>
                        <strong>{{ $entry['player_name'] }}</strong>
                        <small>{{ $entry['major'] }} - {{ $entry['ending_key'] }} - IPK {{ number_format($entry['gpa'], 2) }} - Uang Rp {{ number_format($entry['money'], 0, ',', '.') }}</small>
                    </div>
                    <span class="score-pill">{{ $metricValue($entry) }}</span>
                </div>
            @empty
                <p class="empty-state">Belum ada pemain tamat. Selesaikan semester untuk masuk leaderboard.</p>
            @endforelse
        </section>
    </main>
</body>
</html>
