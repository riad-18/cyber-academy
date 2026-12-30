<?php

namespace App\Http\Controllers\Academy;

use App\Http\Controllers\Controller;
use App\Services\AcademyPreviewDataService;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(AcademyPreviewDataService $previewData): View
    {
        return view('academy.index', $previewData->studentDashboardData('red'));
    }
}
