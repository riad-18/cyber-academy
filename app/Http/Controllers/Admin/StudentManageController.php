<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AcademyPreviewDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentManageController extends Controller
{
    public function index(Request $request, AcademyPreviewDataService $previewData): View
    {
        $team = (string) $request->query('team', '');
        $search = (string) $request->query('search', '');

        return view('admin.manage.students.index', $previewData->filterStudents($team, $search));
    }

    public function destroy(string $student): RedirectResponse
    {
        return redirect()
            ->route('admin.students.index')
            ->with('status', 'Preview mode: connect soft-delete logic to archive student #' . $student . '.');
    }
}
