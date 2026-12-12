<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'center_name'    => 'required|string|max:255',
            'center_email'   => 'required|email',
            'center_phone'   => 'required|string|max:30',
            'center_address' => 'required|string|max:500',
            'center_website' => 'nullable|string|max:255',
        ]);

        foreach ($data as $key => $value) {
            Setting::put($key, $value);
        }

        activity()->causedBy(auth()->user())->log('Center settings updated');

        return back()->with('success', 'Mipangilio imehifadhiwa.');
    }
}