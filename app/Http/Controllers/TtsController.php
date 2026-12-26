<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;

class TtsController extends Controller
{
    /**
     * Proxy natural Bangladeshi (bn-BD) or English TTS audio.
     */
    public function speak(Request $request): Response
    {
        $text = trim((string) $request->query('q', ''));
        $lang = $request->query('tl', 'bn-BD') === 'en-US' ? 'en-US' : 'bn-BD';

        if ($text === '') {
            abort(400, 'Text is required.');
        }

        $text = mb_substr($text, 0, 220);

        try {
            $response = Http::timeout(8)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0',
                    'Referer' => 'https://translate.google.com/',
                ])
                ->get('https://translate.google.com/translate_tts', [
                    'ie' => 'UTF-8',
                    'client' => 'tw-ob',
                    'tl' => $lang,
                    'q' => $text,
                ]);

            if ($response->successful() && strlen($response->body()) > 100) {
                return response($response->body(), 200, [
                    'Content-Type' => 'audio/mpeg',
                    'Cache-Control' => 'public, max-age=86400',
                ]);
            }
        } catch (\Throwable $e) {
            // Fall through to 502 so client falls back to browser speechSynthesis
        }

        abort(502, 'TTS service unavailable.');
    }
}
