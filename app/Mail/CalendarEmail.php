<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CalendarEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $calendarData;

    public function __construct($calendarData)
    {
        $this->calendarData = $calendarData;
    }

    public function build()
    {
        return $this->subject('Upcoming Calendar Events')
                    ->view('emails.calenderemail')
                    ->with(['calendarData' => $this->calendarData]);
    }
}
