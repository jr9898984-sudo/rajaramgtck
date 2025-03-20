<?php


namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CommonMail extends Mailable
{
    public $paymentCalendarData;
    public $tokenKey;
    public $subject;
    public $fromAddress;

    public function __construct($paymentCalendarData, $tokenKey, $subject, $fromAddress)
    {
        $this->paymentCalendarData = $paymentCalendarData;
        $this->tokenKey = $tokenKey;
        $this->subject = $subject;
        $this->fromAddress = $fromAddress;
    }

    public function build()
    {
        return $this->from($this->fromAddress, 'GREENTICKHR SOLUTIONS PRIVATE LIMITED') // Set dynamic from address
            ->subject($this->subject) // Set dynamic subject
            ->view('emails.payment_calendar_email')
            ->with([
                'paymentCalendarData' => $this->paymentCalendarData,
                'tokenKey' => $this->tokenKey
            ]);
    }
}
