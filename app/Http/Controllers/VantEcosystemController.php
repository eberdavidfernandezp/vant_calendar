<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\QrLink; // Asegúrate de tener este modelo o cámbialo por tu lógica de base de datos

class VantEcosystemController extends Controller
{
    public function home()
    {
        return view('vant.home');
    }

    public function about()
    {
        return view('vant.about');
    }

    public function portfolio()
    {
        return view('vant.portfolio', ['projects' => \App\Models\PortfolioProject::where('is_public', true)->orderBy('sort_order')->latest('id')->get()]);
    }

    public function chatQuote()
    {
        return view('vant.chat_quote');
    }

    public function dispatchLead(Request $request)
    {
        $d = $request->validate([
            'client_name' => 'required|string|min:2|max:80',
            'client_email' => 'required|email|max:120',
            'project_type' => 'required|string|max:100',
            'budget_range' => 'required|string|max:50',
            'message' => 'required|string|min:15|max:600',
            'dispatch_channel' => 'required|in:smtp,whatsapp',
        ]);
        $resumen = "Cliente / Marca: {$d['client_name']}\nCorreo: {$d['client_email']}\nProyecto: {$d['project_type']}\nInversión: {$d['budget_range']}\nRequerimiento: {$d['message']}";

        if ($d['dispatch_channel'] === 'whatsapp') {
            return response()->json(['status' => 'success', 'method' => 'whatsapp',
                'redirect_url' => 'https://api.whatsapp.com/send?phone=584120770039&text='.urlencode($resumen)]);
        }

        try {
            Mail::send('emails.admin_notification', ['titulo' => 'Nueva cotización a medida', 'recipientEmail' => config('mail.vant_admin_email'), 'datos' => [
                'Cliente / Marca' => $d['client_name'], 'Correo' => $d['client_email'], 'Proyecto' => $d['project_type'], 'Presupuesto' => $d['budget_range'], 'Requerimiento' => $d['message'],
            ]], fn ($m) => $m->to(config('mail.vant_admin_email'))->replyTo($d['client_email'])->subject('[COTIZACIÓN A MEDIDA] VANT'));
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('SMTP dispatchLead error: '.$e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'No pudimos enviar el correo. Escríbenos por WhatsApp al +58 412 077 0039.'], 500);
        }
        $mensaje = 'Tu solicitud fue enviada exitosamente. Te enviamos una confirmación a tu correo.';
        try {
            Mail::send('emails.quote_autoresponse', ['planName' => 'Cotización a medida', 'recipientEmail' => $d['client_email']],
                fn ($m) => $m->to($d['client_email'])->subject('VANT — Solicitud recibida'));
        } catch (\Throwable $e) {
            report($e);
            $mensaje = 'Recibimos tu solicitud, pero no pudimos enviar el correo de confirmación.';
        }

        return response()->json(['status' => 'success', 'method' => 'smtp', 'message' => $mensaje]);
    }
    public function terms() { return view('vant.terms'); }
    public function privacy() { return view('vant.privacy'); }
    public function contact() { return view('vant.contact'); }
    public function portfolioShow(\App\Models\PortfolioProject $project)
    {
        abort_unless($project->is_public, 404);
        return view('vant.portfolio_show', compact('project'));
    }



public function redirectQr($slug)
{
    // Busca el enlace QR por su slug o da 404 si no existe
    $qrLink = QrLink::where('slug', $slug)->firstOrFail();

    // Incrementa el contador de clics de forma automática
    $qrLink->increment('clicks_count');

    // Redirige al destino final que tengas configurado en la base de datos
    return redirect()->away($qrLink->target_url);
}

}