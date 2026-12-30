<?php

namespace App\Http\Controllers;

use App\Services\AcademyPreviewDataService;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(AcademyPreviewDataService $previewData): View
    {
        return view('landing.index', [
            'hats' => $previewData->hats(),
            'initialHat' => 'red',
        ]);
    }
}
