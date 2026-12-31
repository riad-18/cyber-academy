import Chart from 'chart.js/auto';

const analyticsRoot = document.getElementById('admin-analytics');

if (analyticsRoot) {
    const endpoint = analyticsRoot.dataset.analyticsUrl;
    const emptyState = document.getElementById('analytics-empty');
    const hardestList = document.getElementById('hardest-questions');

    function setKpi(id, value) {
        const el = document.getElementById(id);
        if (!el) return;
        el.textContent = value;
        el.classList.remove('animate-pulse', 'skeleton-bar');
    }

    function renderAnswersChart(breakdown) {
        const canvas = document.getElementById('chart-answers-ratio');
        if (!canvas) return;

        const total = breakdown.correct + breakdown.wrong;
        if (total === 0) {
            canvas.parentElement.hidden = true;
            return;
        }

        new Chart(canvas, {
            type: 'doughnut',
            data: {
                labels: ['Correct', 'Wrong'],
                datasets: [
                    {
                        data: [breakdown.correct, breakdown.wrong],
                        backgroundColor: ['#22c55e', '#e11d48'],
                        borderColor: '#0b0c10',
                        borderWidth: 2,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { labels: { color: '#c9ccd3' } },
                },
            },
        });
    }

    function renderCoursesChart(courses) {
        const canvas = document.getElementById('chart-course-attempts');
        if (!canvas) return;

        if (!courses || courses.length === 0) {
            canvas.parentElement.hidden = true;
            return;
        }

        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: courses.map((item) => item.course),
                datasets: [
                    {
                        label: 'Attempts',
                        data: courses.map((item) => item.attempts),
                        backgroundColor: '#3b82f6',
                        borderRadius: 6,
                    },
                    {
                        label: 'Pass rate %',
                        data: courses.map((item) => item.pass_rate),
                        backgroundColor: '#e11d48',
                        borderRadius: 6,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { ticks: { color: '#8b8f99' }, grid: { color: '#1f2128' } },
                    y: { beginAtZero: true, ticks: { color: '#8b8f99' }, grid: { color: '#1f2128' } },
                },
                plugins: {
                    legend: { labels: { color: '#c9ccd3' } },
                },
            },
        });
    }

    function renderHardestQuestions(items) {
        if (!hardestList) return;
        hardestList.textContent = '';

        if (!items || items.length === 0) {
            const li = document.createElement('li');
            li.className = 't-email';
            li.textContent = 'No answered questions yet.';
            hardestList.appendChild(li);
            return;
        }

        items.forEach((item) => {
            const li = document.createElement('li');
            const label = document.createElement('span');
            label.textContent = item.question;
            const rate = document.createElement('b');
            rate.textContent = `${item.wrong_rate}% wrong`;
            li.append(label, rate);
            hardestList.appendChild(li);
        });
    }

    async function loadAnalytics() {
        try {
            const response = await fetch(endpoint, {
                headers: { Accept: 'application/json' },
            });
            if (!response.ok) return;

            const data = await response.json();
            setKpi('kpi-students', String(data.kpis.total_students));
            setKpi('kpi-attempts', String(data.kpis.total_attempts));
            setKpi('kpi-pass-rate', `${data.kpis.overall_pass_rate}%`);
            setKpi('kpi-certificates', String(data.kpis.certificates_issued));

            if (emptyState) {
                emptyState.hidden = data.kpis.total_attempts > 0;
            }

            renderAnswersChart(data.answers_breakdown);
            renderCoursesChart(data.attempts_by_course);
            renderHardestQuestions(data.hardest_questions);
        } catch {
            if (emptyState) {
                emptyState.textContent = 'Could not load analytics right now.';
                emptyState.hidden = false;
            }
        }
    }

    loadAnalytics();
}
