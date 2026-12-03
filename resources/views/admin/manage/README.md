# Admin CRUD Manager (Owner: Teammate 5)
* **Files to create here:** Subfolders `courses/`, `lessons/`, `quizzes/` each with `index.blade.php`, `create.blade.php`, `edit.blade.php`.
* **Matching backend:** `app/Http/Controllers/Admin/*ManageController.php` and `app/Http/Requests/Store*Request.php`.
* **Rules:** Every `<form>` must include `@csrf` (and `@method('PUT')` / `@method('DELETE')`). Validate all input in `FormRequest` classes—never pass `$request->all()` to `create()` or `update()`.
* **Reference:** `docs/04_AUTH_AND_SECURITY.md` & `docs/05_BACKEND_AND_API.md`