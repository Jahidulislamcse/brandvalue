<?php

namespace App\Http\Controllers;

use App\Models\PhoneOtp;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\AdibartaSmsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class InvestorAuthController extends Controller
{
    public function showRegister(Request $request): View|RedirectResponse
    {
        if (Auth::check() && !Auth::user()->is_admin) {
            return redirect()->route('investor.dashboard');
        }

        $prefillRef = strtoupper(trim((string) $request->query('ref', old('referral_code', ''))));
        $prefillSponsor = $prefillRef !== ''
            ? User::where('referral_code', $prefillRef)->where('is_active', true)->first()
            : null;

        $settings = SiteSetting::allMap();
        return view('investor.register', compact('settings', 'prefillRef', 'prefillSponsor'));
    }

    public function checkReferral(Request $request): JsonResponse
    {
        $code = strtoupper(trim((string) $request->query('code', '')));
        if ($code === '') {
            return response()->json([
                'valid' => false,
                'message' => 'রেফারেল কোড লিখুন।',
            ], 422);
        }

        $sponsor = User::where('referral_code', $code)->where('is_active', true)->first();
        if (!$sponsor) {
            return response()->json([
                'valid' => false,
                'message' => 'সঠিক ও সক্রিয় রেফারেল কোড পাওয়া যায়নি।',
            ], 404);
        }

        return response()->json([
            'valid' => true,
            'code' => $sponsor->referral_code,
            'name' => $sponsor->name,
            'message' => "বৈধ রেফারেল কোড! স্পন্সর: {$sponsor->name}",
        ]);
    }

    public function sendOtp(Request $request, AdibartaSmsService $sms): JsonResponse
    {
        $request->validate([
            'phone' => ['required', 'string', 'max:25'],
            'referral_code' => ['required', 'string', 'max:24'],
        ], [
            'referral_code.required' => 'OTP পাঠানোর আগে একটি বৈধ রেফারেল কোড দিন।',
        ]);

        $refCode = strtoupper(trim((string) $request->input('referral_code')));
        $sponsor = User::where('referral_code', $refCode)->where('is_active', true)->first();
        if (!$sponsor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid or inactive referral code. Registration requires a valid sponsor referral code.',
            ], 422);
        }

        $phone = AdibartaSmsService::normalizeBangladeshiPhone((string) $request->input('phone'));
        if (!$phone) {
            return response()->json([
                'status' => 'error',
                'message' => 'Please enter a valid Bangladeshi phone number (e.g. 017XXXXXXXX).',
            ], 422);
        }

        if (User::where('phone', $phone)->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => 'This phone number is already registered. Please sign in instead.',
            ], 422);
        }

        $recent = PhoneOtp::where('phone', $phone)
            ->where('created_at', '>=', now()->subSeconds(60))
            ->latest()
            ->first();

        if ($recent) {
            return response()->json([
                'status' => 'error',
                'message' => 'Please wait 60 seconds before requesting another OTP.',
            ], 429);
        }

        $otp = (string) random_int(100000, 999999);

        PhoneOtp::create([
            'phone' => $phone,
            'otp_code' => $otp,
            'expires_at' => now()->addMinutes(10),
        ]);

        $brandName = SiteSetting::getValue('brand_name', 'Brand Value');
        $result = $sms->send(
            $phone,
            "Your {$brandName} registration OTP is: {$otp}. Valid for 10 minutes.",
            "{$brandName} OTP"
        );

        if (!$result['success']) {
            return response()->json([
                'status' => 'error',
                'message' => $result['message'] ?? 'Could not send OTP SMS right now. Please try again.',
            ], 502);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'OTP sent to ' . $phone . '. Please check your SMS.',
        ]);
    }

    public function register(Request $request, AdibartaSmsService $sms): RedirectResponse
    {
        $normalizedPhone = AdibartaSmsService::normalizeBangladeshiPhone((string) $request->input('phone'));
        if (!$normalizedPhone) {
            return back()->withErrors(['phone' => 'Please enter a valid Bangladeshi phone number (e.g. 017XXXXXXXX).'])->withInput();
        }

        $refCode = strtoupper(trim((string) $request->input('referral_code', '')));
        $request->merge([
            'normalized_phone' => $normalizedPhone,
            'referral_code' => $refCode,
        ]);

        $validated = $request->validate([
            'referral_code' => ['required', 'string', 'max:24'],
            'name' => ['required', 'string', 'max:120'],
            'normalized_phone' => ['required', 'string', 'unique:users,phone'],
            'otp_code' => ['required', 'digits:6'],
            'nid_number' => ['nullable', 'regex:/^(\d{10}|\d{13}|\d{17})$/'],
            'nid_image' => ['required', 'image', 'max:5120'],
            'email' => ['nullable', 'email', 'max:180', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'referral_code.required' => 'রেজিস্ট্রেশনের জন্য রেফারেল কোড বাধ্যতামূলক (Referral code is required).',
            'normalized_phone.unique' => 'This phone number is already registered.',
            'nid_number.regex' => 'NID number must be 10, 13, or 17 digits.',
            'nid_image.required' => 'Please upload your NID card photo.',
        ]);

        $sponsor = User::where('referral_code', $validated['referral_code'])
            ->where('is_active', true)
            ->first();

        if (!$sponsor) {
            return back()->withErrors([
                'referral_code' => 'বৈধ ও সক্রিয় রেফারেল কোড ছাড়া রেজিস্ট্রেশন সম্ভব নয় (Invalid or inactive referral code).',
            ])->withInput();
        }

        $otpRecord = PhoneOtp::where('phone', $normalizedPhone)
            ->whereNull('verified_at')
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (!$otpRecord || $otpRecord->attempts >= 5) {
            return back()->withErrors(['otp_code' => 'OTP is invalid or expired. Please request a new OTP.'])->withInput();
        }

        if ($otpRecord->otp_code !== $validated['otp_code']) {
            $otpRecord->increment('attempts');
            return back()->withErrors(['otp_code' => 'Incorrect OTP code. Please check your SMS and try again.'])->withInput();
        }

        $otpRecord->update(['verified_at' => now()]);

        $nidImagePath = null;
        if ($request->hasFile('nid_image')) {
            $nidImagePath = $request->file('nid_image')->store('nids', 'public');
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'phone' => $normalizedPhone,
            'referral_code' => User::generateUniqueReferralCode('BV-'),
            'referred_by_id' => $sponsor->id,
            'nid_number' => $validated['nid_number'] ?? null,
            'nid_image_path' => $nidImagePath,
            'phone_verified_at' => now(),
            'password' => Hash::make($validated['password']),
            'is_admin' => false,
            'is_active' => true,
        ]);

        // Notify Admin phone on new investor registration
        $brand = SiteSetting::getValue('brand_name', 'Brand Value');
        $regAlert = "নতুন মেম্বার রেজিস্ট্রেশন! নাম: {$user->name} ({$user->phone}), কোড: {$user->referral_code}, স্পন্সর: {$sponsor->name}। দেখুন: " . route('admin.members.index') . " - {$brand}";
        $sms->notifyAdmin($regAlert, "{$brand} New Member");

        Auth::login($user);

        return redirect()->route('investor.dashboard')->with('success', "রেজিস্ট্রেশন সফল! আপনার নিজস্ব রেফারেল কোড: {$user->referral_code} (স্পন্সর: {$sponsor->name})।");
    }

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check() && !Auth::user()->is_admin) {
            return redirect()->route('investor.dashboard');
        }

        $settings = SiteSetting::allMap();
        return view('investor.login', compact('settings'));
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginInput = trim((string) $request->input('login'));
        $normalizedPhone = AdibartaSmsService::normalizeBangladeshiPhone($loginInput);

        $user = $normalizedPhone
            ? User::where('phone', $normalizedPhone)->first()
            : User::where('email', $loginInput)->first();

        if (!$user || !Hash::check($request->input('password'), $user->password)) {
            return back()->withErrors(['login' => 'Invalid phone/email or password.'])->onlyInput('login');
        }

        if (!$user->is_active) {
            return back()->withErrors(['login' => 'Your account is currently inactive. Please contact support.']);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return $user->is_admin
            ? redirect()->route('admin.dashboard')
            : redirect()->route('investor.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Signed out successfully.');
    }
}
