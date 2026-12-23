<?php
namespace App\Mail;
use App\Models\ServiceRequest;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\{Content, Envelope};
class ServiceRequestAdminNotificationMail extends Mailable {
    public function __construct(public ServiceRequest $solicitud) {}
    public function envelope(): Envelope {
        $s = $this->solicitud;
        return new Envelope(subject: "[NUEVA SOLICITUD] {$s->plan_selected} — ".($s->company_name ?? $s->full_name));
    }
    public function content(): Content { return new Content(view: 'emails.service_request_admin'); }
}
