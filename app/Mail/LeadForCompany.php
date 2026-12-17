<?php

namespace App\Mail;

use App\Models\Enquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class LeadForCompany extends Mailable implements ShouldQueue
{
    use Queueable;

    public function __construct(public Enquiry $enquiry) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->enquiry->category->name.' quote request: '.$this->enquiry->town.', '.$this->enquiry->county, replyTo: array_filter([$this->enquiry->email]));
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.lead-for-company');
    }
}
