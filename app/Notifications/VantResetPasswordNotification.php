<?php
namespace App\Notifications;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
class VantResetPasswordNotification extends ResetPassword {
    public function toMail($notifiable): MailMessage {
        $url = route('password.reset', ['token' => $this->token, 'email' => $notifiable->getEmailForPasswordReset()]);
        return (new MailMessage)->subject('Restablecer contraseña — VANT')
            ->view('emails.reset_password', ['url' => $url, 'recipientEmail' => $notifiable->getEmailForPasswordReset()]);
    }
}
