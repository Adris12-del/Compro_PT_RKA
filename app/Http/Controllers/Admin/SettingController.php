<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = SystemSetting::all()->keyBy('key_name');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'site_description' => 'required|string',
            'max_file_upload' => 'required|integer|min:1048576', // min 1MB
            'forum_enabled' => 'boolean',
            'registration_enabled' => 'boolean',
            'google_oauth_enabled' => 'boolean',
        ]);

        foreach ($validated as $key => $value) {
            $type = match ($key) {
                'max_file_upload' => 'number',
                'forum_enabled', 'registration_enabled', 'google_oauth_enabled' => 'boolean',
                default => 'string'
            };

            SystemSetting::set($key, $value, $type);
        }

        return back()->with('success', 'Pengaturan berhasil diperbarui!');
    }
}
