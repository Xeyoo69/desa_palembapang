<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings.edit', ['settings' => WebsiteSetting::firstOrCreate()]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_name' => ['required','string','max:255'], 'tagline' => ['nullable','string','max:255'],
            'description' => ['nullable','string'], 'address' => ['nullable','string','max:255'],
            'email' => ['nullable','email','max:255'], 'phone' => ['nullable','string','max:50'],
            'footer_text' => ['nullable','string','max:255'], 'social_links' => ['nullable','string'],
            'logo' => ['nullable','image','mimes:png,jpg,jpeg,webp','max:2048'],
            'favicon' => ['nullable','file','mimes:ico,png,jpg,jpeg,webp','max:512'],
            'hero_image' => ['nullable','image','mimes:png,jpg,jpeg,webp','max:4096'],
        ]);
        $settings = WebsiteSetting::firstOrCreate();
        foreach (['logo','favicon','hero_image'] as $field) {
            if ($request->hasFile($field)) {
                if ($settings->{$field}) {
                    Storage::disk('public')->delete($settings->{$field});
                }
                $validated[$field] = $request->file($field)->store('settings', 'public');
            }
        }
        $settings->update($validated);
        return back()->with('success', 'Pengaturan website berhasil disimpan.');
    }
}
