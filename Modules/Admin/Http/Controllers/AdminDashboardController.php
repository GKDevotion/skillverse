<?php
namespace Modules\Admin\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\Admin\Models\PlatformSetting;
use Modules\Admin\Models\AdminAuditLog;
use Modules\Admin\Services\AdminDashboardService;
class AdminDashboardController extends Controller
{
    public function index(AdminDashboardService $dashboard)
    {
        $summary = $dashboard->summary();
        $recentLogs = AdminAuditLog::with('user')->latest()->limit(10)->get();
        return view('admin-module::dashboard', compact('summary', 'recentLogs'));
    }

    public function settings()
    {
        $settings = PlatformSetting::orderBy('setting_key')->get();
        return view('admin-module::settings', compact('settings'));
    }

    public function saveSettings(Request $request)
    {
        $data = $request->validate([
            'settings' => ['required', 'array', 'max:100'],
            'settings.*' => ['nullable', 'string', 'max:10000'],
        ]);
        DB::transaction(function () use ($request, $data) {
            foreach ($data['settings'] as $key => $value) {
                abort_unless(preg_match('/^[a-z0-9_.-]{1,120}$/i', (string) $key), 422);
                $setting = PlatformSetting::firstOrNew(['setting_key' => $key]);
                $setting->setting_value = $value;
                $setting->value_type = $setting->value_type ?: 'string';
                $setting->is_public = false;
                $setting->save();
                AdminAuditLog::create([
                    'user_id' => $request->user()->id,
                    'action' => 'platform_setting.updated',
                    'subject_type' => PlatformSetting::class,
                    'subject_id' => $setting->id,
                    'metadata' => ['key' => $key],
                    'ip_hash' => $request->ip() ? hash('sha256', $request->ip()) : null,
                ]);
            }
        });
        return back()->with('success', 'Platform settings saved.');
    }
}
