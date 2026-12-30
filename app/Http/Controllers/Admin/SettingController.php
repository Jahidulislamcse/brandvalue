<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\AdibartaSmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::orderBy('group')->orderBy('id')->get()->groupBy('group');

        return view('admin.settings', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'files.*' => ['nullable', 'file', 'max:5120', 'extensions:jpg,jpeg,png,gif,webp,svg,ico'],
        ]);

        $data = $request->input('settings', []);

        foreach ($data as $key => $value) {
            if ($key === 'whatsapp_number' && $value !== null) {
                $value = preg_replace('/\D+/', '', (string) $value);
            }
            if ($key === 'admin_notification_phone' && $value !== null && trim((string) $value) !== '') {
                $normalized = AdibartaSmsService::normalizeBangladeshiPhone((string) $value);
                $value = $normalized ?: preg_replace('/\D+/', '', (string) $value);
            }

            SiteSetting::where('key', $key)->update([
                'value' => $value,
            ]);
        }

        // Remove requested image settings
        foreach ($request->input('remove_files', []) as $key) {
            $setting = SiteSetting::where('key', $key)->first();
            if ($setting && $setting->value && Storage::disk('public')->exists($setting->value)) {
                Storage::disk('public')->delete($setting->value);
            }
            if ($setting) {
                $setting->update(['value' => null]);
            }
        }

        // Upload new logo / favicon files
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $key => $file) {
                $setting = SiteSetting::where('key', $key)->first();
                if (!$setting) {
                    continue;
                }
                if ($setting->value && Storage::disk('public')->exists($setting->value)) {
                    Storage::disk('public')->delete($setting->value);
                }
                $path = $file->store('branding', 'public');
                $setting->update(['value' => $path]);
            }
        }

        SiteSetting::clearCache();

        return back()->with('success', 'Site settings updated successfully.');
    }
}
