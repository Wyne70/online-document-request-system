<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Show the system settings form.
     */
    public function index(): View
    {
        $settings = Setting::pluck('value', 'key');

        return view('admin.settings.index', ['settings' => $settings]);
    }

    /**
     * Save system settings and record in the audit log.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'university_name' => ['nullable', 'string', 'max:150'],
            'registrar_office' => ['nullable', 'string', 'max:150'],
            'office_hours' => ['nullable', 'string', 'max:150'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'contact_number' => ['nullable', 'string', 'max:50'],
            'announcement' => ['nullable', 'string', 'max:1000'],
        ]);

        $old = Setting::pluck('value', 'key')->all();

        foreach ($validated as $key => $value) {
            Setting::put($key, $value !== null ? trim($value) : null);
        }

        AuditLogService::record(null, 'settings_updated', 'Updated system settings', $old, $validated);

        return back()->with('success', 'System settings updated successfully.');
    }
}
