<?php

namespace App\Http\Controllers;

use App\Mail\NotificationReplyMail;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotificationReplyController extends Controller
{
    public function store(Request $request, DatabaseNotification $notification)
    {
        return $this->send($request, $notification);
    }

    public function send(Request $request, DatabaseNotification $notification)
    {
        abort_if($notification->notifiable_id !== auth()->id(), 403);

        $data = $request->validate([
            'to'      => ['required', 'email'],
            'subject' => ['required', 'string', 'max:190'],
            'message' => ['required', 'string', 'max:10000'],
        ]);

        try {
            $phone = $notification->data['phone'] ?? null;

            Mail::to($data['to'])->send(new NotificationReplyMail(
                subjectLine: $data['subject'],
                messageBody: $data['message'],
                senderName: auth()->user()->name ?? 'Admin',
                originalMessage: $notification->data['message'] ?? '',
                logoUrl: asset('images/logo.jpg'),
                replyWebUrl: 'mailto:inquire.redlion@gmail.com'
            ));

            // Send SMS reply to customer
if (!empty($notification->data['phone'])) {

    $smsMessage =
    "REDLION CONSTRUCTION\n\n".
    "Admin Reply:\n".
    "{$request->message}\n\n".
    "Thank you.";

    SmsService::send(
        $notification->data['phone'],
        $smsMessage
    );
}

            Log::info('Reply email and SMS sent', [
                'to' => $data['to'],
                'phone' => $phone,
                'notification_id' => $notification->id,
            ]);

            if (is_null($notification->read_at)) {
                $notification->markAsRead();
            }

            return back()->with('success', !empty($phone)
                ? 'Reply sent successfully by Gmail and SMS!'
                : 'Reply sent successfully by Gmail!');
        } catch (\Throwable $e) {
            Log::error('Reply failed', [
                'notification_id' => $notification->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors([
                'message' => 'Reply failed: ' . $e->getMessage()
            ]);
        }
    }
}