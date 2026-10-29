<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::first();
        return response()->json($settings);
    }

   
  

     public function save(Request $request)
    {
        $validated = $request->validate([
             'site_name_ar' => 'nullable|string|max:255',
            'site_name_en' => 'nullable|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'address_ar' => 'nullable|string',
            'address_en' => 'nullable|string',
            'facebook' => 'nullable|string',
            'instagram' => 'nullable|string',
            'linkedin' => 'nullable|string',
            'twitter' => 'nullable|string',
            'whatsapp' => 'nullable|string',
        ]);

        // 🟢 يا إما يحدث، يا إما ينشئ
        $setting = Setting::first();

        if ($setting) {
            $setting->update($validated);
        } else {
            $setting = Setting::create($validated);
        }

        return response()->json([
            'message' => 'Settings saved successfully ✅',
            'data' => $setting
        ]);
    }
}
