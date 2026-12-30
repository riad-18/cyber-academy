<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Hat;
use App\Models\Lesson;
use Illuminate\Database\Seeder;

class CourseAndLessonSeeder extends Seeder
{
    public function run(): void
    {
        $hatIds = Hat::pluck('id', 'slug');

        $courses = [
            [
                'hat' => 'blue',
                'slug' => 'junior-cybersecurity-analyst',
                'title' => 'Junior Cybersecurity Analyst',
                'summary' => 'Build core monitoring, triage, and security operations foundations.',
                'difficulty' => 'beginner',
                'hours' => 24,
                'cover_image' => 'shield.jpg',
                'is_published' => true,
                'sort_order' => 1,
                'lessons' => [
                    [
                        'slug' => 'hacker-hats-and-teams',
                        'title' => 'Hacker Hats vs. Red, Blue & Purple Teams',
                        'content_markdown' => "Hacker hats describe **intent**, while teams describe **roles**.\n\n- **Blue Team:** defends networks, monitors alerts, and investigates incidents.\n- **Red Team:** simulates real adversaries under strict authorization.\n- **Purple Team:** bridges offense and defense to close gaps faster.",
                        'tool_name' => null,
                        'tool_command_example' => null,
                    ],
                ],
            ],
            [
                'hat' => 'blue',
                'slug' => 'wireshark-traffic-analysis',
                'title' => 'Wireshark Traffic Analysis',
                'summary' => 'Inspect live packets, protocols, and suspicious traffic patterns with Wireshark.',
                'difficulty' => 'intermediate',
                'hours' => 18,
                'cover_image' => 'analyst.jpg',
                'is_published' => true,
                'sort_order' => 2,
                'lessons' => [
                    [
                        'slug' => 'filtering-http-and-tls',
                        'title' => 'Filtering Encrypted & Web Traffic',
                        'content_markdown' => "Use Wireshark display filters to focus on relevant packets instead of scanning thousands of frames.\n\nCombine protocol and port checks with `&&` or `||` to isolate sessions quickly.",
                        'tool_name' => 'Wireshark',
                        'tool_command_example' => 'tcp.port == 443 || http',
                    ],
                ],
            ],
            [
                'hat' => 'blue',
                'slug' => 'incident-response-basics',
                'title' => 'Incident Response Basics',
                'summary' => 'Contain, investigate, and recover from security incidents methodically.',
                'difficulty' => 'intermediate',
                'hours' => 20,
                'cover_image' => 'servers.jpg',
                'is_published' => true,
                'sort_order' => 3,
                'lessons' => [
                    [
                        'slug' => 'incident-lifecycle',
                        'title' => 'The Incident Response Lifecycle',
                        'content_markdown' => 'A calm, repeatable workflow prevents mistakes during live incidents: **Preparation → Detection → Containment → Eradication → Recovery → Lessons Learned**.',
                        'tool_name' => null,
                        'tool_command_example' => null,
                    ],
                ],
            ],
            [
                'hat' => 'red',
                'slug' => 'nmap-reconnaissance',
                'title' => 'Nmap Reconnaissance',
                'summary' => 'Scan networks and discover hosts, ports, and services in safe labs.',
                'difficulty' => 'beginner',
                'hours' => 16,
                'cover_image' => 'red-desk.jpg',
                'is_published' => true,
                'sort_order' => 4,
                'lessons' => [
                    [
                        'slug' => 'syn-and-version-scans',
                        'title' => 'TCP SYN & Service Version Scanning',
                        'content_markdown' => "Nmap maps live hosts, open ports, and running services.\n\n- `-sS` performs a TCP SYN scan.\n- `-sV` probes open ports to detect service versions.\n- `-O` attempts operating system fingerprinting.",
                        'tool_name' => 'Nmap',
                        'tool_command_example' => 'nmap -sS -sV -O 192.168.1.10',
                    ],
                ],
            ],
            [
                'hat' => 'red',
                'slug' => 'attack-surface-mapping',
                'title' => 'Attack Surface Mapping',
                'summary' => 'Find every entry point of a target before an attacker does.',
                'difficulty' => 'intermediate',
                'hours' => 20,
                'cover_image' => 'shield.jpg',
                'is_published' => true,
                'sort_order' => 5,
                'lessons' => [
                    [
                        'slug' => 'identifying-exposed-assets',
                        'title' => 'Identifying Exposed Assets & Subdomains',
                        'content_markdown' => 'Every public login page, API, and forgotten subdomain (such as `dev.example.com`) increases your attack surface. Inventory assets first and keep only required services reachable.',
                        'tool_name' => 'Nmap',
                        'tool_command_example' => 'nmap -Pn -p 80,443 --open example.local',
                    ],
                ],
            ],
            [
                'hat' => 'red',
                'slug' => 'red-team-operations',
                'title' => 'Red Team Operations',
                'summary' => 'Plan and run adversarial simulations against a controlled environment.',
                'difficulty' => 'intermediate',
                'hours' => 30,
                'cover_image' => 'analyst.jpg',
                'is_published' => true,
                'sort_order' => 6,
                'lessons' => [
                    [
                        'slug' => 'rules-of-engagement',
                        'title' => 'Scoping & Rules of Engagement',
                        'content_markdown' => 'Red team exercises require written authorization, clear target boundaries, emergency contacts, and agreed stop conditions before any active testing begins.',
                        'tool_name' => null,
                        'tool_command_example' => null,
                    ],
                ],
            ],
            [
                'hat' => 'white',
                'slug' => 'ethical-hacking-foundations',
                'title' => 'Ethical Hacking Foundations',
                'summary' => 'Understand authorization, scoping, ethics, and responsible disclosure.',
                'difficulty' => 'beginner',
                'hours' => 22,
                'cover_image' => 'shield.jpg',
                'is_published' => true,
                'sort_order' => 7,
                'lessons' => [
                    [
                        'slug' => 'permission-and-ethics',
                        'title' => 'Permission, Scope & Legal Boundaries',
                        'content_markdown' => 'The single line between authorized security testing and illegal intrusion is explicit written permission covering the exact systems and timeframe.',
                        'tool_name' => null,
                        'tool_command_example' => null,
                    ],
                ],
            ],
            [
                'hat' => 'white',
                'slug' => 'vulnerability-reporting',
                'title' => 'Vulnerability Reporting',
                'summary' => 'Document reproducible findings with clear severity and remediation steps.',
                'difficulty' => 'beginner',
                'hours' => 10,
                'cover_image' => 'team.jpg',
                'is_published' => true,
                'sort_order' => 8,
                'lessons' => [
                    [
                        'slug' => 'writing-actionable-reports',
                        'title' => 'Writing Clear Remediation Reports',
                        'content_markdown' => 'A great vulnerability report states **impact**, **exact reproduction steps**, **affected endpoint**, and a concrete **fix recommendation**.',
                        'tool_name' => null,
                        'tool_command_example' => null,
                    ],
                ],
            ],
            [
                'hat' => 'white',
                'slug' => 'secure-web-development',
                'title' => 'Secure Web Development',
                'summary' => 'Prevent XSS, CSRF, SQL injection, and broken access control in web apps.',
                'difficulty' => 'intermediate',
                'hours' => 26,
                'cover_image' => 'servers.jpg',
                'is_published' => true,
                'sort_order' => 9,
                'lessons' => [
                    [
                        'slug' => 'owasp-essentials-in-laravel',
                        'title' => 'Preventing SQLi, XSS & CSRF in Practice',
                        'content_markdown' => 'Use parameterized queries/Eloquent to prevent SQL injection, escape output with `{{ }}` to stop XSS, protect state-changing forms with `@csrf`, and verify ownership via Policies.',
                        'tool_name' => null,
                        'tool_command_example' => null,
                    ],
                ],
            ],
        ];

        foreach ($courses as $courseData) {
            $lessons = $courseData['lessons'];
            $hatSlug = $courseData['hat'];
            unset($courseData['lessons'], $courseData['hat']);

            $course = Course::withTrashed()->updateOrCreate(
                ['slug' => $courseData['slug']],
                [
                    ...$courseData,
                    'hat_id' => $hatIds[$hatSlug] ?? null,
                    'deleted_at' => null,
                ],
            );

            foreach ($lessons as $index => $lessonData) {
                Lesson::withTrashed()->updateOrCreate(
                    ['course_id' => $course->id, 'slug' => $lessonData['slug']],
                    [
                        ...$lessonData,
                        'sort_order' => $index + 1,
                        'deleted_at' => null,
                    ],
                );
            }
        }
    }
}
