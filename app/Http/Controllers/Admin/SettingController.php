<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $openaiKey = Setting::where('key', 'openai_api_key')->value('value');
        return view('admin.settings.index', compact('openaiKey'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'openai_api_key' => 'required|string',
        ]);

        Setting::updateOrCreate(
            ['key' => 'openai_api_key'],
            ['value' => $request->openai_api_key]
        );

        return back()->with('success', 'Settings updated successfully.');
    }
}
