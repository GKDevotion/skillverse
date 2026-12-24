<?php

namespace Modules\Certificates\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Certificates\Models\CourseCertificate;

class CertificateController extends Controller
{
    public function index(Request $request)
    {
        $certificates = CourseCertificate::where('user_id', $request->user()->id)
            ->latest('issued_at')->paginate(15);

        return view('certificates::index', compact('certificates'));
    }

    public function show(Request $request, CourseCertificate $certificate)
    {
        abort_unless($certificate->user_id === $request->user()->id, 403);
        return view('certificates::show', compact('certificate'));
    }

    public function verify(string $code)
    {
        $certificate = CourseCertificate::where('verification_code', $code)->first();

        if (!$certificate) {
            return response()->view('certificates::verify', ['certificate' => null], 404);
        }

        return view('certificates::verify', compact('certificate'));
    }
}
