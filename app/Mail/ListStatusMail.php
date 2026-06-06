<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ListStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    /**
     * Create a new message instance.
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $status = $this->data['status'];
        $listing = $this->data['listing'];
        $subject = '';

        // Determine subject based on status
        if ($status == 'suspend') {
            $subject = 'List ' . $listing->getFullName() . ' Suspend';
        } elseif ($status == 'approved') {
            $subject = 'List ' . $listing->getFullName() . ' Active';
        } else {
            // Handle other statuses if needed
            $subject = 'Other Subject'; // Change this to fit your needs
        }

        return new Envelope(
            subject: $subject
        );
    }


    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'email.list-status',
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
