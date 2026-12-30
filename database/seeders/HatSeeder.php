<?php

namespace Database\Seeders;

use App\Models\Hat;
use Illuminate\Database\Seeder;

class HatSeeder extends Seeder
{
    public function run(): void
    {
        $hats = [
            [
                'slug' => 'blue',
                'name' => 'Blue Hat',
                'short_label' => 'Blue',
                'title' => 'BLUE HAT',
                'eyebrow' => '01 / DEFENSIVE & BLUE TEAM',
                'tagline' => 'Threat detection, packet forensics & resilient defense.',
                'description' => 'Master Wireshark traffic analysis, defensive architecture, and incident response—carried directly into your Academy workspace.',
                'accent_color' => '#3b82f6',
                'image_path' => 'hat-blue.jpg',
                'sort_order' => 1,
            ],
            [
                'slug' => 'white',
                'name' => 'White Hat',
                'short_label' => 'White',
                'title' => 'WHITE HAT',
                'eyebrow' => '02 / ETHICAL & WHITE HAT',
                'tagline' => 'Authorized testing, ethics & security engineering.',
                'description' => 'Learn how ethical hackers uncover vulnerabilities responsibly, write clean security reports, and protect real systems.',
                'accent_color' => '#f4f5f7',
                'image_path' => 'hat-white.jpg',
                'sort_order' => 2,
            ],
            [
                'slug' => 'red',
                'name' => 'Red Hat',
                'short_label' => 'Red',
                'title' => 'RED HAT',
                'eyebrow' => '03 / OFFENSIVE & RED HAT',
                'tagline' => 'Adversarial simulation, recon & active probing.',
                'description' => 'Explore Nmap reconnaissance, attack surface mapping, and offensive security tactics in controlled, beginner-friendly labs.',
                'accent_color' => '#e11d48',
                'image_path' => 'hat-red.jpg',
                'sort_order' => 3,
            ],
        ];

        foreach ($hats as $hat) {
            Hat::updateOrCreate(['slug' => $hat['slug']], $hat);
        }
    }
}
