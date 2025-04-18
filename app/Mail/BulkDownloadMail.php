<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BulkDownloadMail extends Mailable
{
    use Queueable, SerializesModels;

    public $zipPath;
    public $customMessage;

    /**
     * Create a new message instance.
     */
    public function __construct($zipPath, $customMessage)
    {
        $this->zipPath = $zipPath;
        $this->customMessage = $customMessage;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Bulk Report Download') // Set the email subject
                    ->view('emails.bulk_download') // View for the email content
                    ->attach($this->zipPath, [ // Attach the zip file
                        'as' => 'reports.zip',
                        'mime' => 'application/zip',
                    ])
                    ->with(['messageContent' => $this->customMessage]); // Pass custom message to the view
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
