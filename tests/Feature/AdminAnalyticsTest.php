<?php

namespace Tests\Feature;

use App\Models\AttemptAnswer;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Hat;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_student_cannot_access_admin_analytics(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        $this->getJson(route('internal.admin.analytics'))->assertUnauthorized();
        $this->actingAs($student)->getJson(route('internal.admin.analytics'))->assertForbidden();
        $this->actingAs($student)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_admin_analytics_handles_empty_database_without_division_by_zero(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->getJson(route('internal.admin.analytics'))
            ->assertOk()
            ->assertJsonStructure([
                'kpis' => ['total_students', 'total_attempts', 'overall_pass_rate', 'certificates_issued'],
                'answers_breakdown' => ['correct', 'wrong'],
                'attempts_by_course',
                'hardest_questions',
            ])
            ->assertJson([
                'kpis' => [
                    'total_students' => 0,
                    'total_attempts' => 0,
                    'overall_pass_rate' => 0,
                    'certificates_issued' => 0,
                ],
                'answers_breakdown' => ['correct' => 0, 'wrong' => 0],
                'attempts_by_course' => [],
                'hardest_questions' => [],
            ]);
    }

    public function test_admin_analytics_returns_aggregated_metrics(): void
    {
        $admin = User::factory()->admin()->create();
        $studentA = User::factory()->create();
        $studentB = User::factory()->create();

        $hat = Hat::create([
            'slug' => 'red',
            'name' => 'Red Hat',
            'short_label' => 'Red',
            'title' => 'RED HAT',
            'eyebrow' => '03 / RED HAT',
            'tagline' => 'Recon',
            'description' => 'Red team',
            'accent_color' => '#e11d48',
            'image_path' => 'hat-red.jpg',
            'sort_order' => 1,
        ]);

        $course = Course::create([
            'hat_id' => $hat->id,
            'slug' => 'nmap-course',
            'title' => 'Nmap Basics',
            'summary' => 'Scanning',
            'difficulty' => 'beginner',
            'hours' => 16,
            'is_published' => true,
            'sort_order' => 1,
        ]);

        $quiz = Quiz::create([
            'course_id' => $course->id,
            'title' => 'Nmap Quiz',
            'pass_percentage' => 70,
            'is_published' => true,
        ]);

        $question = Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'Which flag runs SYN scan?',
            'sort_order' => 1,
        ]);

        $right = QuestionOption::create([
            'question_id' => $question->id,
            'option_key' => 'a',
            'option_text' => '-sS',
            'is_correct' => true,
            'sort_order' => 1,
        ]);

        $wrong = QuestionOption::create([
            'question_id' => $question->id,
            'option_key' => 'b',
            'option_text' => '-h',
            'is_correct' => false,
            'sort_order' => 2,
        ]);

        $passAttempt = QuizAttempt::create([
            'user_id' => $studentA->id,
            'quiz_id' => $quiz->id,
            'score_percentage' => 100,
            'correct_count' => 1,
            'wrong_count' => 0,
            'passed' => true,
            'completed_at' => now(),
        ]);

        $failAttempt = QuizAttempt::create([
            'user_id' => $studentB->id,
            'quiz_id' => $quiz->id,
            'score_percentage' => 0,
            'correct_count' => 0,
            'wrong_count' => 1,
            'passed' => false,
            'completed_at' => now(),
        ]);

        AttemptAnswer::create([
            'quiz_attempt_id' => $passAttempt->id,
            'question_id' => $question->id,
            'selected_option_id' => $right->id,
            'is_correct' => true,
        ]);

        AttemptAnswer::create([
            'quiz_attempt_id' => $failAttempt->id,
            'question_id' => $question->id,
            'selected_option_id' => $wrong->id,
            'is_correct' => false,
        ]);

        Certificate::create([
            'user_id' => $studentA->id,
            'course_id' => $course->id,
            'quiz_attempt_id' => $passAttempt->id,
            'verification_code' => 'CA-ANLY0001',
            'issued_at' => now(),
        ]);

        $this->actingAs($admin)
            ->getJson(route('internal.admin.analytics'))
            ->assertOk()
            ->assertJson([
                'kpis' => [
                    'total_students' => 2,
                    'total_attempts' => 2,
                    'overall_pass_rate' => 50,
                    'certificates_issued' => 1,
                ],
                'answers_breakdown' => ['correct' => 1, 'wrong' => 1],
                'attempts_by_course' => [
                    ['course' => 'Nmap Basics', 'attempts' => 2, 'pass_rate' => 50],
                ],
                'hardest_questions' => [
                    ['question' => 'Which flag runs SYN scan?', 'wrong_rate' => 50],
                ],
            ]);
    }
}
