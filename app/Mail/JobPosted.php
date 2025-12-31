<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\JOBSMODEL;

class JobPosted extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public JOBSMODEL $job) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Job Posted',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.job-posted',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
