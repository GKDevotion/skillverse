<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\HomeController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [HomeController::class, 'index'])
    ->name('public.home');

require base_path('Modules/Identity/Routes/web.php');
require base_path('Modules/Catalog/Routes/web.php');
require base_path('Modules/Content/Routes/web.php');
require base_path('Modules/Media/Routes/web.php');
require base_path('Modules/Learning/Routes/web.php');
require base_path('Modules/Assessment/Routes/web.php');
require base_path('Modules/Challenges/Routes/web.php');
require base_path('Modules/Gamification/Routes/web.php');
require base_path('Modules/Events/Routes/web.php');
require base_path('Modules/Community/Routes/web.php');
require base_path('Modules/Notifications/Routes/web.php');
require base_path('Modules/Advertising/Routes/web.php');
require base_path('Modules/Analytics/Routes/web.php');
require base_path('Modules/Admin/Routes/web.php');
require base_path('Modules/Recommendations/Routes/web.php');
require base_path('Modules/Search/Routes/web.php');
require base_path('Modules/Profiles/Routes/web.php');
require base_path('Modules/Instructors/Routes/web.php');
require base_path('Modules/Certificates/Routes/web.php');
require base_path('Modules/Referrals/Routes/web.php');
require base_path('Modules/Moderation/Routes/web.php');
require base_path('Modules/Communications/Routes/web.php');
require base_path('Modules/Seo/Routes/web.php');
require base_path('Modules/Bookmarks/Routes/web.php');
require base_path('Modules/LearningPaths/Routes/web.php');
require base_path('Modules/Projects/Routes/web.php');
require base_path('Modules/Support/Routes/web.php');
require base_path('Modules/Reviews/Routes/web.php');
require base_path('Modules/Announcements/Routes/web.php');
require base_path('Modules/Goals/Routes/web.php');
require base_path('Modules/StudyNotes/Routes/web.php');
require base_path('Modules/CourseQuestions/Routes/web.php');
require base_path('Modules/ResourceCollections/Routes/web.php');
require base_path('Modules/StudyPlanner/Routes/web.php');
require base_path('Modules/Surveys/Routes/web.php');
require base_path('Modules/Activity/Routes/web.php');
require base_path('Modules/CurriculumBuilder/Routes/web.php');
require base_path('Modules/CoursePrerequisites/Routes/admin.php');
require base_path('Modules/CourseModeration/Routes/admin.php');
require base_path('Modules/CurriculumBuilder/Routes/web.php');
require base_path('Modules/CourseModeration/Routes/admin.php');
require base_path('Modules/CurriculumExport/Routes/admin.php');
require base_path('Modules/InstructorAvailability/Routes/web.php');
require base_path('Modules/InstructorBookings/Routes/web.php');
require base_path('Modules/SessionFeedback/Routes/web.php');
require base_path('Modules/InstructorDirectory/Routes/web.php');
require base_path('Modules/InstructorMessaging/Routes/web.php');
require base_path('Modules/InstructorSessionOperations/Routes/web.php');
require base_path('Modules/InstructorDashboard/Routes/web.php');
require base_path('Modules/SessionCheckIn/Routes/web.php');
require base_path('Modules/InstructorFeedback/Routes/web.php');
require base_path('Modules/InstructorCalendar/Routes/web.php');
require base_path('Modules/InstructorNotes/Routes/web.php');
require base_path('Modules/SessionRescheduling/Routes/web.php');
require base_path('Modules/LearnerSessionHistory/Routes/web.php');
require base_path('Modules/SessionFollowUp/Routes/web.php');
require base_path('Modules/InstructorTimeOff/Routes/web.php');
require base_path('Modules/SessionPreparation/Routes/web.php');
require base_path('Modules/LearnerSessionReport/Routes/web.php');
require base_path('Modules/InstructorSessionExport/Routes/web.php');
require base_path('Modules/SessionOperationsReport/Routes/admin.php');
require base_path('Modules/PrivacyHistory/Routes/web.php');
require base_path('Modules/PrivacyRequests/Routes/web.php');
require base_path('Modules/PrivacyAdmin/Routes/admin.php');
require base_path('Modules/ConsentAudit/Routes/admin.php');