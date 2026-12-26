<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
        $data = $request->input('settings', []);

        foreach ($data as $key => $value) {
            if ($key === 'whatsapp_number' && $value !== null) {
                // Keep digits only for wa.me compatibility
                $value = preg_replace('/\D+/', '', (string) $value);
            }

            SiteSetting::where('key', $key)->update([
                'value' => $value,
            ]);
        }

        SiteSetting::clearCache();

        return back()->with('success', 'Site settings updated successfully.');
    }
}
