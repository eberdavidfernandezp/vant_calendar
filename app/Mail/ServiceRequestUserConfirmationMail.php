<?php
namespace App\Mail;
use App\Models\ServiceRequest;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\{Content, Envelope};
class ServiceRequestUserConfirmationMail extends Mailable {
    public function __construct(public ServiceRequest $solicitud) {}
    public function envelope(): Envelope {
        $s = $this->solicitud;
        return new Envelope(subject: "VANT | VENEZUELA — Solicitud recibida ({$s->reference_code})");
    }
    public function content(): Content { return new Content(view: 'emails.service_request_user'); }
}
