<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BulkDownloadMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
  
     public $zipPath;
     public $customMessage;
 
     public function __construct($zipPath, $customMessage)
     {
         $this->zipPath = $zipPath;
         $this->customMessage = $customMessage;
     }
 
     public function build()
     {
         return $this->subject('Bulk Report Download')
                     ->view('emails.bulk_download_message')
                     ->attach($this->zipPath, [
                         'as' => 'reports.zip',
                         'mime' => 'application/zip',
                     ])
                     ->with(['messageContent' => $this->customMessage]);
     }
    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Bulk Download Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'view.name',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
