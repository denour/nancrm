<?php

namespace App\Mail;

use App\Models\AccountStatement;
use App\Models\Client;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class AccountStatementMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public Client $client,
        public AccountStatement $statement,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Estado de Cuenta - {$this->client->name}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.account-statement',
            with: [
                'clientName' => $this->client->name,
                'periodStart' => $this->statement->period_start->format('d/m/Y'),
                'periodEnd' => $this->statement->period_end->format('d/m/Y'),
                'balance' => number_format($this->statement->balance, 2),
            ],
        );
    }

    /**
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        if ($this->statement->pdf_path && Storage::exists($this->statement->pdf_path)) {
            return [
                Attachment::fromStorage($this->statement->pdf_path)
                    ->as('estado-de-cuenta.pdf')
                    ->withMime('application/pdf'),
            ];
        }

        return [];
    }
}
