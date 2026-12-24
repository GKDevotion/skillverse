<?php

namespace Modules\Certificates\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Certificates\Models\CourseCertificate;

class CertificateService
{
    /**
     * Call only from a trusted server-side completion workflow after it has
     * independently verified all required lessons/assessments.
     */
    public function issueForVerifiedCompletion(int $userId, int $courseId, string $courseTitle): CourseCertificate
    {
        return DB::transaction(function () use ($userId, $courseId, $courseTitle) {
            $existing = CourseCertificate::where('user_id', $userId)
                ->where('course_id', $courseId)->first();

            if ($existing) {
                return $existing;
            }

            return CourseCertificate::create([
                'user_id' => $userId,
                'course_id' => $courseId,
                'course_title' => $courseTitle,
                'certificate_number' => 'SV-' . strtoupper(Str::random(12)),
                'verification_code' => Str::random(48),
                'issued_at' => now(),
            ]);
        });
    }
}
