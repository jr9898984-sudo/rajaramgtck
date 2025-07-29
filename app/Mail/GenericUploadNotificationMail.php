<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class GenericUploadNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $subjectText;
    public $bodyText;
    public $attachmentPath;
    public $userName;

    public function __construct($subjectText, $bodyText, $attachmentPath = null, $userName = null)
    {
        $this->subjectText = $subjectText;
        $this->bodyText = $bodyText;
        $this->attachmentPath = $attachmentPath;
        $this->userName = $userName;
    }

    public function build()
    {
        $email = $this->view('emails.generic_upload_notification')
            ->subject($this->subjectText)
            ->with([
                'bodyText' => $this->bodyText,
                'userName' => $this->userName,
            ]);

        if ($this->attachmentPath && file_exists($this->attachmentPath)) {
            $email->attach($this->attachmentPath);
        }

        return $email;
    }
}
