# 03 — Database Schema, ERD & Laravel Migrations

> **Navigation:** [← 02 — Architecture & Roles](./02_ARCHITECTURE_AND_ROLES.md) | [Index](./README.md) | [04 — Auth & Security →](./04_AUTH_AND_SECURITY.md)

## What This File Is For
This file defines every MySQL table in our application, how tables connect to each other, where database files live, and how Laravel manages schema changes safely without exporting manual `.sql` dumps.

## Watch Before Writing Database Code
* **Database Design Basics:** [Entity Relationship Diagram (ERD) Tutorial - Part 1](https://www.youtube.com/watch?v=xsg9BDiwiJE)
* **How Migrations Work:** [Laravel Tutorial for Beginners #8 - Database Migrations (Net Ninja)](https://www.youtube.com/watch?v=PgeP3vsWbTc)
* **How Seeders Work:** [Laravel Tutorial for Beginners #11 - Seeders (Net Ninja)](https://www.youtube.com/watch?v=tV9Hb0A-lzc)
* **How Models Connect:** [Laravel Eloquent Relationships Introduction](https://www.youtube.com/watch?v=eza7jkrimCs)

---

## Strict Directory & Ownership Rules
* **`database/migrations/`** *(Tech Lead Managed)* — PHP files that create or alter MySQL tables. **NEVER** put HTML, CSS, or queries here. **NEVER** edit a migration file that has already been merged into `main` (create a new migration instead).
* **`database/seeders/`** — PHP scripts that insert default accounts, Hat themes, Wireshark/Nmap lessons, and sample quizzes so every teammate has identical local test data.
* **`app/Models/`** — One PHP class per table (singular name: `Course.php` maps to `courses`). Only put `$fillable`, casts, relationships, and query scopes here.

---

## Security Decision: Why We Use UUID Primary Keys
Every table uses a **UUID (`char(36)`)** as its primary key instead of auto-incrementing integers (`1, 2, 3`).
* **Why:** Sequential IDs let attackers guess URLs like `/certificates/104` or count how many users exist on our platform. UUIDs (`9d4e2a10-...`) prevent ID enumeration out of the box.
* **How in Laravel:** Use `$table->uuid('id')->primary();` in migrations, `$table->foreignUuid('...')->constrained();` for foreign keys, and add `use HasUuids;` inside every Model.

---

## Entity Relationship Diagram (Renders Visually in GitHub & Obsidian)

```mermaid
erDiagram
    HATS ||--o{ USERS : "preferred_hat"
    HATS ||--o{ COURSES : "categorizes"
    COURSES ||--o{ LESSONS : "contains"
    COURSES ||--o| QUIZZES : "assessed_by"
    QUIZZES ||--o{ QUESTIONS : "includes"
    QUESTIONS ||--o{ QUESTION_OPTIONS : "offers"
    USERS ||--o{ QUIZ_ATTEMPTS : "submits"
    QUIZZES ||--o{ QUIZ_ATTEMPTS : "recorded_in"
    QUIZ_ATTEMPTS ||--o{ ATTEMPT_ANSWERS : "breaks_down"
    QUESTIONS ||--o{ ATTEMPT_ANSWERS : "answered_for"
    USERS ||--o{ CERTIFICATES : "earns"
    COURSES ||--o{ CERTIFICATES : "grants"
    QUIZ_ATTEMPTS ||--o| CERTIFICATES : "verified_by"
```

---

## Complete Table Blueprint (10 Tables)

| Table | Key Columns | Purpose |
| :--- | :--- | :--- |
| **`hats`** | `id` (UUID), `slug` (unique), `name`, `tagline`, `description`, `accent_color`, `sort_order` | Stores the hacker-intent themes (Red Hat, White Hat, Black Hat, etc.) shown on the 3D landing page and Academy intro. |
| **`users`** | `id` (UUID), `name`, `email` (unique), `password`, `role` (`student` / `admin`), `preferred_hat_id` (nullable FK) | Registered students and admins. See [04 — Auth & Security](./04_AUTH_AND_SECURITY.md) for role rules. |
| **`courses`** | `id` (UUID), `hat_id` (nullable FK), `slug` (unique), `title`, `summary`, `difficulty` (`beginner` / `intermediate`), `is_published` (bool), `sort_order` | Top-level academy modules (e.g., *Hacker Hats & Ethics*, *Network Traffic with Wireshark*, *Recon with Nmap*). |
| **`lessons`** | `id` (UUID), `course_id` (FK), `slug`, `title`, `content_markdown` (text), `tool_name` (nullable), `tool_command_example` (nullable), `sort_order` | Individual lessons inside a course, including optional tool breakdown cards (e.g., `nmap -sS -sV target`). |
| **`quizzes`** | `id` (UUID), `course_id` (FK), `title`, `pass_percentage` (tinyInt, default `70`), `is_published` (bool) | Final assessment attached to a course. |
| **`questions`** | `id` (UUID), `quiz_id` (FK), `question_text` (text), `explanation` (text, nullable), `sort_order` | Multiple-choice questions plus an explanation shown after submission. |
| **`question_options`** | `id` (UUID), `question_id` (FK), `option_text` (string), `is_correct` (bool, default `false`) | Answer choices for each question (3–4 per question). |
| **`quiz_attempts`** | `id` (UUID), `user_id` (FK), `quiz_id` (FK), `score_percentage`, `correct_count`, `wrong_count`, `passed` (bool), `completed_at` | Tracks every student submission and pass/fail outcome. |
| **`attempt_answers`** | `id` (UUID), `quiz_attempt_id` (FK), `question_id` (FK), `selected_option_id` (FK), `is_correct` (bool) | Records exact right/wrong answers per question so the Admin Dashboard can graph the hardest questions. |
| **`certificates`** | `id` (UUID), `user_id` (FK), `course_id` (FK), `quiz_attempt_id` (FK), `verification_code` (unique, e.g. `CYB-2026-8F4A`), `issued_at` | Issued automatically when a student passes a quiz; verifiable via unique code. |

---

## Migration & Model Code Pattern (Follow This Standard)

### Example Migration (`database/migrations/xxxx_create_courses_table.php`)
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {$table->uuid('id')->primary();
            $table->foreignUuid('hat_id')->nullable()->constrained('hats')->nullOnDelete();$table->string('slug')->unique();
            $table->string('title');$table->text('summary');
            $table->enum('difficulty', ['beginner', 'intermediate'])->default('beginner');$table->boolean('is_published')->default(false);
            $table->unsignedInteger('sort_order')->default(0);$table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
```

### Example Model (`app/Models/Course.php`)
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Course extends Model
{
    use HasUuids;

    protected $fillable = [
        'hat_id',
        'slug',
        'title',
        'summary',
        'difficulty',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    public function hat(): BelongsTo
    {
        return $this->belongsTo(Hat::class);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('sort_order');
    }

    public function quiz(): HasOne
    {
        return $this->hasOne(Quiz::class);
    }
}
```

---

## Seeder Execution Order (`database/seeders/DatabaseSeeder.php`)
Run seeders in this exact sequence so foreign keys never fail:
1. `HatSeeder` — Inserts Red Hat, White Hat, Black Hat (and optional Grey Hat).
2. `UserSeeder` — Inserts 1 default Admin account + 2 sample Student accounts (local dev only).
3. `CourseAndLessonSeeder` — Inserts starter modules (Hats & Teams, Wireshark basics, Nmap basics).
4. `QuizSeeder` — Inserts questions, options, and a few sample attempts so the Admin Analytics dashboard has data on Day 1.

## Essential Local Commands
```bash
# Apply any new migrations pulled from main
php artisan migrate

# Reset your LOCAL database completely and load fresh sample data (NEVER run on VPS!)
php artisan migrate:fresh --seed
```

---
**Related Docs:** [02 — Architecture & Roles](./02_ARCHITECTURE_AND_ROLES.md) · [04 — Auth & Security](./04_AUTH_AND_SECURITY.md) · [05 — Backend & API](./05_BACKEND_AND_API.md)