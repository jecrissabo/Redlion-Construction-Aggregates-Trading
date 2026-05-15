<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotificationReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $subjectLine;
    public string $messageBody;
    public string $senderName;
    public string $originalMessage;
    public ?string $logoUrl;
    public ?string $replyWebUrl;

    public function __construct(
        string $subjectLine,
        string $messageBody,
        string $senderName = 'Admin',
        string $originalMessage = '',
        ?string $logoUrl = null,
        ?string $replyWebUrl = null
    ) {
        $this->subjectLine = $subjectLine;
        $this->messageBody = $messageBody;
        $this->senderName = $senderName;
        $this->originalMessage = $originalMessage;
        $this->logoUrl = $logoUrl;
        $this->replyWebUrl = $replyWebUrl;
    }

    public function build()
    {
        return $this->subject($this->subjectLine)
            ->view('emails.notification-reply')
            ->with([
                'subjectLine' => $this->subjectLine,
                'messageBody' => $this->messageBody,
                'senderName' => $this->senderName,
                'originalMessage' => $this->originalMessage,
                'logoUrl' => $this->logoUrl,
                'replyWebUrl' => $this->replyWebUrl,
            ]);
    }
}