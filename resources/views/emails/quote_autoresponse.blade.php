@extends('emails.layouts.vant_corporate')

@section('email_subject', 'Recibimos tu solicitud — VANT | VENEZUELA')
@section('email_title', 'Solicitud recibida con éxito')

@section('email_body')
    <p style="margin: 0 0 16px 0;">
        Hola <strong>{{ $clientName ?? 'cliente' }}</strong>, gracias por contactar a <strong>VANT | VENEZUELA</strong>. Hemos recibido tu solicitud y nuestro equipo técnico la está revisando.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #F0F1F2; border-radius: 8px; padding: 16px; margin: 20px 0;">
        <tr>
            <td style="font-size: 13px; color: #1C1C1E; line-height: 1.7;">
                @if(!empty($planName))
                    <strong>Plan / Servicio:</strong> {{ $planName }}<br>
                @endif
                @if(!empty($paymentMethod))
                    <strong>Método de pago preferido:</strong> {{ $paymentMethod }}<br>
                @endif
                @if(!empty($messageText))
                    <strong>Requerimiento:</strong> {{ $messageText }}
                @endif
            </td>
        </tr>
    </table>

    <p style="margin: 0;">
        Te responderemos a la brevedad con los siguientes pasos para iniciar tu proyecto.
    </p>
@endsection

@section('email_cta_url', 'https://api.whatsapp.com/send?phone=584120770039')
@section('email_cta_text', 'HABLAR POR WHATSAPP')