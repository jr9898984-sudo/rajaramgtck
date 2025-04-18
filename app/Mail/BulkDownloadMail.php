<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class BulkDownloadMail extends Mailable
{
    use Queueable, SerializesModels;

    public $zipPath;
    public $customMessage;

    public function __construct($zipPath, $customMessage)
    {
        $this->zipPath = $zipPath;
        $this->customMessage = $customMessage;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Bulk Report Download'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.bulk_download',
            with: [
                'messageContent' => $this->customMessage,
            ],
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromPath($this->zipPath)
                ->as('reports.zip')
                ->withMime('application/zip'),
        ];
    }
}
