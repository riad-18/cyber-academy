<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AcademyPreviewDataService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(AcademyPreviewDataService $previewData): View
    {
        return view('admin.dashboard.index', $previewData->adminDashboardData());
    }
}
