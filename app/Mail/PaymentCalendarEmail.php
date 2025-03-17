<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentCalendarEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $paymentCalendarData;
    public $tokenKey;

    public function __construct($paymentCalendarData, $tokenKey)
    {
        $this->paymentCalendarData = $paymentCalendarData;
        $this->tokenKey = $tokenKey;
    }

    public function build()
    {
        return $this->subject('Payment & Calendar Notification')
                    ->view('emails.payment_calendar_email')
                    ->with([
                        'paymentCalendarData' => $this->paymentCalendarData,
                        'tokenKey' => $this->tokenKey
                    ]);
    }
}
