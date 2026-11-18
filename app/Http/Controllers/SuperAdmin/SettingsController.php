<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\SystemSetting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $openaiKey = SystemSetting::get('openai_api_key', env('OPENAI_API_KEY'));
        $openaiModel = SystemSetting::get('openai_model', env('OPENAI_MODEL', 'gpt-4o-mini'));
        $appTitle = SystemSetting::get('app_title', 'Nexteck365 CRM');
        $defaultDailyLimit = SystemSetting::get('default_daily_limit', 500);

        $activityLogs = ActivityLog::with('user')->latest()->paginate(25);

        return view('superadmin.settings.index', compact(
            'openaiKey',
            'openaiModel',
            'appTitle',
            'defaultDailyLimit',
            'activityLogs'
        ));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'openai_api_key' => 'nullable|string',
            'openai_model' => 'required|string',
            'app_title' => 'required|string|max:100',
            'default_daily_limit' => 'required|integer|min:10|max:10000',
        ]);

        if ($request->filled('openai_api_key')) {
            SystemSetting::set('openai_api_key', $validated['openai_api_key'], 'ai', true);
        }

        SystemSetting::set('openai_model', $validated['openai_model'], 'ai');
        SystemSetting::set('app_title', $validated['app_title'], 'general');
        SystemSetting::set('default_daily_limit', $validated['default_daily_limit'], 'email');

        ActivityLog::log('Super Admin updated platform settings');

        return back()->with('success', 'Platform settings saved successfully.');
    }
}
