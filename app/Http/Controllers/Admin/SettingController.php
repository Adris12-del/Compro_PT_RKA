<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }
    public function update(Request $request, Setting $setting)
    {
        // delegasikan ke updateAll
        return $this->updateAll($request);
    }

    public function updateAll(Request $request)
    {
        $data = $request->all();



        return back()->with('success', 'Pengaturan berhasil diperbarui');
    }

}
