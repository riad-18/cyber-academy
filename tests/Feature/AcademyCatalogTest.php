<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Hat;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademyCatalogTest extends TestCase
{
    use RefreshDatabase;

    private function createHat(string $slug, string $name, int $order = 1): Hat
    {
        return Hat::create([
            'slug' => $slug,
            'name' => $name,
            'short_label' => ucfirst($slug),
            'title' => strtoupper($name),
            'eyebrow' => '0'.$order.' / TEST TRACK',
            'tagline' => 'Track tagline',
            'description' => 'Track description',
            'accent_color' => '#3b82f6',
            'image_path' => 'hat-blue.jpg',
            'sort_order' => $order,
        ]);
    }

    public function test_landing_and_academy_load_published_records_from_database(): void
    {
        $hat = $this->createHat('red', 'Red Hat', 1);

        Course::create([
            'hat_id' => $hat->id,
            'slug' => 'nmap-recon',
            'title' => 'Nmap Recon',
            'summary' => 'Learn scanning basics.',
            'difficulty' => 'beginner',
            'hours' => 16,
            'cover_image' => 'red-desk.jpg',
            'is_published' => true,
            'sort_order' => 1,
        ]);

        Course::create([
            'hat_id' => $hat->id,
            'slug' => 'secret-draft',
            'title' => 'Secret Draft Course',
            'summary' => 'Should stay hidden.',
            'difficulty' => 'beginner',
            'hours' => 8,
            'is_published' => false,
            'sort_order' => 2,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('RED HAT');

        $this->get('/academy')
            ->assertOk()
            ->assertSee('Nmap Recon')
            ->assertDontSee('Secret Draft Course');
    }

    public function test_academy_uses_logged_in_student_preferred_hat_and_name(): void
    {
        $blueHat = $this->createHat('blue', 'Blue Hat', 1);
        $redHat = $this->createHat('red', 'Red Hat', 2);

        Course::create([
            'hat_id' => $blueHat->id,
            'slug' => 'wireshark-basics',
            'title' => 'Wireshark Basics',
            'summary' => 'Packet analysis.',
            'difficulty' => 'beginner',
            'hours' => 18,
            'is_published' => true,
            'sort_order' => 1,
        ]);

        Course::create([
            'hat_id' => $redHat->id,
            'slug' => 'red-ops',
            'title' => 'Red Ops',
            'summary' => 'Offensive ops.',
            'difficulty' => 'intermediate',
            'hours' => 20,
            'is_published' => true,
            'sort_order' => 1,
        ]);

        $student = User::factory()->create([
            'name' => 'Lina Haddad',
            'preferred_hat_id' => $blueHat->id,
        ]);

        $this->actingAs($student)
            ->get('/academy')
            ->assertOk()
            ->assertSee('Lina Haddad')
            ->assertSee('Wireshark Basics')
            ->assertDontSee('Red Ops')
            ->assertSee('data-hat="blue"', false)
            ->assertSee('data-lock-hat="true"', false);

        // Switching to Red Hat updates session and displays Red Hat courses and color.
        $this->actingAs($student)
            ->get('/academy?hat=red')
            ->assertOk()
            ->assertSee('Red Ops')
            ->assertDontSee('Wireshark Basics')
            ->assertSee('data-hat="red"', false);

        // Subsequent /academy visit remembers the chosen hat.
        $this->actingAs($student)
            ->get('/academy')
            ->assertOk()
            ->assertSee('Red Ops')
            ->assertDontSee('Wireshark Basics');

        // All Tracks displays courses from every hat track.
        $this->actingAs($student)
            ->get('/academy?hat=all')
            ->assertOk()
            ->assertSee('Wireshark Basics')
            ->assertSee('Red Ops');
    }

    public function test_draft_course_returns_404_for_guests_and_students_but_opens_for_admin(): void
    {
        $hat = $this->createHat('red', 'Red Hat', 1);
        $student = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $draft = Course::create([
            'hat_id' => $hat->id,
            'slug' => 'hidden-course',
            'title' => 'Hidden Course',
            'summary' => 'Draft summary.',
            'difficulty' => 'beginner',
            'hours' => 4,
            'is_published' => false,
            'sort_order' => 1,
        ]);

        $this->get(route('academy.courses.show', $draft->slug))->assertNotFound();
        $this->actingAs($student)->get(route('academy.courses.show', $draft->slug))->assertNotFound();
        $this->actingAs($admin)->get(route('academy.courses.show', $draft->slug))->assertOk()->assertSee('Hidden Course');
    }

    public function test_lesson_reader_renders_tool_card_strips_xss_and_scopes_to_course(): void
    {
        $hat = $this->createHat('red', 'Red Hat', 1);

        $courseA = Course::create([
            'hat_id' => $hat->id,
            'slug' => 'nmap-course',
            'title' => 'Nmap Course',
            'summary' => 'Scanning.',
            'difficulty' => 'beginner',
            'hours' => 12,
            'is_published' => true,
            'sort_order' => 1,
        ]);

        $courseB = Course::create([
            'hat_id' => $hat->id,
            'slug' => 'other-course',
            'title' => 'Other Course',
            'summary' => 'Other.',
            'difficulty' => 'beginner',
            'hours' => 6,
            'is_published' => true,
            'sort_order' => 2,
        ]);

        $lessonA = Lesson::create([
            'course_id' => $courseA->id,
            'slug' => 'syn-scan',
            'title' => 'SYN Scanning',
            'content_markdown' => "Safe intro text.\n\n<script>alert('xss')</script>",
            'tool_name' => 'Nmap',
            'tool_command_example' => 'nmap -sS -sV -O 192.168.1.10',
            'sort_order' => 1,
        ]);

        $lessonB = Lesson::create([
            'course_id' => $courseB->id,
            'slug' => 'other-lesson',
            'title' => 'Other Lesson',
            'content_markdown' => 'Belongs to course B.',
            'sort_order' => 1,
        ]);

        $this->get(route('academy.courses.show', $courseA->slug))
            ->assertOk()
            ->assertSee('SYN Scanning');

        $this->get(route('academy.lessons.show', ['course' => $courseA->slug, 'lesson' => $lessonA->slug]))
            ->assertOk()
            ->assertSee('Safe intro text.')
            ->assertSee('nmap -sS -sV -O 192.168.1.10')
            ->assertSee('Copy command')
            ->assertDontSee("alert('xss')", false);

        // Wrong course/lesson pairing must return 404.
        $this->get('/academy/courses/'.$courseA->slug.'/'.$lessonB->slug)->assertNotFound();
    }
}
