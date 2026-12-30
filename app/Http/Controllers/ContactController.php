<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\SiteSetting;
use App\Services\AdibartaSmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * Show the contact page.
     */
    public function index(): View
    {
        $settings = SiteSetting::allMap();

        return view('contact', compact('settings'));
    }

    /**
     * Store a visitor's contact message and optional image/attachment.
     */
    public function store(Request $request, AdibartaSmsService $sms): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:5000'],
            'attachment' => ['nullable', 'file', 'max:10240', 'mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,txt'],
        ]);

        $attachmentPath = null;
        $attachmentOriginalName = null;
        $attachmentMime = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentPath = $file->store('contacts', 'public');
            $attachmentOriginalName = $file->getClientOriginalName();
            $attachmentMime = $file->getClientMimeType();
        }

        ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'attachment_path' => $attachmentPath,
            'attachment_original_name' => $attachmentOriginalName,
            'attachment_mime' => $attachmentMime,
        ]);

        // Notify Admin phone on new contact message / inquiry
        $brand = SiteSetting::getValue('brand_name', 'Brand Value');
        $phonePart = !empty($validated['phone']) ? " ({$validated['phone']})" : '';
        $contactAlert = "নতুন যোগাযোগ মেসেজ! নাম: {$validated['name']}{$phonePart}, বিষয়: {$validated['subject']}। দেখুন: " . route('admin.messages.index') . " - {$brand}";
        $sms->notifyAdmin($contactAlert, "{$brand} Contact Message");

        return back()->with('success', 'Thank you! Your message has been sent successfully. Our team will get back to you shortly.');
    }
}
