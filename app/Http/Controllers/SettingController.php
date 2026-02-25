<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    function index()
    {
        $settings =  Setting::all();
        return apiSuccess("جميع الإعدادات", $settings);
    }
    function update(Request $request)
    {
        $request->validate([
            'key' => 'required|exists:settings,key',
            'value' => 'required'
        ]);
        Setting::where('key', $request->key)->first()->update(['value' => $request->value]);
        $settings =  Setting::all();
        return apiSuccess("تم تعديل الإعدادات بنجاح", $settings);
    }
    
    public function footer()
    {
        $keys = [
            'site_name',
            'site_description',
            'contact_phone',
            'contact_email',
            'facebook_url',
            'instagram_url',
            'footer_copyright'
        ];

        return Setting::whereIn('key', $keys)
            ->pluck('value', 'key');
    }
}
