<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class NotaMail extends Mailable
{
    // Properti public otomatis tersedia di view emails.nota
    public function __construct(public object $trx, public $detail)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Nota ' . $this->trx->no_nota . ' - Toko Usaha Baru');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.nota');
    }
}
