<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Hat;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCourseCrudTest extends TestCase
{
    use RefreshDatabase;

    private function createHat(string $slug = 'blue', string $name = 'Blue Hat'): Hat
    {
        return Hat::create([
            'slug' => $slug,
            'name' => $name,
            'short_label' => ucfirst($slug),
            'title' => strtoupper($name),
            'eyebrow' => '01 / BLUE',
            'tagline' => 'Defense',
            'description' => 'Blue track',
            'accent_color' => '#3b82f6',
            'image_path' => 'hat-blue.jpg',
            'sort_order' => 1,
        ]);
    }

    public function test_student_is_forbidden_from_all_admin_crud_endpoints(): void
    {
        $student = User::factory()->create();
        $hat = $this->createHat();
        $course = Course::create([
            'hat_id' => $hat->id,
            'slug' => 'firewall-basics',
            'title' => 'Firewall Basics',
            'summary' => 'Defense basics',
            'difficulty' => 'beginner',
            'hours' => 10,
            'is_published' => true,
            'sort_order' => 1,
        ]);

        $this->actingAs($student)->post(route('admin.courses.store'), [])->assertForbidden();
        $this->actingAs($student)->put(route('admin.courses.update', $course->slug), [])->assertForbidden();
        $this->actingAs($student)->delete(route('admin.courses.destroy', $course->slug))->assertForbidden();
        $this->actingAs($student)->post(route('admin.lessons.store', $course->slug), [])->assertForbidden();
        $this->actingAs($student)->post(route('admin.quizzes.questions.store', $course->slug), [])->assertForbidden();
    }

    public function test_admin_can_create_update_and_soft_delete_course_with_validation(): void
    {
        $admin = User::factory()->admin()->create();
        $this->createHat('blue', 'Blue Hat');

        $this->actingAs($admin)
            ->post(route('admin.courses.store'), ['title' => ''])
            ->assertSessionHasErrors(['title', 'description', 'team', 'level', 'hours', 'image']);

        $this->actingAs($admin)->post(route('admin.courses.store'), [
            'title' => 'Firewall Basics',
            'description' => 'Protect networks with rules.',
            'team' => 'blue',
            'level' => 'Beginner',
            'hours' => 12,
            'image' => 'servers.jpg',
            'is_published' => '1',
        ])->assertRedirect(route('admin.dashboard'));

        $course = Course::where('slug', 'firewall-basics')->firstOrFail();
        $this->assertTrue($course->is_published);

        $this->actingAs($admin)->put(route('admin.courses.update', $course->slug), [
            'title' => 'Firewall Basics v2',
            'description' => 'Updated summary.',
            'team' => 'blue',
            'level' => 'Intermediate',
            'hours' => 15,
            'image' => 'shield.jpg',
        ])->assertRedirect(route('admin.dashboard'));

        $course->refresh();
        $this->assertSame('Firewall Basics v2', $course->title);
        $this->assertSame('intermediate', $course->difficulty);
        $this->assertFalse($course->is_published);

        $this->actingAs($admin)
            ->delete(route('admin.courses.destroy', $course->slug))
            ->assertRedirect(route('admin.dashboard'));

        $this->assertSoftDeleted('courses', ['id' => $course->id]);
    }

    public function test_admin_can_manage_lessons_and_quiz_questions_and_archive_students(): void
    {
        $admin = User::factory()->admin()->create();
        $otherAdmin = User::factory()->admin()->create();
        $hat = $this->createHat('red', 'Red Hat');
        $student = User::factory()->create(['preferred_hat_id' => $hat->id, 'name' => 'Sara Ahmed']);

        $course = Course::create([
            'hat_id' => $hat->id,
            'slug' => 'nmap-crud',
            'title' => 'Nmap CRUD',
            'summary' => 'Scanning',
            'difficulty' => 'beginner',
            'hours' => 8,
            'is_published' => true,
            'sort_order' => 1,
        ]);

        // Add and soft-delete a lesson.
        $this->actingAs($admin)->post(route('admin.lessons.store', $course->slug), [
            'title' => 'Port Scanning 101',
            'content_markdown' => 'Use `-sS` safely in labs.',
            'tool_name' => 'Nmap',
            'tool_command_example' => 'nmap -sS 127.0.0.1',
        ])->assertRedirect(route('admin.lessons.index', $course->slug));

        $lesson = Lesson::firstOrFail();
        $this->actingAs($admin)
            ->delete(route('admin.lessons.destroy', ['course' => $course->slug, 'lesson' => $lesson]))
            ->assertRedirect(route('admin.lessons.index', $course->slug));
        $this->assertSoftDeleted('lessons', ['id' => $lesson->id]);

        // Add a quiz question (auto-creates quiz + 4 options) and soft-delete it.
        $this->actingAs($admin)->post(route('admin.quizzes.questions.store', $course->slug), [
            'question' => 'What does -sV detect?',
            'explanation' => 'Service versions.',
            'option_a' => 'Service versions',
            'option_b' => 'Colors',
            'option_c' => 'Fonts',
            'option_d' => 'Audio',
            'correct' => 'a',
        ])->assertRedirect(route('admin.quizzes.questions', $course->slug));

        $question = Question::firstOrFail();
        $this->assertSame(4, $question->options()->count());
        $this->assertSame(1, $question->options()->where('is_correct', true)->count());

        $this->actingAs($admin)
            ->delete(route('admin.quizzes.questions.destroy', ['course' => $course->slug, 'question' => $question]))
            ->assertRedirect(route('admin.quizzes.questions', $course->slug));
        $this->assertSoftDeleted('questions', ['id' => $question->id]);

        // Filter and soft-delete student; blocking admin deletion via student endpoint.
        $this->actingAs($admin)
            ->get(route('admin.students.index', ['team' => 'red', 'search' => 'Sara']))
            ->assertOk()
            ->assertSee('Sara Ahmed');

        $this->actingAs($admin)
            ->delete(route('admin.students.destroy', $otherAdmin))
            ->assertForbidden();

        $this->actingAs($admin)
            ->delete(route('admin.students.destroy', $student))
            ->assertRedirect(route('admin.students.index'));
        $this->assertSoftDeleted('users', ['id' => $student->id]);
    }
}
