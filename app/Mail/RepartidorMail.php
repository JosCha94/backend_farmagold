<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RepartidorMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nuevo Pedido Asignado',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.repartidor', // Vista nueva que creaste
            with: [
                'nombre' => $this->data['nombre'],
                'pedido_id' => $this->data['pedido_id'],
                'direccion' => $this->data['direccion'],
                'cliente' => $this->data['cliente'],
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
