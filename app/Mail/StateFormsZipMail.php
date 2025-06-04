<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StateFormsZipMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $zipFileName;

    public function __construct(string $zipFileName)
    {
        $this->zipFileName = $zipFileName;
    }

    public function build()
    {
        $path = storage_path("app/public/{$this->zipFileName}");
        return $this->subject('Your State Forms ZIP')
                    ->view('emails.state_forms_zip') // Create this blade view
                    ->attach($path);
    }
}
