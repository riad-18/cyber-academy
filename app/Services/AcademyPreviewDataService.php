<?php

namespace App\Services;

use Illuminate\Support\Str;

/**
 * Temporary in-memory preview dataset mirrored from frontend-NN.
 * Replace each method with Eloquent queries once migrations and seeders
 * from docs/03_DATABASE_AND_MIGRATIONS.md are implemented.
 */
class AcademyPreviewDataService
{
    private const DEFAULT_PASS_PERCENTAGE = 70;

    public function hats(): array
    {
        return [
            'blue' => [
                'short' => 'Blue',
                'label' => 'Blue Hat',
                'title' => 'BLUE HAT',
                'eyebrow' => '01 / DEFENSIVE & BLUE TEAM',
                'headline' => 'Threat detection, packet forensics & resilient defense.',
                'desc' => 'Master Wireshark traffic analysis, defensive architecture, and incident response—carried directly into your Academy workspace.',
                'image' => 'hat-blue.jpg',
            ],
            'white' => [
                'short' => 'White',
                'label' => 'White Hat',
                'title' => 'WHITE HAT',
                'eyebrow' => '02 / ETHICAL & WHITE HAT',
                'headline' => 'Authorized testing, ethics & security engineering.',
                'desc' => 'Learn how ethical hackers uncover vulnerabilities responsibly, write clean security reports, and protect real systems.',
                'image' => 'hat-white.jpg',
            ],
            'red' => [
                'short' => 'Red',
                'label' => 'Red Hat',
                'title' => 'RED HAT',
                'eyebrow' => '03 / OFFENSIVE & RED HAT',
                'headline' => 'Adversarial simulation, recon & active probing.',
                'desc' => 'Explore Nmap reconnaissance, attack surface mapping, and offensive security tactics in controlled, beginner-friendly labs.',
                'image' => 'hat-red.jpg',
            ],
        ];
    }

    public function teams(): array
    {
        return [
            'blue' => 'Blue Hat',
            'white' => 'White Hat',
            'red' => 'Red Hat',
        ];
    }

    public function levels(): array
    {
        return ['Beginner', 'Intermediate', 'Advanced'];
    }

    public function courseImages(): array
    {
        return ['analyst.jpg', 'red-desk.jpg', 'servers.jpg', 'shield.jpg', 'team.jpg'];
    }

    public function defaultPassPercentage(): int
    {
        return self::DEFAULT_PASS_PERCENTAGE;
    }

    public function courses(): array
    {
        return [
            [
                'slug' => 'junior-cybersecurity-analyst',
                'title' => 'Junior Cybersecurity Analyst',
                'team' => 'blue',
                'team_label' => 'Blue Hat',
                'level' => 'Beginner',
                'hours' => 24,
                'image' => 'shield.jpg',
                'description' => 'Build core monitoring, triage, and security operations foundations.',
                'question_count' => 0,
                'passed_count' => 0,
                'quiz_passed' => false,
            ],
            [
                'slug' => 'wireshark-traffic-analysis',
                'title' => 'Wireshark Traffic Analysis',
                'team' => 'blue',
                'team_label' => 'Blue Hat',
                'level' => 'Intermediate',
                'hours' => 18,
                'image' => 'analyst.jpg',
                'description' => 'Inspect live packets, protocols, and suspicious traffic patterns with Wireshark.',
                'question_count' => 0,
                'passed_count' => 0,
                'quiz_passed' => false,
            ],
            [
                'slug' => 'incident-response-basics',
                'title' => 'Incident Response Basics',
                'team' => 'blue',
                'team_label' => 'Blue Hat',
                'level' => 'Intermediate',
                'hours' => 20,
                'image' => 'servers.jpg',
                'description' => 'Contain, investigate, and recover from security incidents methodically.',
                'question_count' => 0,
                'passed_count' => 0,
                'quiz_passed' => false,
            ],
            [
                'slug' => 'nmap-reconnaissance',
                'title' => 'Nmap Reconnaissance',
                'team' => 'red',
                'team_label' => 'Red Hat',
                'level' => 'Beginner',
                'hours' => 16,
                'image' => 'red-desk.jpg',
                'description' => 'Scan networks and discover hosts, ports, and services in safe labs.',
                'question_count' => 3,
                'passed_count' => 2,
                'quiz_passed' => true,
            ],
            [
                'slug' => 'attack-surface-mapping',
                'title' => 'Attack Surface Mapping',
                'team' => 'red',
                'team_label' => 'Red Hat',
                'level' => 'Intermediate',
                'hours' => 20,
                'image' => 'shield.jpg',
                'description' => 'Find every entry point of a target before an attacker does.',
                'question_count' => 3,
                'passed_count' => 1,
                'quiz_passed' => false,
            ],
            [
                'slug' => 'red-team-operations',
                'title' => 'Red Team Operations',
                'team' => 'red',
                'team_label' => 'Red Hat',
                'level' => 'Intermediate',
                'hours' => 30,
                'image' => 'analyst.jpg',
                'description' => 'Plan and run adversarial simulations against a controlled environment.',
                'question_count' => 2,
                'passed_count' => 1,
                'quiz_passed' => false,
            ],
            [
                'slug' => 'ethical-hacking-foundations',
                'title' => 'Ethical Hacking Foundations',
                'team' => 'white',
                'team_label' => 'White Hat',
                'level' => 'Beginner',
                'hours' => 22,
                'image' => 'shield.jpg',
                'description' => 'Understand authorization, scoping, ethics, and responsible disclosure.',
                'question_count' => 0,
                'passed_count' => 0,
                'quiz_passed' => false,
            ],
            [
                'slug' => 'vulnerability-reporting',
                'title' => 'Vulnerability Reporting',
                'team' => 'white',
                'team_label' => 'White Hat',
                'level' => 'Beginner',
                'hours' => 10,
                'image' => 'team.jpg',
                'description' => 'Document reproducible findings with clear severity and remediation steps.',
                'question_count' => 0,
                'passed_count' => 0,
                'quiz_passed' => false,
            ],
            [
                'slug' => 'secure-web-development',
                'title' => 'Secure Web Development',
                'team' => 'white',
                'team_label' => 'White Hat',
                'level' => 'Intermediate',
                'hours' => 26,
                'image' => 'servers.jpg',
                'description' => 'Prevent XSS, CSRF, SQL injection, and broken access control in web apps.',
                'question_count' => 0,
                'passed_count' => 0,
                'quiz_passed' => false,
            ],
        ];
    }

