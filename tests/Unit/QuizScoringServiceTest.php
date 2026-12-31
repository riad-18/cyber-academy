<?php

namespace Tests\Unit;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\User;
use App\Services\QuizScoringService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class QuizScoringServiceTest extends TestCase
{
    use RefreshDatabase;

    private function createQuizWithTwoQuestions(): array
    {
        $course = Course::create([
            'slug' => 'nmap-unit-course',
            'title' => 'Nmap Course',
            'summary' => 'Test summary',
            'difficulty' => 'beginner',
            'hours' => 10,
            'is_published' => true,
            'sort_order' => 1,
        ]);

        $quiz = Quiz::create([
            'course_id' => $course->id,
            'title' => 'Nmap Quiz',
            'pass_percentage' => 70,
            'is_published' => true,
        ]);

        $q1 = Question::create(['quiz_id' => $quiz->id, 'question_text' => 'Q1', 'sort_order' => 1]);
        $q1Right = QuestionOption::create(['question_id' => $q1->id, 'option_key' => 'a', 'option_text' => 'Right 1', 'is_correct' => true, 'sort_order' => 1]);
        $q1Wrong = QuestionOption::create(['question_id' => $q1->id, 'option_key' => 'b', 'option_text' => 'Wrong 1', 'is_correct' => false, 'sort_order' => 2]);

        $q2 = Question::create(['quiz_id' => $quiz->id, 'question_text' => 'Q2', 'sort_order' => 2]);
        $q2Right = QuestionOption::create(['question_id' => $q2->id, 'option_key' => 'a', 'option_text' => 'Right 2', 'is_correct' => true, 'sort_order' => 1]);
        $q2Wrong = QuestionOption::create(['question_id' => $q2->id, 'option_key' => 'b', 'option_text' => 'Wrong 2', 'is_correct' => false, 'sort_order' => 2]);

        return compact('quiz', 'q1', 'q1Right', 'q1Wrong', 'q2', 'q2Right', 'q2Wrong');
    }

    public function test_passing_grade_creates_attempt_answers_and_reuses_certificate_on_retake(): void
    {
        $user = User::factory()->create();
        $data = $this->createQuizWithTwoQuestions();
        $service = new QuizScoringService;

        $answers = [
            ['question_id' => $data['q1']->id, 'option_id' => $data['q1Right']->id],
            ['question_id' => $data['q2']->id, 'option_id' => $data['q2Right']->id],
        ];

        $firstAttempt = $service->grade($user, $data['quiz'], $answers);
        $this->assertTrue($firstAttempt->passed);
        $this->assertSame(100, $firstAttempt->score_percentage);
        $this->assertSame(2, $firstAttempt->correct_count);
        $this->assertSame(0, $firstAttempt->wrong_count);
        $this->assertSame(1, Certificate::count());
        $this->assertStringStartsWith('CA-', Certificate::firstOrFail()->verification_code);

        // Retaking should not create a duplicate certificate for the same course.
        $service->grade($user, $data['quiz'], $answers);
        $this->assertSame(1, Certificate::count());
    }

    public function test_failing_grade_does_not_issue_certificate(): void
    {
        $user = User::factory()->create();
        $data = $this->createQuizWithTwoQuestions();
        $service = new QuizScoringService;

        $attempt = $service->grade($user, $data['quiz'], [
            ['question_id' => $data['q1']->id, 'option_id' => $data['q1Right']->id],
            ['question_id' => $data['q2']->id, 'option_id' => $data['q2Wrong']->id],
        ]);

        $this->assertFalse($attempt->passed);
        $this->assertSame(50, $attempt->score_percentage);
        $this->assertSame(0, Certificate::count());
    }

    public function test_duplicate_question_cannot_inflate_score(): void
    {
        $user = User::factory()->create();
        $data = $this->createQuizWithTwoQuestions();
        $service = new QuizScoringService;

        $attempt = $service->grade($user, $data['quiz'], [
            ['question_id' => $data['q1']->id, 'option_id' => $data['q1Right']->id],
            ['question_id' => $data['q1']->id, 'option_id' => $data['q1Right']->id],
        ]);

        $this->assertFalse($attempt->passed);
        $this->assertSame(1, $attempt->correct_count);
        $this->assertSame(1, $attempt->wrong_count);
        $this->assertSame(50, $attempt->score_percentage);
    }

    public function test_mismatched_question_and_option_is_rejected(): void
    {
        $user = User::factory()->create();
        $data = $this->createQuizWithTwoQuestions();
        $service = new QuizScoringService;

        $this->expectException(ValidationException::class);

        $service->grade($user, $data['quiz'], [
            ['question_id' => $data['q1']->id, 'option_id' => $data['q2Right']->id],
        ]);
    }
}
