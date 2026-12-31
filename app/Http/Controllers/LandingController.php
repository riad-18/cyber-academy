<?php

namespace App\Http\Controllers;

use App\Models\Hat;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $dbHats = Hat::orderBy('sort_order')->get();

        if ($dbHats->isEmpty()) {
            return view('landing.index', [
                'hats' => $this->defaultHats(),
                'initialHat' => 'red',
            ]);
        }

        $hats = [];
        foreach ($dbHats as $hat) {
            $hats[$hat->slug] = [
                'short' => $hat->short_label,
                'label' => $hat->name,
                'title' => $hat->title,
                'eyebrow' => $hat->eyebrow,
                'headline' => $hat->tagline,
                'desc' => $hat->description,
                'image' => $hat->image_path,
            ];
        }

        $initialHat = array_key_exists('red', $hats) ? 'red' : array_key_first($hats);

        return view('landing.index', [
            'hats' => $hats,
            'initialHat' => $initialHat,
        ]);
    }

    private function defaultHats(): array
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
}
