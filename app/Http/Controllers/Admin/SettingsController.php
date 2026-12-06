<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function edit()
    {
        return view('admin.settings', ['settings' => SiteSetting::current()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'tagline' => ['required', 'string', 'max:255'],
            'support_email' => ['required', 'email', 'max:255'],
            'about_text' => ['required', 'string', 'max:5000'],
        ]);
        foreach (['maintenance_mode', 'allow_registration', 'allow_submissions'] as $flag) {
            $data[$flag] = $request->boolean($flag);
        }

        SiteSetting::current()->update($data);
        SiteSetting::forget();

        return back()->with('toast', ['Site settings saved.', 'success']);
    }
}
