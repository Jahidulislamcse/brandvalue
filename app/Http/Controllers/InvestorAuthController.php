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
    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check() && !Auth::user()->is_admin) {
            return redirect()->route('investor.dashboard');
        }

        $settings = SiteSetting::allMap();
        return view('investor.register', compact('settings'));
    }

    public function sendOtp(Request $request, AdibartaSmsService $sms): JsonResponse
    {
        $request->validate([
            'phone' => ['required', 'string', 'max:25'],
        ]);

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

    public function register(Request $request): RedirectResponse
    {
        $normalizedPhone = AdibartaSmsService::normalizeBangladeshiPhone((string) $request->input('phone'));
        if (!$normalizedPhone) {
            return back()->withErrors(['phone' => 'Please enter a valid Bangladeshi phone number (e.g. 017XXXXXXXX).'])->withInput();
        }

        $request->merge(['normalized_phone' => $normalizedPhone]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'normalized_phone' => ['required', 'string', 'unique:users,phone'],
            'otp_code' => ['required', 'digits:6'],
            'nid_number' => ['nullable', 'regex:/^(\d{10}|\d{13}|\d{17})$/'],
            'nid_image' => ['required', 'image', 'max:5120'],
            'email' => ['nullable', 'email', 'max:180', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'normalized_phone.unique' => 'This phone number is already registered.',
            'nid_number.regex' => 'NID number must be 10, 13, or 17 digits.',
            'nid_image.required' => 'Please upload your NID card photo.',
        ]);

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
            'nid_number' => $validated['nid_number'] ?? null,
            'nid_image_path' => $nidImagePath,
            'phone_verified_at' => now(),
            'password' => Hash::make($validated['password']),
            'is_admin' => false,
            'is_active' => true,
        ]);

        Auth::login($user);

        return redirect()->route('investor.dashboard')->with('success', 'Registration successful! Your phone number is verified.');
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
