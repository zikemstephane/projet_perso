<?php

namespace App\Mail;
use Illuminate\Notifications\Messages\MailMessage;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CodeVerification extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
protected $code;
     public function __construct($code)
    {
        $this->code = $code;
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Code Verification',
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

     public function build()
    {
        return $this->subject('Code de vérification')
                    ->view('emails.code_verification');
    }

        public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->line('code de verification: ' )
                    ->greeting('Bonjour,')
                    ->line("Votre code de vérification est :")
                    ->line("🔒 **{$this->code}**")
                    ->line("Ce code expirera dans 10 minutes.")
                    ->line('Merci d’utiliser notre application.');
    }
}
