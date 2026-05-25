<?php

namespace App\Mail;
use App\Models\Aviso;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AvisoCriado extends Mailable
{
    use Queueable, SerializesModels;

    public $aviso;

    public function __construct(Aviso $aviso)
    {
        $this->aviso = $aviso;
    }

    public function build()
    {
        return $this->subject('Novo Aviso: ' . $this->aviso->title)
                    ->markdown('emails.aviso.criado');
    }


}
