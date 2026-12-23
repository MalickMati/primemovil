<?php

namespace App\Mail;

use App\Models\Company;
use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvoiceCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Invoice $invoice,
        public Company $company,
    ) {
        $this->invoice->loadMissing(['contact', 'items']);
    }

    public function envelope(): Envelope
    {
        $cleanNumber = str_replace('-', '', $this->invoice->number);
        $docTitle = $this->invoice->seriesLabel();
        $fromAddress = $this->company->email ?: config('mail.from.address', 'noreply@primemovil.es');

        return new Envelope(
            from: new Address($fromAddress, $this->company->name),
            replyTo: $this->company->email ? [new Address($this->company->email, $this->company->name)] : [],
            subject: "{$docTitle} #{$cleanNumber} · {$this->company->name}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.invoice-created',
        );
    }
}
