<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('email_subject', 'VANT | VENEZUELA')</title>
</head>
<body style="margin: 0; padding: 0; background-color: #F0F1F2; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1C1C1E; -webkit-font-smoothing: antialiased;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #F0F1F2; padding: 32px 16px;">
        <tr>
            <td align="center">
                <!-- Contenedor Principal -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width: 600px; background-color: #FFFFFF; border: 1px solid #E5E7EB; border-radius: 12px; overflow: hidden;">
                    
                    <!-- 1. Header Logo -->
                    <tr>
                        <td style="padding: 36px 40px 12px 40px; text-align: left;">
                            <div style="font-size: 20px; font-weight: 900; letter-spacing: 0.14em; color: #1C1C1E; text-transform: uppercase;">
                                VANT <span style="color: #5A738E;">|</span> VENEZUELA
                            </div>
                            <div style="font-size: 10px; font-family: monospace; letter-spacing: 0.15em; color: #6E6E73; text-transform: uppercase; margin-top: 4px;">
                                // SISTEMAS DIGITALES DE ALTO RENDIMIENTO
                            </div>
                        </td>
                    </tr>

                    <!-- 2. Headline -->
                    <tr>
                        <td style="padding: 12px 40px 0 40px;">
                            <h1 style="margin: 24px 0 16px 0; font-size: 28px; font-weight: 800; line-height: 1.2; color: #1C1C1E; letter-spacing: -0.5px;">
                                @yield('email_title', 'Confirmación de solicitud')
                            </h1>
                        </td>
                    </tr>

                    <!-- 3. Body Content -->
                    <tr>
                        <td style="padding: 0 40px; font-size: 15px; line-height: 1.6; color: #1C1C1E;">
                            @yield('email_body')
                        </td>
                    </tr>

                    <!-- 4. CTA Button Opcional -->
                    @hasSection('email_cta_url')
                    <tr>
                        <td style="padding: 28px 40px 16px 40px; text-align: left;">
                            <a href="@yield('email_cta_url')"
                               style="display: inline-block; background-color: #5A738E; color: #F0F1F2; text-decoration: none; font-size: 13px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; padding: 14px 36px; border-radius: 9999px;">
                                @yield('email_cta_text', 'HABLAR POR WHATSAPP')
                            </a>
                        </td>
                    </tr>
                    @endif

                    <!-- 5. Aviso No-Reply & Cierre -->
                    <tr>
                        <td style="padding: 24px 40px 36px 40px; font-size: 13px; line-height: 1.5; color: #6E6E73;">
                            <p style="margin: 0 0 12px 0;">
                                Si no realizaste esta solicitud o tienes alguna duda, contáctanos por nuestros canales oficiales.
                            </p>
                            <p style="margin: 0;">
                                Este correo se genera automáticamente desde el servidor de VANT | VENEZUELA. Por favor, no respondas directamente a esta bandeja.
                            </p>
                        </td>
                    </tr>

                    <!-- 6. Footer Corporativo -->
                    <tr>
                        <td style="background-color: #F7F7F7; padding: 24px 40px; border-top: 1px solid #E5E7EB; font-size: 11px; line-height: 1.6; color: #8E8E93;">
                            <div style="font-size: 13px; font-weight: 800; letter-spacing: 0.12em; color: #6E6E73; text-transform: uppercase; margin-bottom: 10px;">
                                VANT | VENEZUELA
                            </div>
                            <p style="margin: 0 0 8px 0;">
                                Instagram: <a href="https://instagram.com/vant_vzla" style="color: #5A738E; text-decoration: none;">@vant_vzla</a> &nbsp;·&nbsp;
                                Web: <a href="https://www.vantvzla.com" style="color: #5A738E; text-decoration: none;">vantvzla.com</a> &nbsp;·&nbsp;
                                WhatsApp: <a href="https://api.whatsapp.com/send?phone=584120770039" style="color: #5A738E; text-decoration: none;">+58 412 077 0039</a>
                            </p>
                            <p style="margin: 0 0 8px 0;">
                                Este mensaje fue enviado a {{ $recipientEmail ?? 'ti' }}.
                            </p>
                            <p style="margin: 0 0 8px 0;">
                                <a href="https://www.vantvzla.com" style="color: #6E6E73; text-decoration: underline;">Términos</a> &nbsp;·&nbsp;
                                <a href="https://www.vantvzla.com" style="color: #6E6E73; text-decoration: underline;">Privacidad</a> &nbsp;·&nbsp;
                                <a href="https://www.vantvzla.com/chat-cotizacion?custom=1" style="color: #6E6E73; text-decoration: underline;">Contacto</a>
                            </p>
                            <p style="margin: 0;">
                                VANT | VENEZUELA · Mérida, Venezuela · &copy; {{ date('Y') }} Todos los derechos reservados.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>