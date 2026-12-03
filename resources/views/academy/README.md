# Academy Pages (Owner: Teammate 2)
* **Files to create here:** `index.blade.php` (hat intro + course grid), `show.blade.php` (course syllabus), `lesson.blade.php` (lesson reader + Wireshark/Nmap command card).
* **Matching controllers:** `app/Http/Controllers/Academy/CourseController.php` & `LessonController.php`.
* **Rules:** Always extend `layouts.app`. Escape all output with `{{ }}`. Add a Copy Command button for Wireshark/Nmap code cards.
* **NEVER put here:** Raw SQL queries or heavy PHP logic.
* **Reference:** `docs/05_BACKEND_AND_API.md` & `docs/06_FRONTEND_AND_3D_HERO.md`