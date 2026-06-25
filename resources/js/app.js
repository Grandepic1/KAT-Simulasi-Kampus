const game = window.CAMPUS_GAME;

if (game?.authenticated) {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    const state = {
        save: game.save,
        leaderboard: game.leaderboard ?? [],
        pendingEvent: null,
    };

    const activities = [
        ['study', 'Belajar', 'IPK +0.05, energi -10, stress +5'],
        ['assignment', 'Kerjakan Tugas', 'Selesaikan deadline atau review materi'],
        ['organization', 'Organisasi', 'Relasi +15, energi -10, stress +5'],
        ['sleep', 'Tidur', 'Energi +25, stress -10'],
        ['game', 'Main Game', 'Stress -15, energi +5'],
        ['parttime', 'Part Time', 'Uang +300.000, energi -15'],
    ];

    const elements = {
        weekTitle: document.querySelector('#week-title'),
        apChip: document.querySelector('#ap-chip'),
        statsGrid: document.querySelector('#stats-grid'),
        actionGrid: document.querySelector('#action-grid'),
        assignmentList: document.querySelector('#assignment-list'),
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
        optionButtons: document.querySelectorAll('.option-button'),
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
        state.pendingEvent = response.event;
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
        renderHistory();
        renderAchievements();
        renderLeaderboard();
    }

    function renderDashboard() {
        if (!state.save) {
            elements.weekTitle.textContent = 'Belum ada save';
            elements.apChip.textContent = 'AP 0 / 10';
            elements.statsGrid.innerHTML = empty('Pilih jurusan lalu mulai semester baru.');
            return;
        }

        const save = state.save;
        elements.weekTitle.textContent = save.is_finished
            ? `Ending: ${save.ending_key}`
            : `Minggu ${save.week} / ${save.max_week}`;
        elements.apChip.textContent = `AP ${save.action_points} / 10`;

        elements.statsGrid.innerHTML = [
            stat('IPK', save.gpa.toFixed(2), (save.gpa / 4) * 100, save.gpa >= 3.5 ? 'good' : save.gpa < 2.5 ? 'danger' : 'warn'),
            stat('Energi', save.energy, save.energy, save.energy > 60 ? 'good' : save.energy < 25 ? 'danger' : 'warn'),
            stat('Stress', save.stress, save.stress, save.stress >= 80 ? 'danger' : save.stress >= 55 ? 'warn' : 'good'),
            stat('Uang', money(save.money), Math.min(100, save.money / 20000), save.money < 200000 ? 'danger' : 'good'),
            stat('Relasi', save.relation, save.relation, save.relation > 60 ? 'good' : 'warn'),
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
        elements.actionGrid.innerHTML = activities.map(([id, title, description]) => `
            <button class="action-button" data-activity="${id}" ${disabled ? 'disabled' : ''} type="button">
                <strong>${title}</strong>
                <small>${description}</small>
            </button>
        `).join('');

        elements.actionGrid.querySelectorAll('.action-button').forEach((button) => {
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
            elements.assignmentList.innerHTML = empty('Tidak ada tugas aktif. Jangan terlalu nyaman.');
            return;
        }

        elements.assignmentList.innerHTML = assignments.map((assignment) => `
            <div class="assignment-item">
                <strong>${escapeHtml(assignment.title)}</strong>
                <span class="deadline-chip">${assignment.weeks_left} minggu</span>
            </div>
        `).join('');
    }

    function renderHistory() {
        const history = state.save?.history ?? [];

        if (!history.length) {
            elements.historyList.innerHTML = empty('Catatan semester akan muncul di sini.');
            return;
        }

        elements.historyList.innerHTML = history.map((item) => `
            <div class="history-item">
                ${escapeHtml(item.text)}
                <small>Minggu ${item.week}</small>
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
                <span class="deadline-chip">${entry.final_score}</span>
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
            <div class="leaderboard-item">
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
        elements.optionButtons[0].textContent = `A. ${event.option_a} (${effectText(event.effect_a)})`;
        elements.optionButtons[1].textContent = `B. ${event.option_b} (${effectText(event.effect_b)})`;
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

    function stat(label, value, percent, tone) {
        const width = Math.max(0, Math.min(100, percent));

        return `
            <article class="stat-card">
                <span>${label}</span>
                <strong>${value}</strong>
                <div class="meter"><div class="meter-fill ${tone}" style="width:${width}%"></div></div>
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
            .join(', ');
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
