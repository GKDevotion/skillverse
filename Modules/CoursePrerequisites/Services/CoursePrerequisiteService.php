<?php

namespace Modules\CoursePrerequisites\Services;

use Illuminate\Support\Collection;
use Modules\CoursePrerequisites\Models\CoursePrerequisite;

class CoursePrerequisiteService
{
    public function forCourse(int $courseId): Collection
    {
        return CoursePrerequisite::where('course_id',$courseId)->orderBy('id')->get();
    }

    public function learnerHasCompletedRequirements(int $courseId,int $userId): bool
    {
        $requirements=$this->forCourse($courseId)->where('is_required',true);
        if ($requirements->isEmpty()) return true;

        // Completion schema differs between installations. Integrate this method with
        // the verified Package 05 completion model before using it to gate enrolment.
        return false;
    }
}
