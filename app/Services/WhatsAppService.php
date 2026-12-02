<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Send a WhatsApp message to the agency via CallMeBot.
     * Fails silently — never blocks the user's form submission.
     */
    public static function send(string $message): bool
    {
        $phone  = config('services.callmebot.phone');
        $apikey = config('services.callmebot.apikey');

        if (! $phone || ! $apikey) {
            Log::warning('CallMeBot not configured — WhatsApp notification skipped.');
            return false;
        }

        try {
            $response = Http::timeout(5)->get('https://api.callmebot.com/whatsapp.php', [
                'phone'  => $phone,
                'text'   => $message,
                'apikey' => $apikey,
            ]);

            if ($response->successful()) {
                return true;
            }

            Log::warning('CallMeBot failed: ' . $response->body());
            return false;
        } catch (\Throwable $e) {
            Log::error('CallMeBot error: ' . $e->getMessage());
            return false;
        }
    }
}