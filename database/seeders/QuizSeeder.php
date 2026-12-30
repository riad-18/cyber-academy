<?php

namespace Database\Seeders;

use App\Models\AttemptAnswer;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    private const DEFAULT_PASS_PERCENTAGE = 70;

    public function run(): void
    {
        $definitions = [
            'nmap-reconnaissance' => [
                'title' => 'Nmap Reconnaissance Quiz',
                'questions' => [
                    [
                        'text' => 'What is Nmap mainly used for?',
                        'explanation' => 'Nmap is a network scanner used to discover hosts, open ports, and running services.',
                        'correct' => 'a',
                        'options' => [
                            'a' => 'Network discovery and port scanning',
                            'b' => 'Editing photos',
                            'c' => 'Sending emails',
                            'd' => 'Writing reports',
                        ],
                    ],
                    [
                        'text' => 'Which Nmap option detects service versions?',
                        'explanation' => '-sV probes open ports to determine the service and version information.',
                        'correct' => 'c',
                        'options' => [
                            'a' => '-v',
                            'b' => '-oN',
                            'c' => '-sV',
                            'd' => '-h',
                        ],
                    ],
                    [
                        'text' => 'What does an open port mean?',
                        'explanation' => 'An open port indicates a service is actively listening and accepting connections.',
                        'correct' => 'b',
                        'options' => [
                            'a' => 'A firewall blocks it',
                            'b' => 'The service accepts connections',
                            'c' => 'The computer is off',
                            'd' => 'The cable is broken',
                        ],
                    ],
                ],
            ],
            'attack-surface-mapping' => [
                'title' => 'Attack Surface Mapping Quiz',
                'questions' => [
                    [
                        'text' => 'What is the attack surface?',
                        'explanation' => 'The attack surface is the sum of every point where an unauthorized user can try to enter or extract data.',
                        'correct' => 'd',
                        'options' => [
                            'a' => 'The size of the screen',
                            'b' => 'The office desk',
                            'c' => 'The CPU speed',
                            'd' => 'All the points where an attacker could try to get in',
                        ],
                    ],
                    [
                        'text' => 'Which one is part of the attack surface?',
                        'explanation' => 'Any publicly reachable endpoint such as a login page can be probed by attackers.',
                        'correct' => 'a',
                        'options' => [
                            'a' => 'A public login page',
                            'b' => 'The logo color',
                            'c' => 'A switched-off USB stick',
                            'd' => 'The wall paint',
                        ],
                    ],
                    [
                        'text' => 'A subdomain like dev.example.com is an example of:',
                        'explanation' => 'Subdomains often point to staging or legacy services that expand the exposed attack surface.',
                        'correct' => 'c',
                        'options' => [
                            'a' => 'A password',
                            'b' => 'An antivirus',
                            'c' => 'An asset that may expose services',
                            'd' => 'A firewall rule',
                        ],
                    ],
                ],
            ],
            'red-team-operations' => [
                'title' => 'Red Team Operations Quiz',
                'questions' => [
                    [
                        'text' => 'What must exist before starting a red team engagement?',
                        'explanation' => 'Written authorization and clear rules of engagement define legal scope and safety boundaries.',
                        'correct' => 'b',
                        'options' => [
                            'a' => 'A social media announcement',
                            'b' => 'Written authorization and scope',
                            'c' => 'Permission to ignore downtime limits',
                            'd' => 'No logging on the target',
                        ],
                    ],
                    [
                        'text' => 'What is the primary goal of a red team exercise?',
                        'explanation' => 'Red teams emulate realistic threats so defenders can measure and improve detection and response.',
                        'correct' => 'a',
                        'options' => [
                            'a' => 'Test and improve real defensive readiness',
                            'b' => 'Permanently delete production backups',
                            'c' => 'Replace the blue team completely',
                            'd' => 'Hide vulnerabilities from management',
                        ],
                    ],
                ],
            ],
        ];

        $seededQuizzes = [];

        foreach ($definitions as $courseSlug => $definition) {
            $course = Course::where('slug', $courseSlug)->first();
            if (! $course) {
                continue;
            }

            $quiz = Quiz::withTrashed()->updateOrCreate(
                ['course_id' => $course->id],
                [
                    'title' => $definition['title'],
                    'pass_percentage' => self::DEFAULT_PASS_PERCENTAGE,
                    'is_published' => true,
                    'deleted_at' => null,
                ],
            );

            $seededQuizzes[$courseSlug] = $quiz;

            foreach ($definition['questions'] as $index => $qData) {
                $question = Question::withTrashed()->updateOrCreate(
                    ['quiz_id' => $quiz->id, 'question_text' => $qData['text']],
                    [
                        'explanation' => $qData['explanation'],
                        'sort_order' => $index + 1,
                        'deleted_at' => null,
                    ],
                );

                $optOrder = 1;
                foreach ($qData['options'] as $key => $text) {
                    QuestionOption::updateOrCreate(
                        ['question_id' => $question->id, 'option_key' => $key],
                        [
                            'option_text' => $text,
                            'is_correct' => $key === $qData['correct'],
                            'sort_order' => $optOrder++,
                        ],
                    );
                }
            }
        }

        if (app()->environment(['local', 'testing'])) {
            $this->seedSampleAttemptsAndCertificate($seededQuizzes);
        }
    }

    /**
     * @param  array<string, Quiz>  $seededQuizzes
     */
    private function seedSampleAttemptsAndCertificate(array $seededQuizzes): void
    {
        $omar = User::where('email', 'omar@example.com')->first();
        $sara = User::where('email', 'sara@example.com')->first();

        if ($omar) {
            $attemptsBySlug = [];
            foreach (['nmap-reconnaissance', 'attack-surface-mapping', 'red-team-operations'] as $slug) {
                if (isset($seededQuizzes[$slug])) {
                    $attemptsBySlug[$slug] = $this->recordPassingAttempt($omar, $seededQuizzes[$slug]);
                }
            }

            $nmapCourse = Course::where('slug', 'nmap-reconnaissance')->first();
            $nmapAttempt = $attemptsBySlug['nmap-reconnaissance'] ?? null;
            if ($nmapCourse && $nmapAttempt) {
                Certificate::withTrashed()->firstOrCreate(
                    ['user_id' => $omar->id, 'course_id' => $nmapCourse->id],
                    [
                        'quiz_attempt_id' => $nmapAttempt->id,
                        'verification_code' => 'CA-D282861F',
                        'issued_at' => '2026-12-22 10:00:00',
                    ],
                );
            }
        }

        if ($sara && isset($seededQuizzes['nmap-reconnaissance'])) {
            $this->recordPassingAttempt($sara, $seededQuizzes['nmap-reconnaissance']);
        }
    }

    private function recordPassingAttempt(User $user, Quiz $quiz): QuizAttempt
    {
        $existing = QuizAttempt::where('user_id', $user->id)
            ->where('quiz_id', $quiz->id)
            ->first();

        if ($existing) {
            return $existing;
        }

        $questions = $quiz->questions()->with('options')->get();
        $attempt = QuizAttempt::create([
            'user_id' => $user->id,
            'quiz_id' => $quiz->id,
            'score_percentage' => 100,
            'correct_count' => $questions->count(),
            'wrong_count' => 0,
            'passed' => true,
            'completed_at' => '2026-12-22 10:00:00',
        ]);

        foreach ($questions as $question) {
            $correctOption = $question->options->firstWhere('is_correct', true);
            if (! $correctOption) {
                continue;
            }

            AttemptAnswer::create([
                'quiz_attempt_id' => $attempt->id,
                'question_id' => $question->id,
                'selected_option_id' => $correctOption->id,
                'is_correct' => true,
            ]);
        }

        return $attempt;
    }
}
