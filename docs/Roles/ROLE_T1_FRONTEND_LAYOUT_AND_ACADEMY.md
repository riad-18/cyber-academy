# Role Guide — Teammate 1 (Frontend A: Layout, Themes & Academy Pages)

> **Navigation:** [Playbook Index](../README.md) | [01 — Git](../01_GIT_AND_WORKFLOW.md) | [02 — Architecture](../02_ARCHITECTURE_AND_ROLES.md) | [06 — Frontend](../06_FRONTEND_AND_3D_HERO.md)

## Your Mission in One Sentence
You build the visual frame of the entire website (navbar, footer, Red/White/Black color themes) and all public **Cyber Academy** reading pages—using only **HTML (Blade)** and **Tailwind CSS**. You do **not** write backend PHP or database queries.

---

## 1. Where You Write Your Code (Exact Files)

Create and edit **ONLY** these files:
* `resources/css/app.css` — Tailwind v4 setup + Red, White, and Black CSS theme variables.
* `resources/js/academy/theme-sync.js` — Tiny script that reads/updates the active theme in `localStorage`.
* `resources/views/layouts/app.blade.php` — Master page wrapper (HTML `<head>`, navbar, main content slot, footer).
* `resources/views/layouts/_navbar.blade.php` — Top navigation bar (logo, Academy link, theme switcher pills, Login/Profile).
* `resources/views/layouts/_footer.blade.php` — Clean site footer reused on every page (including the 3D landing page).
* `resources/views/academy/index.blade.php` — Explains Hacker Hats (intent) + displays the grid of published courses.
* `resources/views/academy/show.blade.php` — Single course overview + ordered list of its lessons + "Take Quiz" button.
* `resources/views/academy/lesson.blade.php` — Lesson reader + terminal-styled Wireshark/Nmap command card with a Copy button.

> **DO NOT TOUCH:** `database/`, `app/`, `resources/js/landing/`, `resources/views/quiz/`, or `resources/views/admin/`.

---

## 2. What You Need to Build (Page by Page)

1. **Master Layout & Theme Tokens:** Set up the 3 themes (`data-theme="red"`, `"white"`, `"black"`) in `app.css` using the exact semantic names in [06 — Frontend](../06_FRONTEND_AND_3D_HERO.md). Add the 4-line theme boot script and `<meta name="csrf-token">` in `<head>`.
2. **Academy Catalog (`academy/index.blade.php`):**
   * Top section: Short cards explaining **Red Hat**, **White Hat**, and **Black Hat** (teaching that hats represent hacker *intent*).
   * Bottom section: Responsive card grid (`grid-cols-1 md:grid-cols-3`) showing every course's title, difficulty badge, summary, and "Start Course" link.
3. **Course Syllabus (`academy/show.blade.php`):** Course header, numbered clickable lesson list, and a clear button linking to the course quiz.
4. **Lesson Reader (`academy/lesson.blade.php`):** Clean readable article width (`max-w-3xl mx-auto`). If the lesson has a tool (like Wireshark or Nmap), display a dark monospace code box (`font-mono`) with a **Copy** button and Previous/Next lesson navigation.

---

## 3. How to Write It (Beginner Blade & Tailwind Cheat Sheet)

Blade is just regular HTML with 4 helper shortcuts:

* **Reuse your master layout** at the top of every Academy page:
  ```blade
  @extends('layouts.app')
  @section('content')
      <!-- Your page HTML goes here -->
  @endsection
  ```
* **Print data safely** (always use double braces so XSS is blocked):
  ```blade
  <h1>{{ $course->title }}</h1>
  ```
* **Loop over a list** (such as courses or lessons):
  ```blade
  @foreach($courses as$course)
      <!-- One course card -->
  @endforeach
  ```
* **Only show a block when data exists** (like a Wireshark/Nmap command card):
  ```blade
  @if($lesson->tool_command_example)
      <!-- Terminal command card -->
  @endif
  ```
* **Styling rule:** Never write hardcoded hex colors like `bg-[#e11d48]`. Always use our theme classes: `bg-surface` (page background), `bg-panel` (cards), `text-ink` (main text), `text-muted` (secondary text), and `bg-accent` (buttons/highlights).

---

## 4. Your Handoff Contract With Backend (Teammate 3)

Teammate 3's controllers will automatically pass these exact variables into your views—use these exact names:
* **`academy/index.blade.php`** receives: `$hats` (`name`, `slug`, `tagline`, `description`) and `$courses` (`slug`, `title`, `summary`, `difficulty`).
* **`academy/show.blade.php`** receives: `$course` (with `$course->lessons` and `$course->quiz`).
* **`academy/lesson.blade.php`** receives: `$course` and `$lesson` (`title`, `content_markdown`, `tool_name`, `tool_command_example`).

---

## 5. Before Opening Your Pull Request
Follow [01 — Git](../01_GIT_AND_WORKFLOW.md) and [08 — Testing & Clean Code](../08_TESTS_AND_CLEAN_CODE.md):
- [ ] All 3 themes (`red`, `white`, `black`) look readable on desktop and mobile.
- [ ] Zero hardcoded hex colors or inline `<style>` blocks.
- [ ] `npm run build` succeeds with zero errors and `git status` only shows your assigned files.