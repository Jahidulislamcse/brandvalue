<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    public function index(): View
    {
        $slides = HeroSlide::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.slides', compact('slides'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateSlide($request);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('slides', 'public');
        }

        HeroSlide::create($validated);

        return back()->with('success', 'Hero slide added successfully.');
    }

    public function update(Request $request, HeroSlide $slide): RedirectResponse
    {
        $validated = $this->validateSlide($request);

        if ($request->hasFile('image')) {
            if ($slide->image_path && Storage::disk('public')->exists($slide->image_path)) {
                Storage::disk('public')->delete($slide->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('slides', 'public');
        }

        $slide->update($validated);

        return back()->with('success', 'Hero slide updated successfully.');
    }

    public function destroy(HeroSlide $slide): RedirectResponse
    {
        if ($slide->image_path && Storage::disk('public')->exists($slide->image_path)) {
            Storage::disk('public')->delete($slide->image_path);
        }

        $slide->delete();

        return back()->with('success', 'Hero slide deleted successfully.');
    }

    private function validateSlide(Request $request): array
    {
        $validated = $request->validate([
            'badge' => ['nullable', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:200'],
            'subtitle' => ['nullable', 'string', 'max:1000'],
            'cta_text' => ['nullable', 'string', 'max:80'],
            'cta_link' => ['nullable', 'string', 'max:255'],
            'bg_gradient' => ['nullable', 'string', 'max:150'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['bg_gradient'] = $validated['bg_gradient'] ?: 'from-navy-950 via-navy-900 to-indigo-950';

        unset($validated['image']);

        return $validated;
    }
}
