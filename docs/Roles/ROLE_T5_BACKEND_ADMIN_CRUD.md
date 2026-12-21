# Role Guide — Teammate 5 (Backend C: Admin CRUD & Validation)

> **Navigation:** [Playbook Index](../README.md) | [03 — Database](../03_DATABASE_AND_MIGRATIONS.md) | [04 — Auth & Security](../04_AUTH_AND_SECURITY.md) | [05 — Backend & API](../05_BACKEND_AND_API.md)

## Your Mission in One Sentence
You build the Admin management backend so administrators can safely **Create, Read, Update, and Delete** Courses, Lessons (including Wireshark/Nmap examples), Quizzes, and Questions—with strict validation and zero mass-assignment holes.

---

## 1. Where You Write Your Code (Exact Files)

* **Resource Controllers (`app/Http/Controllers/Admin/`):**
  * `CourseManageController.php`
  * `LessonManageController.php`
  * `QuizManageController.php` (manages Quizzes, Questions, and their Options)
* **Validation Classes (`app/Http/Requests/`):**
  * `StoreCourseRequest.php` & `UpdateCourseRequest.php`
  * `StoreLessonRequest.php` & `UpdateLessonRequest.php`
  * `StoreQuizRequest.php` & `StoreQuestionRequest.php`
* `routes/web.php` — Register `Route::resource(...)` routes strictly inside the `['auth', 'admin']` group.
* `tests/Feature/AdminCourseCrudTest.php` (plus basic CRUD tests for lessons/quizzes).

> **DO NOT TOUCH:** `resources/views/` (coordinate input `name="..."` attributes with Teammate 2), `database/migrations/`, or Teammate 4's `AnalyticsService`.

---

## 2. What Each Controller Must Do

Follow Laravel's standard 7 Resource methods cleanly:
1. `index()` — Return paginated list (`Course::latest()->paginate(15)`) to Teammate 2's `index.blade.php`.
2. `create()` — Load any dropdown options needed (e.g., `$hats = Hat::orderBy('sort_order')->get()`) and return `create.blade.php`.
3. `store(StoreXRequest $request)` — Save using **only** `$request->validated()`, auto-generate a URL-safe `slug` with `Str::slug($title)` if empty, and redirect to `index` with `->with('success', 'Course created successfully.')`.
4. `edit(Course $course)` — Pass the existing model (and dropdown lists) to `edit.blade.php`.
5. `update(UpdateXRequest $request, Course $course)` — Update using `$request->validated()` and redirect with a flash message.
6. `destroy(Course $course)` — Delete the record cleanly and redirect with a flash message.

---

## 3. How to Write It (Security & Clean Code Rules)

* **NEVER write `Model::create($request->all())`:** Always inject your `FormRequest` and call `$request->validated()`.
* **Unique slug rule on updates:** In `UpdateCourseRequest`, ignore the current record's own UUID so saving without changing the slug doesn't fail validation:
  ```php
  'slug' => ['required', 'string', Rule::unique('courses', 'slug')->ignore($this->route('course'))],
  ```
* **Checkbox handling (`is_published`):** HTML unchecked checkboxes aren't sent in POST bodies. Normalize it in your `FormRequest::prepareForValidation()` using `$this->boolean('is_published')`.
* **Quiz Question rule:** When saving a multiple-choice question and its 3–4 options, wrap the save in `DB::transaction()` and validate that at least **one** option is marked `is_correct = true`.

---

## 4. Required Tests Before Opening Your PR
Run `./vendor/bin/pint`, `php artisan test`, and `npm run build` (see [08 — Testing & Clean Code](../08_TESTS_AND_CLEAN_CODE.md)):
- [ ] A logged-in `student` gets `403 Forbidden` on `GET /admin/manage/courses`, `POST`, `PUT`, and `DELETE`.
- [ ] An `admin` can create, update, and delete a course, and the database reflects every change (`assertDatabaseHas` / `assertDatabaseMissing`).
- [ ] Submitting a course with a missing `title` or duplicate `slug` fails validation (`assertSessionHasErrors`) and writes nothing to MySQL.