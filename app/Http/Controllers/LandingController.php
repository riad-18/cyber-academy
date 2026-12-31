<?php

namespace App\Http\Controllers;

use App\Models\Hat;
use App\Services\AcademyPreviewDataService;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(AcademyPreviewDataService $fallbackData): View
    {
        $dbHats = Hat::orderBy('sort_order')->get();

        if ($dbHats->isEmpty()) {
            return view('landing.index', [
                'hats' => $fallbackData->hats(),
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
}
