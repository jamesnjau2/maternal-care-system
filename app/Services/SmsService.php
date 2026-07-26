<?php

namespace App\Services;

use AfricasTalking\SDK\AfricasTalking;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected $sms;

    public function __construct()
    {
        $at = new AfricasTalking(
            config('services.africastalking.username'),
            config('services.africastalking.api_key')
        );

        $this->sms = $at->sms();
    }

    public function send(string $to, string $message): bool
    {
        try {
            // Africa's Talking expects phone numbers in international format e.g. +2547XXXXXXXX
            $formattedTo = $this->formatPhoneNumber($to);

            $result = $this->sms->send([
                'to' => $formattedTo,
                'message' => $message,
            ]);

            Log::info('SMS sent', ['to' => $formattedTo, 'result' => $result]);
            return true;
        } catch (\Exception $e) {
            Log::error('SMS failed', ['to' => $to, 'error' => $e->getMessage()]);
            return false;
        }
    }

    protected function formatPhoneNumber(string $phone): string
    {
        $phone = preg_replace('/\D/', '', $phone); // strip non-digits

        if (str_starts_with($phone, '0')) {
            return '+254' . substr($phone, 1);
        }

        if (str_starts_with($phone, '254')) {
            return '+' . $phone;
        }

        return $phone; // assume already formatted
    }
}