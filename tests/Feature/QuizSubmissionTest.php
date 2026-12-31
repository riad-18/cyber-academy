<?php

namespace Tests\Feature;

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

class QuizSubmissionTest extends TestCase
{
    use RefreshDatabase;

    private function seedSingleQuiz(): array
    {
        $hat = Hat::create([
            'slug' => 'red',
            'name' => 'Red Hat',
            'short_label' => 'Red',
            'title' => 'RED HAT',
            'eyebrow' => '03 / OFFENSIVE & RED HAT',
            'tagline' => 'Recon',
            'description' => 'Red hat track',
            'accent_color' => '#e11d48',
            'image_path' => 'hat-red.jpg',
            'sort_order' => 1,
        ]);

        $course = Course::create([
            'hat_id' => $hat->id,
            'slug' => 'nmap-course',
            'title' => 'Nmap Course',
            'summary' => 'Scanning basics',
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
            'question_text' => 'Which flag detects versions?',
            'explanation' => '-sV probes running service versions.',
            'sort_order' => 1,
        ]);

        $correctOption = QuestionOption::create([
            'question_id' => $question->id,
            'option_key' => 'a',
            'option_text' => '-sV',
            'is_correct' => true,
            'sort_order' => 1,
        ]);

        QuestionOption::create([
            'question_id' => $question->id,
            'option_key' => 'b',
            'option_text' => '-h',
            'is_correct' => false,
            'sort_order' => 2,
        ]);

        return compact('hat', 'course', 'quiz', 'question', 'correctOption');
    }

    public function test_guest_is_redirected_from_quiz_and_my_certificates(): void
    {
        $data = $this->seedSingleQuiz();

        $this->get(route('quiz.show', $data['quiz']))->assertRedirect(route('login'));
        $this->get(route('certificates.index'))->assertRedirect(route('login'));
        $this->postJson(route('internal.quizzes.submit', $data['quiz']), [])->assertUnauthorized();
    }

    public function test_student_can_submit_quiz_earn_certificate_and_verify_publicly(): void
    {
        $student = User::factory()->create(['name' => 'Omar Khaled']);
        $data = $this->seedSingleQuiz();

        $this->actingAs($student)
            ->get(route('quiz.show', $data['quiz']))
            ->assertOk()
            ->assertSee('quiz-form')
            ->assertSee('Which flag detects versions?');

        $response = $this->actingAs($student)->postJson(
            route('internal.quizzes.submit', $data['quiz']),
            [
                'answers' => [
                    [
                        'question_id' => $data['question']->id,
                        'option_id' => $data['correctOption']->id,
                    ],
                ],
            ],
        );

        $response->assertOk()
            ->assertJsonStructure([
                'attempt_id',
                'score_percentage',
                'correct_count',
                'wrong_count',
                'passed',
                'certificate_code',
                'redirect_url',
            ])
            ->assertJson([
                'score_percentage' => 100,
                'correct_count' => 1,
                'wrong_count' => 0,
                'passed' => true,
            ]);

        $attempt = QuizAttempt::firstOrFail();
        $certificate = Certificate::firstOrFail();

        $this->actingAs($student)
            ->get(route('quiz.result', $attempt))
            ->assertOk()
            ->assertSee('You passed!')
            ->assertSee('-sV probes running service versions.');

        $this->actingAs($student)
            ->get(route('certificates.index'))
            ->assertOk()
            ->assertSee($certificate->verification_code);

        $this->actingAs($student)
            ->get(route('certificates.show', $certificate))
            ->assertOk()
            ->assertSee('Omar Khaled')
            ->assertSee($certificate->verification_code);

        // Public verification page works without logging in.
        auth()->logout();
        $this->get(route('certificates.verify', ['code' => strtolower($certificate->verification_code)]))
            ->assertOk()
            ->assertSee('Valid certificate')
            ->assertSee('Omar Khaled');

        $this->get(route('certificates.verify', ['code' => 'CA-NOTFOUND']))
            ->assertOk()
            ->assertSee('No valid certificate was found');
    }

    public function test_other_student_gets_403_on_private_attempt_and_certificate_while_admin_can_view(): void
    {
        $owner = User::factory()->create();
        $otherStudent = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $data = $this->seedSingleQuiz();

        $this->actingAs($owner)->postJson(
            route('internal.quizzes.submit', $data['quiz']),
            [
                'answers' => [
                    [
                        'question_id' => $data['question']->id,
                        'option_id' => $data['correctOption']->id,
                    ],
                ],
            ],
        )->assertOk();

        $attempt = QuizAttempt::firstOrFail();
        $certificate = Certificate::firstOrFail();

        $this->actingAs($otherStudent)->get(route('quiz.result', $attempt))->assertForbidden();
        $this->actingAs($otherStudent)->get(route('certificates.show', $certificate))->assertForbidden();

        $this->actingAs($admin)->get(route('quiz.result', $attempt))->assertOk();
        $this->actingAs($admin)->get(route('certificates.show', $certificate))->assertOk();
    }
}
