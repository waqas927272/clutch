<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class HandOverMail extends Mailable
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
        $subject = '';

        // Check if $data['status'] is set and not empty
        if (isset($this->data['status']) && !empty($this->data['status'])) {
            // Customize subject based on $data['status']
            switch ($this->data['status']) {
                case 'checkedout':
                    $subject = 'Checkedout Mail';
                    break;
                case 'checkedin':
                    $subject = 'Checkedin Mail';
                    break;
                    // Add more cases as needed
                default:
                    // Default subject remains 'Hand Over Mail'
                    break;
            }
        }

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'email.handover',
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
