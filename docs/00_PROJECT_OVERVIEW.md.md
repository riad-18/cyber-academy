# 00 — Project Overview & Team Charter

> **Navigation:** [Index](./README.md) | **Next:** [01 — Git & Workflow →](./01_GIT_AND_WORKFLOW.md)

## Welcome to the Team
Before touching a single line of code, read this page from top to bottom. It explains **what we are building**, **why we are building it this way**, **the rules we follow as a 6-person engineering team**, and **which guide you should read next**.

* **Project Type:** University Cybersecurity Web Application
* **Final Submission Deadline:** December 31, 2026
* **Team Size:** 6 Engineers (1 Tech Lead + 5 Feature Owners)

---

## 1. What We Are Building (In Plain English)
We are building a modern **Cybersecurity Learning Platform** (inspired by Cisco Networking Academy) paired with a high-impact interactive landing page.

The platform is split into **two distinct visual worlds** that feel like one unified product:

1. **World 1 — The 3D Hat Landing Page (`/`):**
   When a visitor opens the site, a 3D hat drops onto the screen and spins rapidly to match the selected hacker group (**Red Hat**, **White Hat**, or **Black Hat**). Switching teams smoothly shifts the entire website's color theme, displays a short explanation of what that hat represents, and offers a button to jump straight into the Academy—carrying that chosen theme with them.
2. **World 2 — The Cyber Academy & Admin Cockpit (`/academy`, `/quiz`, `/admin`):**
   A clean, fast, easy-to-read learning workspace built for beginners who want to understand real cybersecurity fundamentals—without drowning in clutter.

---

## 2. Core Features at a Glance

| Feature Area | What Users Can Do |
| :--- | :--- |
| **3D Hat Theme Switcher** | Spin and switch between Red Hat, White Hat, and Black Hat on the landing page, morphing the whole site's visual accent theme. |
| **Beginner Cyber Academy** | Browse structured courses teaching what Hacker Hats actually mean (intent, not whole career branches), how Red/Blue/Purple Teams operate, and how real engineers use tools like **Wireshark** and **Nmap** with clear command breakdowns. |
| **Quizzes & Certificates** | Take end-of-course multiple-choice tests, see instant score breakdowns with explanations, and earn a printable certificate with a unique public verification code (e.g., `CYB-2026-8F4A`). |
| **Admin Analytics Dashboard** | Track platform health in real time: total students, quiz attempts, overall pass rate, correct vs. wrong answer ratios, and the hardest questions visualized with Chart.js graphs. |
| **Admin CRUD Manager** | Add, edit, publish, and delete Courses, Lessons, Tool Examples, Quizzes, and Questions straight from the browser—no manual database editing required. |

---

## 3. Our Tech Stack (Why We Chose Each Tool)
We kept our stack practical so everyone can contribute immediately using skills you already have (HTML, CSS, JS, PHP, and MySQL):

| Layer | Technology | Plain-English Role |
| :--- | :--- | :--- |
| **Backend & Pages** | **Laravel 13 (PHP) + Blade** | Handles routing, user login, security, database queries, and renders HTML pages using clean Blade templates. |
| **Styling** | **Tailwind CSS v4** | Utility CSS framework wired to our Red/White/Black theme variables so every page automatically matches the user's chosen hat. |
| **Page Interactivity** | **Vanilla JavaScript** | Powers quiz submission, copy-command buttons, loading spinners, and Admin Chart.js graphs—no heavy JS framework required for the team. |
| **3D Landing Page** | **React + Three.js + GSAP** | Isolated strictly on the `/` landing page (built and maintained by the Tech Lead). |
| **Database** | **MySQL 8.4** | Stores users, hats, courses, lessons, quizzes, student attempts, and certificates using secure UUID primary keys. |
| **DevOps & Hosting** | **GitHub Actions + Docker + VPS** | Automatically tests every Pull Request and deploys approved code to our live VPS via Docker Compose. |

---

## 4. The 5 Golden Team Rules

