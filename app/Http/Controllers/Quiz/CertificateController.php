<?php

namespace App\Http\Controllers\Quiz;

use App\Http\Controllers\Controller;
use App\Services\AcademyPreviewDataService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function show(string $certificate, AcademyPreviewDataService $previewData): View
    {
        $record = $previewData->findCertificate($certificate);
        abort_if($record === null, 404);

        return view('quiz.certificate', [
            'initialHat' => $record['team'],
            'certificate' => $record,
        ]);
    }

    public function verify(Request $request, AcademyPreviewDataService $previewData, ?string $code = null): View
    {
        $lookupCode = trim((string) ($code ?? $request->query('code', '')));
        $searched = $lookupCode !== '';
        $result = $searched ? $previewData->findCertificate($lookupCode) : null;

        return view('quiz.verify', [
            'code' => $lookupCode,
            'searched' => $searched,
            'result' => $result,
        ]);
    }
}