    public function findCourse(string $slug): ?array
    {
        foreach ($this->courses() as $course) {
            if ($course['slug'] === $slug) {
                return $course;
            }
        }

        return null;
    }

    public function studentDashboardData(string $team = 'red'): array
    {
        $trackKey = array_key_exists($team, $this->teams()) ? $team : 'red';
        $trackCourses = array_values(array_filter(
            $this->courses(),
            fn (array $course): bool => $course['team'] === $trackKey,
        ));

        $passedCount = count(array_filter($trackCourses, fn (array $course): bool => $course['quiz_passed']));
        $totalCount = count($trackCourses);
        $totalHours = array_sum(array_column($trackCourses, 'hours'));
        $teamStudents = count(array_filter(
            $this->allStudents(),
            fn (array $student): bool => $student['team'] === $trackKey,
        ));

        $percentage = $totalCount > 0 ? (int) round(($passedCount / $totalCount) * 100) : 0;

        return [
            'initialHat' => $trackKey,
            'studentName' => 'Sara Ahmed',
            'track' => [
                'slug' => $trackKey,
                'name' => $this->teams()[$trackKey],
            ],
            'stats' => [
                'course_count' => $totalCount,
                'total_hours' => $totalHours,
                'team_students' => $teamStudents,
            ],
            'progress' => [
                'passed' => $passedCount,
                'total' => $totalCount,
                'percentage' => $percentage,
                'is_complete' => $totalCount > 0 && $passedCount >= $totalCount,
            ],
            'certificateCode' => 'CA-D282861F',
            'courses' => $trackCourses,
        ];
    }

    public function allStudents(): array
    {
        return [
            [
                'id' => 4,
                'name' => 'Sara Ahmed',
                'email' => 'sara@example.com',
                'team' => 'red',
                'team_label' => 'Red Hat',
                'passed' => 1,
                'total' => 3,
                'progress_pct' => 33,
                'certificate_code' => null,
                'joined_on' => 'Dec 22, 2026',
            ],
            [
                'id' => 3,
                'name' => 'Omar Khaled',
                'email' => 'omar@example.com',
                'team' => 'red',
                'team_label' => 'Red Hat',
                'passed' => 3,
                'total' => 3,
                'progress_pct' => 100,
                'certificate_code' => 'CA-D282861F',
                'joined_on' => 'Dec 22, 2026',
            ],
            [
                'id' => 2,
                'name' => 'Yacine Benali',
                'email' => 'yacine@example.com',
                'team' => 'white',
                'team_label' => 'White Hat',
                'passed' => 0,
                'total' => 3,
                'progress_pct' => 0,
                'certificate_code' => null,
                'joined_on' => 'Dec 22, 2026',
            ],
            [
                'id' => 1,
                'name' => 'Lina Haddad',
                'email' => 'lina@example.com',
                'team' => 'blue',
                'team_label' => 'Blue Hat',
                'passed' => 0,
                'total' => 3,
                'progress_pct' => 0,
                'certificate_code' => null,
                'joined_on' => 'Dec 22, 2026',
            ],
        ];
    }