1. **Write Your Own Code (No AI Copy-Pasting):**
   This project is built to sharpen real engineering skills. You may read documentation, watch the linked tutorials, and ask teammates for help—but **do not generate and paste code with AI**. You must be able to explain every line you submit during Pull Request review.
2. **Stay Inside Your Assigned Folders:**
   Each teammate owns specific folders (see [02 — Architecture & Roles](./02_ARCHITECTURE_AND_ROLES.md)). Never put HTML inside migrations, never put SQL inside Blade views, and never edit another teammate's files without coordinating first.
3. **Protect `main` With Git Branches:**
   Nobody pushes directly to `main`. Create a feature branch, make clean commits, and open a Pull Request (see [01 — Git & Workflow](./01_GIT_AND_WORKFLOW.md)).
4. **Run the 4 Pre-PR Checks Before Pushing:**
   Before every push, run `./vendor/bin/pint`, `php artisan test`, `npm run build`, and `git status` (see [08 — Testing & Clean Code](./08_TESTS_AND_CLEAN_CODE.md)).
5. **Speak Up Early If You Are Stuck:**
   If you are blocked on a bug or Git issue for more than 45 minutes, message the team. Asking early keeps the whole 5-week schedule on track.

---

## 5. High-Level Timeline (Target: December 31)

* **Week 1 (Nov 25 – Dec 1):** Local setup, Git onboarding, database schema, auth, Docker/CI live, and everyone's first Pull Request merged.
* **Week 2 (Dec 2 – Dec 8):** Shared Blade layout + themes, Academy course/lesson pages, Admin CRUD forms, and 3D Hat spinning on `/`.
* **Week 3 (Dec 9 – Dec 15):** Interactive Quiz runner, automatic grading, Certificates, and Admin Analytics charts working end-to-end.
* **Week 4 (Dec 16 – Dec 22):** Full cybersecurity curriculum seeded (Hats, Teams, Wireshark, Nmap), theme bridge connected, and live deployment on our VPS.
* **Week 5 (Dec 23 – Dec 31):** Automated test pass, security & clean-code audit, bug polish, and final presentation rehearsal.

---

## 6. Your Reading Map (Start Here)

**Every teammate reads these 3 files first:**
1. [01 — Git & Team Workflow](./01_GIT_AND_WORKFLOW.md) *(Master the 6 daily Git commands)*
2. [02 — Architecture, Directory Map & Team Roles](./02_ARCHITECTURE_AND_ROLES.md) *(Find your exact folders and tasks)*
3. [08 — Testing & Clean Code Standards](./08_TESTS_AND_CLEAN_CODE.md) *(Learn the quality bar before your first PR)*

**Then read the deep-dive guide(s) for your assigned role:**
* **Frontend Layout, Themes & Academy Pages (Teammates 1 & 2):** [06 — Frontend & 3D Hero](./06_FRONTEND_AND_3D_HERO.md) · [04 — Auth & Security](./04_AUTH_AND_SECURITY.md)
* **Quizzes & Certificates (Teammate 3):** [03 — Database & Migrations](./03_DATABASE_AND_MIGRATIONS.md) · [05 — Backend & API](./05_BACKEND_AND_API.md) · [04 — Auth & Security](./04_AUTH_AND_SECURITY.md)
* **Admin Analytics & CRUD (Teammates 4 & 5):** [04 — Auth & Security](./04_AUTH_AND_SECURITY.md) · [05 — Backend & API](./05_BACKEND_AND_API.md) · [06 — Frontend & 3D Hero](./06_FRONTEND_AND_3D_HERO.md)
* **Tech Lead (Infra, 3D Hero & Reviews):** All docs, especially [03 — Database & Migrations](./03_DATABASE_AND_MIGRATIONS.md), [06 — Frontend & 3D Hero](./06_FRONTEND_AND_3D_HERO.md), and [07 — DevOps & CI/CD](./07_DEVOPS_DOCKER_CICD.md)

---
**Related Docs:** [Playbook Index](./README.md) · [01 — Git & Workflow](./01_GIT_AND_WORKFLOW.md) · [02 — Architecture & Roles](./02_ARCHITECTURE_AND_ROLES.md)