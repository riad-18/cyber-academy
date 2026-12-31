# Cyber Academy

Cyber Academy is a cybersecurity learning web application combining an interactive **3D WebGL** landing page with a beginner-friendly academy, quiz engine, verifiable certificates, and an administrator analytics & management dashboard.

## Features

- **Interactive 3D Landing Page (`/`):** Procedural Three.js Mafia Fedora with dynamic rim lighting, GSAP drop-in and whip-spin animations, drag-to-inspect controls, and live **Blue Hat / White Hat / Red Hat** theme switching (with automatic static image fallback if WebGL is unavailable).
- **Cyber Academy (`/academy`):** Structured tracks for **Blue Hat** (defensive), **White Hat** (ethical), and **Red Hat** (offensive), plus an **All Tracks** view. Includes a course syllabus page and an XSS-safe Markdown lesson reader featuring copyable **Wireshark** and **Nmap** command cards.
- **Quizzes & Certificates (`/quiz`, `/my-certificates`, `/certificates/verify`):** Transactional server-side grading with anti-cheat validation, instant pass/fail breakdowns with per-question explanations, printable PDF-ready certificates, and public verification codes (e.g. `CA-D282861F`).
- **Role-Based Auth & Security:** Session authentication with login rate limiting (`throttle:5,1`), `EnsureUserIsAdmin` middleware, model Policies for object ownership, UUID primary keys, soft deletes (`deleted_at`), CSRF protection, and `local`/`testing`-guarded demo seeders.
- **Admin Dashboard & CRUD (`/admin/dashboard`, `/admin/manage/*`):** Live **Chart.js** analytics (KPIs, correct vs. wrong ratio, attempts & pass rate per course, hardest questions) and full management for courses (with optional image uploads), lessons, quiz questions, and students.

## Technologies Used

| Layer | Technology |
| :--- | :--- |
| **Backend** | PHP `8.4+`, Laravel `13` (`laravel/framework ^13.17`), Blade |
| **Database** | SQLite (local development & PHPUnit tests), MySQL `8.4` (Docker / production) |
| **Styling & Build** | Tailwind CSS `v4`, Vite `8` |
| **3D Landing Island** | React `19`, Three.js (`0.187`), React Three Fiber, Drei, GSAP `3` |
| **Interactive JS & Charts** | Vanilla JavaScript (`theme-sync.js`, `quiz.js`, `charts.js`), Chart.js `4` |
| **Testing & Quality** | PHPUnit `12`, Laravel Pint |
| **DevOps** | Docker (multi-stage PHP `8.4`-FPM + Nginx `1.27`), Docker Compose, GitHub Actions CI/CD |

## Prerequisites

- **PHP** `8.4+` (required by locked Symfony 8 packages) with extensions: `mbstring`, `pdo_sqlite` / `pdo_mysql`, `gd`, `zip`
- **Composer** `2+`
- **Node.js** `22+` and **npm**
- **Docker** & **Docker Compose** for containerized deployment

## Local Setup & Execution

1. **Clone the repository and install dependencies:**
   ```bash
   git clone https://github.com/riad-18/cyber-academy.git
   cd cyber-academy
   composer install
   npm install
   ```

2. **Configure environment and application key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(On Windows PowerShell, use `Copy-Item .env.example .env` instead of `cp`.)*

   By default, `.env.example` uses **SQLite** (`DB_CONNECTION=sqlite`). To use MySQL instead, uncomment and configure `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`.

3. **Run migrations, seed sample data, and link public storage:**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

4. **Build frontend assets:**
   ```bash
   npm run build
   ```
   *(On Windows PowerShell, if `npm.ps1` is blocked by execution policy, run `npm.cmd run build`.)*

5. **Start the application server:**
   ```bash
   php artisan serve
   ```
   Open **http://127.0.0.1:8000** in your browser.

   > **Note:** `npm run build` only compiles CSS/JS assets into `public/build/` — Laravel (`php artisan serve`) is what runs the web server and API. During active frontend editing, you can also run `npm run dev` in a second terminal for hot reload.

## Local Demo Accounts

When `APP_ENV` is `local` or `testing`, `DatabaseSeeder` creates these demo accounts (disabled automatically in production):

| Role | URL | Username / Email | Default Password |
| :--- | :--- | :--- | :--- |
| **Admin** | `/admin/login` *(or `/login`)* | `admin@gmail.com` | `admin123` |
| **Student (Red Hat, 3/3 passed)** | `/login` | `omar@example.com` | `password` |
| **Student (Red Hat, 1/3 passed)** | `/login` | `sara@example.com` | `password` |
| **Student (White Hat)** | `/login` | `yacine@example.com` | `password` |
| **Student (Blue Hat)** | `/login` | `lina@example.com` | `password` |

You can override demo passwords in `.env` with `SEED_ADMIN_PASSWORD` and `SEED_DEMO_PASSWORD`. Always set `APP_DEBUG=false` and strong credentials before deploying publicly.

## Testing & Code Quality

```bash
php artisan test           # Run unit & feature tests (in-memory SQLite)
./vendor/bin/pint --test   # Check PHP formatting (Windows: .\vendor\bin\pint --test)
npm run build              # Verify Vite, Tailwind, JS, and 3D assets compile cleanly
```

## Running With Docker

Set `DB_PASSWORD` and `DB_ROOT_PASSWORD` (and MySQL settings) in `.env`, then run:

```bash
docker compose up -d --build
docker compose exec app php artisan migrate --force
```

The site is served by Nginx on port `80` while MySQL stays isolated on the internal Docker network.

## Documentation

Engineering guidelines, architecture diagrams, API contracts, DevOps setup, and team role guides live in [`docs/`](docs/ReadMe.md).

## Team
**Ouar Mohammed Riad**

**Bedrina Mohammed**

**Bouzid TAIBI**

**Noussaiba LAIDI**

**Mohammed Amin MERAD**

**Noha SEGHIRATE**

## License

MIT
