<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Attachment;

class CompraMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;
    public $pdfContent;
    public $pdfFileName;

    public function __construct($data, $pdfContent = null, $pdfFileName = 'documento.pdf')
    {
        $this->data = $data;
        $this->pdfContent = $pdfContent;
        $this->pdfFileName = $pdfFileName;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Tu Boleta de Pedido',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.boleta',
            with: [
                'nombre' => $this->data['nombre'],
                'pedido_id' => $this->data['pedido_id'],
                // 'url_boleta_descarga' => $this->data['url_boleta_descarga'] ?? null, // ¡Añade esta línea!
                // 'url_mis_pedidos' => $this->data['url_mis_pedidos'] ?? null, // Si también pasas esta URL
            ]
        );
    }

    public function attachments(): array
    {
        if ($this->pdfContent) {
            return [
                Attachment::fromData(fn() => $this->pdfContent, $this->pdfFileName)
                    ->withMime('application/pdf'),
            ];
        }
        return [];
    }
}
