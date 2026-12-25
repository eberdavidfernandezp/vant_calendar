@include('emails.admin_notification', ['titulo' => 'Nueva solicitud '.$solicitud->reference_code, 'recipientEmail' => config('mail.vant_admin_email'), 'datos' => [
    'Plan' => $solicitud->plan_selected, 'Tipo' => $solicitud->client_type, 'Contacto' => $solicitud->full_name, 'Correo' => $solicitud->email,
    'WhatsApp' => $solicitud->phone, 'Empresa' => $solicitud->company_name, ($solicitud->tax_id_type ?: 'Documento fiscal') => $solicitud->company_tax_id, 'Objetivo' => $solicitud->project_goal,
    'País' => $solicitud->detected_country, 'Total' => $solicitud->total_amount.' '.$solicitud->currency,
    'Método preferido' => $solicitud->payment_method, 'Estado del pago' => $solicitud->payment_status,
]])
