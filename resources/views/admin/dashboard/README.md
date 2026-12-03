# Admin Analytics Dashboard (Owner: Teammate 4)
* **Files to create here:** `index.blade.php` (KPI cards + Chart.js canvases + loading skeletons).
* **Matching backend/JS:** `resources/js/academy/charts.js`, `app/Http/Controllers/Admin/DashboardController.php`, and `app/Services/AnalyticsService.php`.
* **Rules:** Fetch stats from `GET /internal/admin/analytics`. Show Tailwind `animate-pulse` skeleton blocks while loading. Keep routes inside the `['auth', 'admin']` group.
* **Reference:** `docs/05_BACKEND_AND_API.md` & `docs/06_FRONTEND_AND_3D_HERO.md`