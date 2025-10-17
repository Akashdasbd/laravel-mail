<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StudentResulte extends Mailable
{
    use Queueable, SerializesModels;
    private $name;
    private $bangla;
    private $english;
    private $math;
    private $science;
    private $history;
    private $email;
    private $address;


    /**
     * Create a new message instance.
     */
    public function __construct($name, $bangla, $english, $math, $science, $history, $email, $address)
    {
        $this->name = $name;
        $this->bangla = $bangla;
        $this->english = $english;
        $this->math = $math;
        $this->science = $science;
        $this->history = $history;
        $this->email = $email;
        $this->address = $address;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Student Resulte',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.student-results',
            with:[
                'name' => $this->name,
                'bangla' => $this->bangla,
                'english' => $this->english,
                'math' => $this->math,
                'science' => $this->science,
                'history' => $this->history,
                'email' => $this->email,
                'address' => $this->address,
            ]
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
