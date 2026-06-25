<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Campus Survival Simulator - Statistik</title>
    <link href="https://fonts.googleapis.com/css2?family=Domine:wght@400;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>{!! file_get_contents(resource_path('css/app.css')) !!}</style>
</head>
<body class="stats-body paper-grid">
    @include('partials.stitch-nav', ['active' => 'stats'])

    <main class="stitch-page">
        <div class="page-heading">
            <h1>Ringkasan Semester 1</h1>
            <p>Analisis performa akademis dan kehidupan kampusmu.</p>
        </div>

        <section class="stats-summary-grid">
            <article class="summary-card spine-gold"><span>🎓</span><p>Final GPA</p><strong>{{ $save ? number_format($save['gpa'], 2) : '3.00' }}</strong></article>
            <article class="summary-card spine-red"><span>😵</span><p>Max Stress</p><strong>{{ $save['stress'] ?? 20 }}%</strong></article>
            <article class="summary-card spine-gold"><span>💰</span><p>Final Balance</p><strong>{{ $save ? 'Rp '.number_format($save['money'], 0, ',', '.') : 'Rp 1.000.000' }}</strong></article>
            <article class="summary-card spine-gold"><span>🤝</span><p>Relations</p><strong>{{ $save['relation'] ?? 50 }}/100</strong></article>
        </section>

        <section class="stats-chart-grid">
            <article class="chart-card">
                <span class="notebook-spine-bar"></span>
                <h3>GPA & Stress Progression</h3>
                <div class="fake-chart line-chart">
                    <svg viewBox="0 0 600 220" preserveAspectRatio="none">
                        <polyline points="0,140 90,120 180,132 270,88 360,96 450,58 600,42" fill="none" stroke="#00475e" stroke-width="5"/>
                        <polyline points="0,80 90,100 180,92 270,118 360,136 450,122 600,150" fill="none" stroke="#ba1a1a" stroke-width="4"/>
                    </svg>
                </div>
            </article>
            <article class="chart-card">
                <span class="notebook-spine-bar"></span>
                <h3>Time Distribution</h3>
                <div class="donut-chart"></div>
                <div class="legend-grid">
                    <span><i class="blue-dot"></i> Belajar (35%)</span>
                    <span><i class="gold-dot"></i> Tugas (25%)</span>
                    <span><i class="gray-dot"></i> Tidur (20%)</span>
                    <span><i class="green-dot"></i> Org. (10%)</span>
                    <span><i class="red-dot"></i> Hiburan (10%)</span>
                </div>
            </article>
        </section>

        <section class="paper-card stat-note">
            <h3>Timeline Highlight</h3>
            <p>{{ $save ? ($save['history'][0]['text'] ?? 'Belum ada highlight.') : 'Mulai game untuk menghasilkan statistik semester.' }}</p>
        </section>
    </main>
</body>
</html>
