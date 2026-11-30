# 02 — System Architecture, Directory Map & Team Roles
> **Navigation:** [← 01 — Git & Workflow](./01_GIT_AND_WORKFLOW.md) | [Index](./README.md) | [03 — Database & Migrations →](./03_DATABASE_AND_MIGRATIONS.md)

## What This File Is For
This document explains how our application is structured, **exactly which folder your code belongs in**, who owns what, and our 5-week schedule to hit December 31 cleanly.

## Watch Before Writing Any Code
* **Folder Layout Guide:** [Laravel 13 File and Folder Structure Explained](https://www.youtube.com/watch?v=kznloZtOKC8)
* **How MVC Works:** [Laravel 13 MVC Explained (Model View Controller)](https://www.youtube.com/watch?v=K_dbzlbHLIs)
* **Full Reference Course (Watch Episodes 1–6 as needed):** [30 Days to Learn Laravel Complete Course (Laracasts)](https://www.youtube.com/watch?v=SqTdHCTWqks)

---

## How Our Hybrid App Works
We run **one unified Laravel 13 + MySQL + Tailwind CSS v4** application with **one React Island**:
* **The Landing Page (`/`):** A Blade wrapper mounting our 3D React + Three.js + GSAP spinning hat showcase. When a user picks Red, White, or Black Hat and clicks into the Academy, their theme choice is stored in `localStorage`/cookie and applied across the rest of the site.
* **Everything Else (`/academy`, `/quiz`, `/certificates`, `/admin`):** Built with **Laravel Blade (HTML + PHP directives), Tailwind CSS, and Vanilla JavaScript**.

### Request Lifecycle (Pragmatic SOLID Flow)
Every feature follows this strict path so code never turns into spaghetti:
```text
Browser Request
   ↓
routes/web.php             (Maps URL to a Controller method)
   ↓
app/Http/Requests/         (Validates incoming form data)
   ↓
app/Policies/              (Checks if user is allowed: student vs admin)
   ↓
app/Http/Controllers/      (Thin traffic cop — passes data to Service & returns View/JSON)
   ↓
app/Services/              (Business logic: grading quizzes, calculating stats)
   ↓
app/Models/                (Talks to MySQL tables via Eloquent)
   ↓
resources/views/           (Renders the final HTML Blade page)
```

---

## Strict "Where Do I Put My Code?" Map

> **Golden Rule:** Never put HTML inside PHP Controllers or Migrations, and never put SQL queries inside Blade `.blade.php` views.

| What You Are Writing | Exact Directory | Allowed File Types | Strict "NEVER Put Here" Rule |
| :--- | :--- | :--- | :--- |
| **HTML Pages & Reusable UI** | `resources/views/` | `.blade.php` | No raw SQL queries, no heavy PHP math |
| **Tailwind & Theme Styles** | `resources/css/` | `.css` | No inline `<style>` dumps in Blade files |
| **Interactive Page Scripts** | `resources/js/academy/` | `.js` (Vanilla JS) | No React JSX here; keep quiz & chart scripts clean |
| **3D Hat Landing Page** | `resources/js/landing/` | `.jsx`, `.js` | **Tech Lead ONLY** — teammates do not edit |
| **Page URLs & JSON Routes** | `routes/web.php` | `.php` | No business logic inside route closures |
| **Controllers (Traffic Cops)** | `app/Http/Controllers/` | `.php` | No HTML strings, no 100-line functions |
| **Form Validation Rules** | `app/Http/Requests/` | `.php` | Keep validation out of Controllers |
| **Business Logic & Scoring** | `app/Services/` | `.php` | No `return view(...)` calls here |
| **Role & Access Checks** | `app/Policies/` | `.php` | No database writes here |
| **Database Models** | `app/Models/` | `.php` | Only table relationships & scopes |
| **Database Table Schemas** | `database/migrations/` | `.php` | **ZERO HTML/CSS/JS.** Managed by Tech Lead |
| **Fake & Academy Seed Data** | `database/seeders/` | `.php` | Used to populate Hats, Wireshark/Nmap lessons, Quizzes |
| **Automated Tests** | `tests/Feature/` & `tests/Unit/` | `.php` | Every feature must have passing tests before PR |

### Visual Folder Tree
```text
cyber-academy/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Academy/          <-- Course & Lesson controllers
│   │   │   ├── Quiz/             <-- Quiz runner & Certificate controllers
│   │   │   └── Admin/            <-- Dashboard analytics & CRUD controllers
│   │   └── Requests/             <-- Form validation classes
│   ├── Models/                   <-- User, Hat, Course, Lesson, Quiz, Question, Attempt, Certificate
│   ├── Policies/                 <-- Admin & Student authorization rules
│   └── Services/                 <-- QuizScoringService, AnalyticsService, CertificateService
├── database/
│   ├── migrations/               <-- MySQL table blueprints (Tech Lead managed)
│   └── seeders/                  <-- Initial Hats, Courses, Wireshark/Nmap content
├── docs/                         <-- These 8 playbook markdown files
├── resources/
│   ├── css/                      <-- app.css (Tailwind v4 + Red/White/Black theme tokens)
│   ├── js/
│   │   ├── landing/              <-- React + Three.js + GSAP 3D Hat (Tech Lead ONLY)
│   │   └── academy/              <-- Vanilla JS (quiz.js, charts.js, theme-sync.js)
│   └── views/
│       ├── layouts/              <-- app.blade.php, admin.blade.php, navbar, footer
│       ├── landing/              <-- index.blade.php (mounts React Island)
│       ├── academy/              <-- courses, lessons, tool-breakdowns
│       ├── quiz/                 <-- take.blade.php, result.blade.php, certificate.blade.php
│       └── admin/
│           ├── dashboard/        <-- KPI cards & Chart.js graphs
│           └── manage/           <-- CRUD tables & forms (Courses, Lessons, Quizzes)
├── routes/
│   └── web.php                   <-- All page routes & internal JSON endpoints
└── tests/                        <-- Automated PHPUnit/Pest tests
```

---

## Team Ownership Matrix (Zero-Collision Split)

Each teammate works inside dedicated folders so merge conflicts stay near zero:

| Role                                      | Primary Folders Owned                                                                                                        | Deliverables                                                                                                                    |
| :---------------------------------------- | :--------------------------------------------------------------------------------------------------------------------------- | :------------------------------------------------------------------------------------------------------------------------------ |
| **Tech Lead (Riad)**                      | `resources/js/landing/`, `database/`, `app/Policies/`, `.github/`, `docker/`                                                 | Repo & Docker setup, CI/CD to VPS, Migrations, Auth/RBAC, **3D Spinning Hat Landing Page**, Academy content seeding, PR reviews |
| **Teammate 1 (Frontend Layout & Themes)** | `resources/views/layouts/`, `resources/css/`, `resources/js/academy/theme-sync.js`                                           | Shared navbar/footer, Red/White/Black CSS variable themes, responsive Blade shell                                               |
| **Teammate 2 (Academy Pages)**            | `resources/views/academy/`, `app/Http/Controllers/Academy/`                                                                  | Hat/Team intro pages, Course catalog, Lesson reader, Wireshark & Nmap tool breakdown UI cards                                   |
| **Teammate 3 (Quiz & Certificates)**      | `resources/views/quiz/`, `resources/js/academy/quiz.js`, `app/Http/Controllers/Quiz/`, `app/Services/QuizScoringService.php` | Interactive quiz flow, score calculation, pass/fail result view, printable/PDF certificate page                                 |
| **Teammate 4 (Admin Analytics)**          | `resources/views/admin/dashboard/`, `resources/js/academy/charts.js`, `app/Services/AnalyticsService.php`                    | Admin overview: total users, correct vs. wrong answer ratios, hardest questions, Chart.js graphs                                |
| **Teammate 5 (Admin CRUD)**               | `resources/views/admin/manage/`, `app/Http/Controllers/Admin/`, `app/Http/Requests/`                                         | Create, Read, Update, Delete forms and tables for Courses, Lessons, Quizzes, and Questions                                      |

---

## 5-Week Sprint Schedule (Nov 25 – Dec 31)

* **Week 1 (Nov 25 – Dec 1) — Foundation:** Local setup + Git onboarding; Tech Lead ships DB migrations, Auth, Docker Compose, and GitHub Actions CI; Teammates 1–5 open their first "Hello World" PR in their assigned folder.
* **Week 2 (Dec 2 – Dec 8) — Core Skeleton:** Shared Blade layout + theme tokens live; Academy course/lesson pages wired to seeded data; Admin CRUD forms working; 3D Hat model spinning & morphing on `/`.
* **Week 3 (Dec 9 – Dec 15) — Interactive Features:** Quiz runner + scoring + certificate page working end-to-end; Admin Dashboard KPIs and Chart.js graphs pulling real quiz attempt stats.
* **Week 4 (Dec 16 – Dec 22) — Content & Live Deployment:** Seed real beginner cybersecurity lessons (Hats, Red/Blue/Purple Teams, Wireshark, Nmap, Quizzes); connect Landing Page theme choice to Academy; deploy live on VPS via CI/CD.
* **Week 5 (Dec 23 – Dec 31) — Hardening & Defense:** Run full test suite and clean-code audit (`08_TESTS_AND_CLEAN_CODE.md`), fix UI/security edge cases, rehearse live presentation. *(Optional K8s experiment ONLY after everything passes on VPS.)*
* ---
**Related Docs:** [03 — Database & Migrations](./03_DATABASE_AND_MIGRATIONS.md) · [04 — Auth & Security](./04_AUTH_AND_SECURITY.md) · [05 — Backend & API](./05_BACKEND_AND_API.md)