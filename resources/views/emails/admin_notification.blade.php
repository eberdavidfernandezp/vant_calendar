@extends('emails.layouts.vant_corporate')
@section('email_subject', $titulo)
@section('email_title', $titulo)
@section('email_body')
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#F0F1F2;border-radius:8px;">
        @foreach ($datos as $etiqueta => $valor)
            @if (filled($valor))
                <tr><td style="padding:6px 16px;font-size:13px;line-height:1.6;color:#1C1C1E;"><strong>{{ $etiqueta }}:</strong> {{ $valor }}</td></tr>
            @endif
        @endforeach
    </table>
@endsection
