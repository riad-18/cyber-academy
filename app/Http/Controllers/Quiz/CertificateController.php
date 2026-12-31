<?php

namespace App\Http\Controllers\Quiz;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function index(Request $request): View
    {
        $certificates = Certificate::with(['course.hat'])
            ->where('user_id', $request->user()->id)
            ->latest('issued_at')
            ->get();

        return view('quiz.index', [
            'initialHat' => $request->user()->preferredHat?->slug ?? 'red',
            'certificates' => $certificates,
        ]);
    }

    public function show(Certificate $certificate): View
    {
        Gate::authorize('view', $certificate);

        $certificate->load(['user', 'course.hat']);
        $hat = $certificate->course?->hat;

        $trackCourses = $hat
            ? Course::published()->where('hat_id', $hat->id)->orderBy('sort_order')->pluck('title')->all()
            : [$certificate->course?->title ?? 'Cyber Academy Course'];

        return view('quiz.certificate', [
            'initialHat' => $hat?->slug ?? 'red',
            'lockHatToServer' => true,
            'certificate' => $certificate,
            'studentName' => $certificate->user?->name ?? 'Student',
            'teamLabel' => $hat?->name ?? 'Cyber Academy',
            'hatImage' => $hat?->image_path ?? 'hat-red.jpg',
            'courses' => $trackCourses,
        ]);
    }

    public function verify(Request $request, ?string $code = null): View
    {
        $lookupCode = strtoupper(trim((string) ($code ?? $request->query('code', ''))));
        $searched = $lookupCode !== '';

        $certificate = $searched
            ? Certificate::with(['user', 'course.hat'])
                ->where('verification_code', $lookupCode)
                ->first()
            : null;

        return view('quiz.verify', [
            'code' => $lookupCode,
            'searched' => $searched,
            'certificate' => $certificate,
        ]);
    }
}
