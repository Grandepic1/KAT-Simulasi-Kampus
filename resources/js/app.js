const game = window.CAMPUS_GAME;

if (game?.authenticated) {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    const state = {
        save: game.save,
        leaderboard: game.leaderboard ?? [],
        latestEvent: null,
    };

    const activities = [
        ['study', '🎓', 'Belajar', '+IPK -Energi', ''],
        ['assignment', '📝', 'Kerjakan Tugas', '+Tugas -Energi', ''],
        ['organization', '🏢', 'Organisasi', '+Relasi +Stress', ''],
        ['sleep', '😴', 'Tidur', '++Energi -Waktu', ''],
        ['game', '🎮', 'Main Game', '-Stress -Waktu', 'danger'],
        ['parttime', '💼', 'Part Time', '+Uang -Energi', ''],
    ];

    const elements = {
        weekTitle: document.querySelector('#week-title'),
        weekSubtitle: document.querySelector('#week-subtitle'),
        progressPercent: document.querySelector('#progress-percent'),
        progressFill: document.querySelector('#semester-meter-fill'),
        sideWeek: document.querySelector('#side-week'),
        apChip: document.querySelector('#ap-chip'),
        statsGrid: document.querySelector('#stats-grid'),
        actionGrid: document.querySelector('#action-grid'),
        assignmentList: document.querySelector('#assignment-list'),
        eventFeed: document.querySelector('#event-feed'),
        historyList: document.querySelector('#history-list'),
        leaderboardList: document.querySelector('#leaderboard-list'),
        achievementList: document.querySelector('#achievement-list'),
        toast: document.querySelector('#toast-message'),
        start: document.querySelector('#start-game'),
        major: document.querySelector('#major-select'),
        endWeek: document.querySelector('#end-week'),
        modal: document.querySelector('#event-modal'),
        eventTitle: document.querySelector('#event-title'),
        eventDescription: document.querySelector('#event-description'),
        optionButtons: document.querySelectorAll('.event-choice'),
    };

    elements.start?.addEventListener('click', async () => {
        await request(game.routes.start, {
            major: elements.major.value,
        });
    });

    elements.endWeek?.addEventListener('click', async () => {
        if (!state.save || state.save.is_finished) {
            notify('Mulai semester baru dulu.');
            return;
        }

        const response = await api(game.routes.endWeek);
        state.latestEvent = response.event;
        state.save = response.save;
        state.leaderboard = response.leaderboard ?? state.leaderboard;
        render();
        openEvent(response.event);
    });

    elements.optionButtons.forEach((button) => {
        button.addEventListener('click', async () => {
            const choice = button.dataset.choice;
            elements.modal.hidden = true;
            await request(game.routes.resolveEvent, { choice });
        });
    });

    render();

    function render() {
        renderDashboard();
        renderActions();
        renderAssignments();
        renderEventFeed();
        renderHistory();
        renderAchievements();
        renderLeaderboard();
    }

    function renderDashboard() {
        if (!state.save) {
            elements.weekTitle.textContent = 'Belum ada save';
            elements.weekSubtitle.textContent = 'Pilih jurusan lalu mulai semester baru';
            elements.progressPercent.textContent = 'Progress: 0%';
            elements.progressFill.style.width = '0%';
            elements.sideWeek.textContent = 'Week 0 of 16';
            elements.apChip.textContent = 'AP 0 / 10';
            elements.statsGrid.innerHTML = empty('Pilih jurusan lalu mulai semester baru.');
            return;
        }

        const save = state.save;
        const progress = save.is_finished ? 100 : Math.round(((save.week - 1) / save.max_week) * 100);

        elements.weekTitle.textContent = save.is_finished
            ? `Ending: ${save.ending_key}`
            : `Minggu ${save.week} / ${save.max_week}`;
        elements.weekSubtitle.textContent = save.is_finished
            ? save.ending_text
            : deadlineMood(save);
        elements.progressPercent.textContent = `Progress: ${progress}%`;
        elements.progressFill.style.width = `${progress}%`;
        elements.sideWeek.textContent = `Week ${save.week} of ${save.max_week}`;
        elements.apChip.textContent = `AP ${save.action_points} / 10`;

        elements.statsGrid.innerHTML = [
            status('🎓', 'IPK', save.gpa.toFixed(2), save.gpa >= 3.5 ? 'good' : save.gpa < 2.5 ? 'danger' : ''),
            status('⚡', 'Energi', `${save.energy}/100`, save.energy > 60 ? 'good' : save.energy < 25 ? 'danger' : ''),
            status('😵', 'Stress', `${save.stress}/100`, save.stress >= 80 ? 'danger' : ''),
            status('💰', 'Uang', compactMoney(save.money), 'warn'),
            status('🤝', 'Relasi', `${save.relation}/100`, ''),
        ].join('');
    }

    function renderActions() {
        if (!state.save) {
            elements.actionGrid.classList.remove('finished');
            elements.actionGrid.innerHTML = '';
            elements.endWeek.disabled = true;
            return;
        }

        if (state.save.is_finished) {
            elements.actionGrid.classList.add('finished');
            elements.actionGrid.innerHTML = `
                <section class="ending-panel">
                    <h2>${escapeHtml(state.save.ending_key)}</h2>
                    <p>${escapeHtml(state.save.ending_text)}</p>
                    <p>Skor akhir: ${state.save.final_score ?? 0}</p>
                </section>
            `;
            elements.endWeek.disabled = true;
            return;
        }

        elements.actionGrid.classList.remove('finished');
        const disabled = state.save.action_points <= 0;
        elements.actionGrid.innerHTML = activities.map(([id, emoji, title, description, tone]) => `
            <button class="activity-button ${tone}" data-activity="${id}" ${disabled ? 'disabled' : ''} type="button">
                <span class="emoji">${emoji}</span>
                <strong>${title}</strong>
                <small>${description}</small>
            </button>
        `).join('');

        elements.actionGrid.querySelectorAll('.activity-button').forEach((button) => {
            button.addEventListener('click', async () => {
                const url = game.routes.action.replace('__ACTIVITY__', button.dataset.activity);
                await request(url);
            });
        });

        elements.endWeek.disabled = false;
    }

    function renderAssignments() {
        const assignments = state.save?.assignments ?? [];

        if (!assignments.length) {
            elements.assignmentList.innerHTML = `
                <article class="task-card">
                    <div class="task-header">
                        <h3>Tidak ada tugas aktif</h3>
                        <span class="deadline-badge">Aman</span>
                    </div>
                    <div class="task-progress">
                        <div class="task-progress-track"><div class="task-progress-fill" style="width: 0%"></div></div>
                        <span>0%</span>
                    </div>
                </article>
            `;
            return;
        }

        elements.assignmentList.innerHTML = assignments.map((assignment) => {
            const urgent = assignment.weeks_left <= 1;
            const progress = Math.max(15, Math.min(90, (4 - assignment.weeks_left) * 25));
            return `
                <article class="task-card ${urgent ? 'urgent' : ''}">
                    <div class="task-header">
                        <h3>${escapeHtml(assignment.title.replace('Tugas ', ''))}</h3>
                        <span class="deadline-badge">${urgent ? '⚠ Besok' : `Deadline ${assignment.weeks_left} weeks`}</span>
                    </div>
                    <div class="task-progress">
                        <div class="task-progress-track"><div class="task-progress-fill" style="width: ${progress}%"></div></div>
                        <span>${progress}%</span>
                    </div>
                </article>
            `;
        }).join('');
    }

    function renderEventFeed() {
        if (!state.latestEvent) {
            elements.eventFeed.innerHTML = `
                <article class="event-feed-card">
                    <span class="material-symbols-outlined danger">campaign</span>
                    <div>
                        <strong>Belum ada event</strong>
                        <p>Akhiri minggu untuk memunculkan event acak.</p>
                    </div>
                </article>
                <article class="event-feed-card">
                    <span class="material-symbols-outlined">computer</span>
                    <div>
                        <strong>Planner Siap</strong>
                        <p>Jaga energi dan stress sebelum deadline menumpuk.</p>
                    </div>
                </article>
            `;
            return;
        }

        elements.eventFeed.innerHTML = `
            <article class="event-feed-card">
                <span class="material-symbols-outlined danger">campaign</span>
                <div>
                    <strong>${escapeHtml(state.latestEvent.title)}</strong>
                    <p>${escapeHtml(state.latestEvent.description)}</p>
                </div>
            </article>
            <article class="event-feed-card">
                <span class="material-symbols-outlined">computer</span>
                <div>
                    <strong>Status Minggu Ini</strong>
                    <p>AP tersisa ${state.save?.action_points ?? 0}. Pilih aktivitas sebelum minggu ditutup.</p>
                </div>
            </article>
        `;
    }

    function renderHistory() {
        const history = state.save?.history ?? [];

        if (!history.length) {
            elements.historyList.innerHTML = empty('Catatan semester akan muncul di sini.');
            return;
        }

        elements.historyList.innerHTML = history.map((item) => `
            <div class="history-item">
                <small>Minggu ${item.week}</small>
                <div>
                    <strong>${escapeHtml(item.text)}</strong>
                    <p>Status tersimpan otomatis di save game.</p>
                </div>
            </div>
        `).join('');
    }

    function renderLeaderboard() {
        if (!state.leaderboard.length) {
            elements.leaderboardList.innerHTML = empty('Belum ada pemain yang tamat.');
            return;
        }

        elements.leaderboardList.innerHTML = state.leaderboard.map((entry, index) => `
            <li class="leaderboard-item">
                <span>
                    <strong>${index + 1}. ${escapeHtml(entry.player_name)}</strong>
                    <small>${escapeHtml(entry.major)} - ${escapeHtml(entry.ending_key)} - IPK ${Number(entry.gpa).toFixed(2)}</small>
                </span>
                <span class="score-pill">${entry.final_score}</span>
            </li>
        `).join('');
    }

    function renderAchievements() {
        const achievements = state.save?.achievements ?? [];

        if (!achievements.length) {
            elements.achievementList.innerHTML = empty('Belum ada achievement.');
            return;
        }

        elements.achievementList.innerHTML = achievements.map((achievement) => `
            <div class="achievement-item">
                <span>
                    <strong>${escapeHtml(achievement.title)}</strong>
                    <small>Minggu ${achievement.week}</small>
                </span>
            </div>
        `).join('');
    }

    function openEvent(event) {
        elements.eventTitle.textContent = event.title;
        elements.eventDescription.textContent = event.description;
        elements.optionButtons[0].innerHTML = `<strong>${escapeHtml(event.option_a)}</strong><span>${escapeHtml(effectText(event.effect_a))}</span>`;
        elements.optionButtons[1].innerHTML = `<strong>${escapeHtml(event.option_b)}</strong><span>${escapeHtml(effectText(event.effect_b))}</span>`;
        elements.modal.hidden = false;
    }

    async function request(url, body = null) {
        const response = await api(url, body);
        state.save = response.save;
        state.leaderboard = response.leaderboard ?? state.leaderboard;
        notify(response.message);
        render();
    }

    async function api(url, body = null) {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
            body: body ? JSON.stringify(body) : '{}',
        });

        const data = await response.json();

        if (!response.ok) {
            notify(data.message ?? 'Terjadi error.');
            throw new Error(data.message ?? 'Request failed');
        }

        return data;
    }

    function status(emoji, label, value, tone) {
        return `
            <article class="status-card">
                <span class="emoji">${emoji}</span>
                <span>${label}</span>
                <strong class="${tone}">${value}</strong>
            </article>
        `;
    }

    function empty(text) {
        return `<p class="empty-state">${escapeHtml(text)}</p>`;
    }

    function money(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0,
        }).format(value);
    }

    function compactMoney(value) {
        if (Math.abs(value) >= 1000000) {
            return `Rp ${(value / 1000000).toFixed(value % 1000000 === 0 ? 0 : 1)}M`;
        }
        return money(value).replace(/\s/g, ' ');
    }

    function deadlineMood(save) {
        const nextDeadline = (save.assignments ?? []).reduce((min, assignment) => Math.min(min, assignment.weeks_left), 99);
        if (nextDeadline <= 1) return 'Deadline kritis. Kerjakan tugas sebelum akhir minggu.';
        if (save.stress >= 80) return 'Burnout semakin dekat. Istirahat perlu diprioritaskan.';
        if (save.gpa >= 3.75) return 'Performa akademik kuat. Jaga ritme sampai UAS.';
        return 'Ujian Tengah Semester Semakin Dekat';
    }

    function notify(message) {
        if (elements.toast) {
            elements.toast.textContent = message ?? '';
        }
    }

    function effectText(effect) {
        return Object.entries(effect)
            .map(([key, value]) => {
                const label = {
                    gpa: 'IPK',
                    energy: 'Energi',
                    stress: 'Stress',
                    money: 'Uang',
                    relation: 'Relasi',
                }[key] ?? key;
                const formatted = key === 'money' ? money(value) : value;
                return `${label} ${value > 0 ? '+' : ''}${formatted}`;
            })
            .join(' | ');
    }

    function escapeHtml(value) {
        return String(value)
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }
}
