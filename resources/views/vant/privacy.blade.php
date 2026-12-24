@include('vant.components.legal', ['titulo' => 'Política de Privacidad', 'volver' => url()->previous() !== url()->current() ? url()->previous() : route('vant.home'), 'secciones' => [
    '1. Datos recopilados' => 'Nombre, correo, teléfono, empresa e identificación fiscal (si los indicas), requerimientos enviados en los formularios y datos de las cuentas privadas. Usamos tu dirección IP para estimar el país y mostrar precios, y cookies necesarias para la sesión.',
    '2. Finalidad' => 'Gestionar cotizaciones, dar soporte y enviar comunicaciones relacionadas con tu solicitud.',
    '3. Protección y terceros' => 'No vendemos tus datos. Para operar intervienen proveedores de correo, alojamiento y geolocalización por IP, y WhatsApp si eliges ese canal.',
    '4. Tus derechos' => 'Puedes pedir acceso, rectificación o eliminación de tus datos escribiendo a eberdfp@gmail.com.',
]])
