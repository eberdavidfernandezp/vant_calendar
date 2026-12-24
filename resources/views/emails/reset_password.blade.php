@extends('emails.layouts.vant_corporate')
@section('email_subject', 'Restablecer contraseña')
@section('email_title', 'Restablecer contraseña')
@section('email_body')
    <p style="margin:0;">Recibimos una solicitud para restablecer la contraseña de tu cuenta en VANT | VENEZUELA. Haz clic en el botón inferior para crear una nueva contraseña. Este enlace expirará en 60 minutos.</p>
@endsection
@section('email_cta_url', $url)
@section('email_cta_text', 'RESTABLECER CONTRASEÑA')
