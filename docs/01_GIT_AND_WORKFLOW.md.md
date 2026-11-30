# 01 — Git & Team Workflow Guide
> **Navigation:** [Index](./README.md) | **Next:** [02 — Architecture & Roles →](./02_ARCHITECTURE_AND_ROLES.md)

## What This File Is For
Git tracks every change our 6-person team makes so we never overwrite each other's work or pass ZIP files around. You do **not** need to memorize 50 Git commands—only the 6 daily commands below.

## Watch Before Writing Any Code
* **2-Minute Concept Overview:** [Git Explained in 100 Seconds (Fireship)](https://www.youtube.com/watch?v=hwP7WQkmECE)
* **Complete Beginner Walkthrough:** [Git and GitHub for Beginners Crash Course (freeCodeCamp)](https://www.youtube.com/watch?v=RGOj5yH7evk) *(Watch 0:00 to 35:00 before cloning)*

---

## The 4 Non-Negotiable Rules
1. **NEVER work or push directly to `main`.** The `main` branch is protected. Always create a new branch for your task.
2. **One task = one branch.** Do not mix a navbar change and a quiz bug fix in the same branch.
3. **Pull before you branch.** Always get the latest `main` code before starting new work.
4. **No AI-generated copy-paste code.** Write your own code, understand every line, and ask the Tech Lead when stuck. Every Pull Request (PR) is reviewed manually and checked by our automated CI pipeline.

---

## Step 0: One-Time Setup (Run Once on Your PC)
```bash
git config --global user.name "Your Full Name"
git config --global user.email "your-github-email@example.com"
git clone [https://github.com/YOUR_ORG/cyber-academy.git](https://github.com/YOUR_ORG/cyber-academy.git)
cd cyber-academy
```

---

## Your Only 6 Daily Commands

### 1. Sync with the latest `main` branch
```bash
git checkout main
git pull origin main
```

### 2. Create your own task branch
Use the format `type/short-task-name`:
* `feat/` for a new feature (e.g., `feat/lesson-cards`)
* `fix/` for a bug fix (e.g., `fix/quiz-score-math`)
* `style/` for Tailwind/CSS adjustments (e.g., `style/dark-theme-footer`)

```bash
git checkout -b feat/academy-course-list
```

### 3. Check which files you changed
Run this constantly—especially before adding files—to make sure you did not touch someone else's folder:
```bash
git status
```

### 4. Stage ONLY the files you meant to change
```bash
git add resources/views/academy/index.blade.php
```
*(Avoid blindly running `git add .` until you have checked `git status`.)*

### 5. Save a clear snapshot (Commit)
Write short, action-oriented messages explaining **what** you changed:
* **Good:** `git commit -m "feat: build course grid blade template with tailwind"`
* **Bad:** `git commit -m "updates"` or `git commit -m "fixed stuff"`

```bash
git commit -m "feat: add academy course catalog view"
```

### 6. Push your branch and open a Pull Request
```bash
git push -u origin feat/academy-course-list
```
Then open GitHub in your browser, click **Compare & pull request**, briefly describe what you built, and request a review from the Tech Lead.

---

## Emergency Rules ("I Think I Broke Git")
* **NEVER** run `git push --force`, `git reset --hard`, or delete branches on GitHub without asking first.
* If Git shows a **merge conflict**, stop and ping the Tech Lead—fixing it together takes 2 minutes; guessing takes 2 hours.
* ---
**Related Docs:** [02 — Architecture & Directory Map](./02_ARCHITECTURE_AND_ROLES.md) · [08 — Testing & Clean Code](./08_TESTS_AND_CLEAN_CODE.md)