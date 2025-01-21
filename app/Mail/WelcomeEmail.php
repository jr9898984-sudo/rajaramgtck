<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WelcomeEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $msg;
    public $sub;

    /**
     * Create a new message instance.
     *
     * @param string $msg
     * @param string $subject
     * @return void
     */
    public function __construct($msg, $subject)
    {
        $this->msg = $msg;
        $this->sub = $subject;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject($this->sub)  // Set the email subject dynamically
                    ->view('emails.welcome')  // Use the 'emails.welcome' view for the email body
                    ->with([
                        'msg' => $this->msg,  // Pass the message data to the view
                        'subject' => $this->sub,  // Pass the subject to the view
                    ])
                    // // Attach the video with a name
                    // ->attach(public_path('assets/video/Hpy_2025.mp4'), [
                    //     'as' => 'Hpy_2025.mp4',  // Filename in the email
                    // ])
                    // Attach the image file
                    ->attach(public_path('assets/img/logo1.png'), [
                        'as' => 'logo1.png', // The name the image will have in the email
                        'mime' => 'image/png', // MIME type for the image
                    ])
                    // Attach the new year image
                    ->attach(public_path('assets/img/new_year_image_2025.png'), [
                        'as' => 'new_year_image_2025.png', // The name the image will have in the email
                        'mime' => 'image/png', // MIME type for the image
                    ]);
    }
}
