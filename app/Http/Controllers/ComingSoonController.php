<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class ComingSoonController extends Controller
{
    /**
     * Show the interactive coming soon page.
     */
    public function index(): View
    {
        $explicitDate = config('launch.launch_date');

        if (!empty($explicitDate)) {
            $launchTarget = Carbon::parse($explicitDate);
        } else {
            // Keep the countdown target consistent across page reloads
            $cachedIso = Cache::rememberForever('launch_countdown_target', function () {
                $days = (int) config('launch.countdown_days', 10);
                return now()->addDays($days)->toIso8601String();
            });

            $launchTarget = Carbon::parse($cachedIso);

            // If it already passed, reset to +10 days
            if ($launchTarget->isPast()) {
                $days = (int) config('launch.countdown_days', 10);
                $launchTarget = now()->addDays($days);
                Cache::forever('launch_countdown_target', $launchTarget->toIso8601String());
            }
        }

        $now = now();
        $remainingSeconds = max(0, $launchTarget->diffInSeconds($now, false) < 0 ? abs($launchTarget->diffInSeconds($now)) : 0);
        $totalWindowSeconds = (int) config('launch.countdown_days', 10) * 86400;

        return view('coming-soon', [
            'launchTargetIso' => $launchTarget->toIso8601String(),
            'launchTargetTimestamp' => $launchTarget->timestamp * 1000,
            'remainingSeconds' => $remainingSeconds,
            'totalWindowSeconds' => max($totalWindowSeconds, 1),
            'brandName' => config('app.name', 'Bogura'),
            'tagline' => config('launch.tagline'),
            'headline' => config('launch.headline'),
            'description' => config('launch.description'),
            'contactEmail' => config('launch.contact_email'),
            'features' => config('launch.features', []),
            'socials' => config('launch.socials', []),
            'subscriberCount' => rescue(fn () => Subscriber::count(), 0, false),
        ]);
    }

    /**
     * Handle early-access email subscription.
     */
    public function subscribe(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email:filter', 'max:255'],
        ], [
            'email.required' => 'Please provide an email address.',
            'email.email' => 'Please provide a valid email address.',
            'email.max' => 'Email address is too long.',
        ]);

        $normalizedEmail = strtolower(trim($validated['email']));

        $existing = Subscriber::where('email', $normalizedEmail)->first();

        if ($existing) {
            $message = "You're already registered! We'll notify you as soon as we launch.";
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'info',
                    'message' => $message,
                    'total' => Subscriber::count(),
                ]);
            }
            return back()->with('info', $message);
        }

        try {
            Subscriber::create([
                'email' => $normalizedEmail,
                'ip_address' => $request->ip(),
                'user_agent' => substr((string) $request->header('User-Agent'), 0, 500),
                'status' => 'active',
            ]);

            $message = 'Success! You are on the VIP early access list.';
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'success',
                    'message' => $message,
                    'total' => Subscriber::count(),
                ]);
            }
            return back()->with('success', $message);
        } catch (\Exception $e) {
            Log::error('Subscription error: ' . $e->getMessage());

            $errorMsg = 'Unable to save subscription right now. Please try again.';
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $errorMsg,
                ], 500);
            }
            return back()->withErrors(['email' => $errorMsg]);
        }
    }
}
