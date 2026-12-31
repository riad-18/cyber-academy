<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Hat;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class AuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_are_accessible_to_guests(): void
    {
        $this->get('/')->assertOk();
        $this->get('/academy')->assertOk();
        $this->get('/certificates/verify')->assertOk();
    }

    public function test_registration_forces_student_role_and_prevents_privilege_escalation(): void
    {
        $hat = Hat::create([
            'slug' => 'blue',
            'name' => 'Blue Hat',
            'short_label' => 'Blue',
            'title' => 'BLUE HAT',
            'eyebrow' => '01 / DEFENSIVE & BLUE TEAM',
            'tagline' => 'Defense',
            'description' => 'Blue team track',
            'accent_color' => '#3b82f6',
            'image_path' => 'hat-blue.jpg',
            'sort_order' => 1,
        ]);

        $response = $this->post('/register', [
            'name' => 'New Student',
            'email' => 'newstudent@example.com',
            'password' => 'secret123',
            'team' => 'blue',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('academy.index'));
        $this->assertAuthenticated();

        $user = User::where('email', 'newstudent@example.com')->firstOrFail();
        $this->assertSame('student', $user->role);
        $this->assertSame($hat->id, $user->preferred_hat_id);
        $this->assertFalse($user->isAdmin());
    }

    public function test_student_can_login_with_valid_credentials_and_fails_with_wrong_password(): void
    {
        $student = User::factory()->create([
            'email' => 'student@example.com',
            'password' => 'password123',
        ]);

        $this->post('/login', [
            'email' => $student->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', [
            'email' => $student->email,
            'password' => 'password123',
        ])->assertRedirect(route('academy.index'));
        $this->assertAuthenticatedAs($student);
    }

    public function test_logging_in_with_different_hat_updates_user_courses_and_theme(): void
    {
        $redHat = Hat::create([
            'slug' => 'red',
            'name' => 'Red Hat',
            'short_label' => 'Red',
            'title' => 'RED HAT',
            'eyebrow' => '03 / RED',
            'tagline' => 'Red',
            'description' => 'Red track',
            'accent_color' => '#e11d48',
            'image_path' => 'hat-red.jpg',
            'sort_order' => 1,
        ]);

        $whiteHat = Hat::create([
            'slug' => 'white',
            'name' => 'White Hat',
            'short_label' => 'White',
            'title' => 'WHITE HAT',
            'eyebrow' => '02 / WHITE',
            'tagline' => 'White',
            'description' => 'White track',
            'accent_color' => '#f4f5f7',
            'image_path' => 'hat-white.jpg',
            'sort_order' => 2,
        ]);

        Course::create([
            'hat_id' => $redHat->id,
            'slug' => 'red-only-course',
            'title' => 'Red Only Course',
            'summary' => 'Red summary',
            'difficulty' => 'beginner',
            'hours' => 10,
            'is_published' => true,
            'sort_order' => 1,
        ]);

        Course::create([
            'hat_id' => $whiteHat->id,
            'slug' => 'white-only-course',
            'title' => 'White Only Course',
            'summary' => 'White summary',
            'difficulty' => 'beginner',
            'hours' => 12,
            'is_published' => true,
            'sort_order' => 1,
        ]);

        $student = User::factory()->create([
            'email' => 'switcher@example.com',
            'password' => 'password123',
            'preferred_hat_id' => $redHat->id,
        ]);

        // Log in with White Hat selected on /login.
        $this->post('/login', [
            'email' => $student->email,
            'password' => 'password123',
            'team' => 'white',
        ])->assertRedirect(route('academy.index'));

        $student->refresh();
        $this->assertSame($whiteHat->id, $student->preferred_hat_id);

        $this->get('/academy')
            ->assertOk()
            ->assertSee('White Only Course')
            ->assertDontSee('Red Only Course')
            ->assertSee('data-hat="white"', false)
            ->assertSee('data-lock-hat="true"', false);
    }

    public function test_login_endpoint_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'nobody@example.com',
                'password' => 'bad-pass',
            ]);
        }

        $this->post('/login', [
            'email' => 'nobody@example.com',
            'password' => 'bad-pass',
        ])->assertStatus(429);
    }

    public function test_guests_are_redirected_from_protected_routes(): void
    {
        $this->get('/quiz/nmap-reconnaissance')->assertRedirect(route('login'));
        $this->get('/certificates/CA-D282861F')->assertRedirect(route('login'));
        $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));
        $this->get('/admin/manage/students')->assertRedirect(route('admin.login'));
    }

    public function test_student_is_forbidden_from_admin_routes_and_admin_login(): void
    {
        $student = User::factory()->create([
            'email' => 'sara@example.com',
            'password' => 'password123',
        ]);

        $this->post('/admin/login', [
            'username' => $student->email,
            'password' => 'password123',
        ])->assertSessionHasErrors('username');
        $this->assertGuest();

        $this->actingAs($student)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($student)->get('/admin/manage/students')->assertForbidden();
        $this->actingAs($student)->post('/admin/manage/courses', [])->assertForbidden();
    }

    public function test_admin_can_login_access_dashboard_and_logout(): void
    {
        $admin = User::factory()->admin()->create([
            'username' => 'admin@gmail.com',
            'email' => 'admin@gmail.com',
            'password' => 'admin123',
        ]);

        $this->post('/admin/login', [
            'username' => 'admin@gmail.com',
            'password' => 'admin123',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->get('/admin/dashboard')->assertOk();
        $this->get('/admin/manage/students')->assertOk();

        $this->post('/logout', ['redirect_to' => 'admin'])
            ->assertRedirect(route('admin.login'));
        $this->assertGuest();

        // Standard login page also accepts the admin email.
        $this->post('/login', [
            'email' => 'admin@gmail.com',
            'password' => 'admin123',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_policies_enforce_course_visibility_and_record_ownership(): void
    {
        $owner = User::factory()->create();
        $otherStudent = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $publishedCourse = Course::create([
            'slug' => 'published-course',
            'title' => 'Published',
            'summary' => 'Public course',
            'difficulty' => 'beginner',
            'hours' => 10,
            'is_published' => true,
            'sort_order' => 1,
        ]);

        $draftCourse = Course::create([
            'slug' => 'draft-course',
            'title' => 'Draft',
            'summary' => 'Hidden draft',
            'difficulty' => 'beginner',
            'hours' => 5,
            'is_published' => false,
            'sort_order' => 2,
        ]);

        $quiz = Quiz::create([
            'course_id' => $publishedCourse->id,
            'title' => 'Quiz',
            'pass_percentage' => 70,
            'is_published' => true,
        ]);

        $attempt = QuizAttempt::create([
            'user_id' => $owner->id,
            'quiz_id' => $quiz->id,
            'score_percentage' => 100,
            'correct_count' => 1,
            'wrong_count' => 0,
            'passed' => true,
            'completed_at' => now(),
        ]);

        $certificate = Certificate::create([
            'user_id' => $owner->id,
            'course_id' => $publishedCourse->id,
            'quiz_attempt_id' => $attempt->id,
            'verification_code' => 'CA-TEST0001',
            'issued_at' => now(),
        ]);

        $this->assertTrue(Gate::forUser(null)->allows('view', $publishedCourse));
        $this->assertFalse(Gate::forUser(null)->allows('view', $draftCourse));
        $this->assertFalse(Gate::forUser($owner)->allows('view', $draftCourse));
        $this->assertTrue(Gate::forUser($admin)->allows('view', $draftCourse));

        $this->assertTrue(Gate::forUser($owner)->allows('view', $attempt));
        $this->assertFalse(Gate::forUser($otherStudent)->allows('view', $attempt));
        $this->assertTrue(Gate::forUser($admin)->allows('view', $attempt));

        $this->assertTrue(Gate::forUser($owner)->allows('view', $certificate));
        $this->assertFalse(Gate::forUser($otherStudent)->allows('view', $certificate));
        $this->assertTrue(Gate::forUser($admin)->allows('view', $certificate));
    }
}