    public function filterStudents(string $team = '', string $search = ''): array
    {
        $all = $this->allStudents();
        $counts = ['all' => count($all)];

        foreach (array_keys($this->teams()) as $slug) {
            $counts[$slug] = count(array_filter($all, fn (array $student): bool => $student['team'] === $slug));
        }

        $needle = Str::lower(trim($search));
        $filtered = array_values(array_filter($all, function (array $student) use ($team, $needle): bool {
            if ($team !== '' && $student['team'] !== $team) {
                return false;
            }

            if ($needle === '') {
                return true;
            }

            return str_contains(Str::lower($student['name']), $needle)
                || str_contains(Str::lower($student['email']), $needle);
        }));

        return [
            'teams' => $this->teams(),
            'counts' => $counts,
            'activeTeam' => array_key_exists($team, $this->teams()) ? $team : '',
            'search' => $search,
            'students' => $filtered,
        ];
    }

    public function adminDashboardData(): array
    {
        $courses = $this->courses();
        $students = $this->allStudents();
        $coursesWithoutQuiz = count(array_filter($courses, fn (array $course): bool => $course['question_count'] === 0));
        $certificatesIssued = count(array_filter($students, fn (array $student): bool => $student['certificate_code'] !== null));

        return [
            'kpis' => [
                'total_students' => count($students),
                'total_courses' => count($courses),
                'certificates_issued' => $certificatesIssued,
                'courses_without_quiz' => $coursesWithoutQuiz,
            ],
            'courses' => $courses,
        ];
    }

    public function questionsForCourse(string $slug): array
    {
        $questionBank = [
            'nmap-reconnaissance' => [
                [
                    'id' => 1,
                    'text' => 'What is Nmap mainly used for?',
                    'correct' => 'a',
                    'options' => [
                        'a' => 'Network discovery and port scanning',
                        'b' => 'Editing photos',
                        'c' => 'Sending emails',
                        'd' => 'Writing reports',
                    ],
                ],
                [
                    'id' => 2,
                    'text' => 'Which Nmap option detects service versions?',
                    'correct' => 'c',
                    'options' => [
                        'a' => '-v',
                        'b' => '-oN',
                        'c' => '-sV',
                        'd' => '-h',
                    ],
                ],
                [
                    'id' => 3,
                    'text' => 'What does an open port mean?',
                    'correct' => 'b',
                    'options' => [
                        'a' => 'A firewall blocks it',
                        'b' => 'The service accepts connections',
                        'c' => 'The computer is off',
                        'd' => 'The cable is broken',
                    ],
                ],
            ],
            'attack-surface-mapping' => [
                [
                    'id' => 4,
                    'text' => 'What is the attack surface?',
                    'correct' => 'd',
                    'options' => [
                        'a' => 'The size of the screen',
                        'b' => 'The office desk',
                        'c' => 'The CPU speed',
                        'd' => 'All the points where an attacker could try to get in',
                    ],
                ],
                [
                    'id' => 5,
                    'text' => 'Which one is part of the attack surface?',
                    'correct' => 'a',
                    'options' => [
                        'a' => 'A public login page',
                        'b' => 'The logo color',
                        'c' => 'A switched-off USB stick',
                        'd' => 'The wall paint',
                    ],
                ],
                [
                    'id' => 6,
                    'text' => 'A subdomain like dev.example.com is an example of:',
                    'correct' => 'c',
                    'options' => [
                        'a' => 'A password',
                        'b' => 'An antivirus',
                        'c' => 'An asset that may expose services',
                        'd' => 'A firewall rule',
                    ],
                ],
            ],
        ];

        return $questionBank[$slug] ?? [];
    }

    public function findCertificate(string $code): ?array
    {
        $normalized = strtoupper(trim($code));
        if ($normalized !== 'CA-D282861F') {
            return null;
        }

        return [
            'code' => 'CA-D282861F',
            'student_name' => 'Omar Khaled',
            'team' => 'red',
            'team_label' => 'Red Hat',
            'hat_image' => 'hat-red.jpg',
            'issued_on' => 'December 22, 2026',
            'courses' => [
                'Nmap Reconnaissance',
                'Attack Surface Mapping',
                'Red Team Operations',
            ],
        ];
    }
}
