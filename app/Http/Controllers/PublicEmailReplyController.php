<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

class PublicEmailReplyController extends Controller
{
    // This is the admin inbox that receives replies
    private string $adminEmail;

    public function __construct()
    {
        $this->adminEmail = config('mail.from.address'); // change if you want another admin email
    }

    public function show(string $token)
    {
        $payload = Cache::get("reply_token:$token");

        abort_if(!$payload, 404, 'Reply link expired or invalid.');

        return view('public.reply', [
            'token' => $token,
            'payload' => $payload,
        ]);
    }

    public function send(Request $request, string $token)
    {
        $payload = Cache::get("reply_token:$token");

        abort_if(!$payload, 404, 'Reply link expired or invalid.');

        $data = $request->validate([
            'from_email' => ['required', 'email'],
            'message'    => ['required', 'string', 'max:8000'],
        ]);

        $subject = 'Reply: ' . ($payload['subject'] ?? 'RedLion Message');

        // Send to admin
        Mail::raw(
            "From: {$data['from_email']}\n\n"
            ."Reply Message:\n{$data['message']}\n\n"
            ."—\nOriginal:\n".($payload['original'] ?? ''),
            function ($mail) use ($data, $subject) {
                $mail->to($this->adminEmail)
                     ->replyTo($data['from_email'])
                     ->subject($subject);
            }
        );

        // optional: one-time use token
        Cache::forget("reply_token:$token");

        return back()->with('success', 'Your reply has been sent to Admin.');
    }
}