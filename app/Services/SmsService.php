<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    public static function send($number, $message)
    {
        $number = trim($number);

        if (str_starts_with($number, '+63')) {
            $number = substr($number, 1);
        } elseif (str_starts_with($number, '09')) {
            $number = '63' . substr($number, 1);
        }

        $response = Http::asForm()->post('https://www.iprogsms.com/api/v1/sms_messages', [
            'api_token'    => config('services.iprog.token'),
            'phone_number' => $number,
            'message'      => $message,
        ]);

        Log::info('IPROG SMS RESPONSE', [
            'phone_number' => $number,
            'status_code' => $response->status(),
            'body' => $response->body(),
        ]);

        return [
            'http_status' => $response->status(),
            'response'    => $response->json() ?: $response->body(),
        ];
    }
}