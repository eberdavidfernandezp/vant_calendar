@include('vant.components.legal', ['titulo' => 'Términos de Uso', 'volver' => url()->previous() !== url()->current() ? url()->previous() : route('vant.home'), 'secciones' => [
    '1. Aceptación y alcance' => 'Al usar este sitio o solicitar un servicio aceptas estos términos. VANT | VENEZUELA ofrece servicios digitales de contenido, identidad visual, marketing y desarrollo web.',
    '2. Propiedad intelectual' => 'El código, los sistemas visuales y la identidad de VANT pertenecen a VANT. Los derechos sobre los entregables para cada cliente se definen en la propuesta aceptada. Las marcas y materiales del cliente siguen siendo suyos.',
    '3. Contratación, entregas y pagos' => 'Enviar una solicitud o cotización no genera un cobro ni un contrato. Alcance, plazos, precio, impuestos y método de pago se confirman por escrito antes de iniciar.',
    '4. Uso permitido y responsabilidad' => 'No está permitido usar las plataformas para fines ilícitos ni intentar acceder sin autorización. VANT no garantiza resultados específicos en redes sociales ni responde por fallos de plataformas de terceros, en la medida que la ley lo permita.',
]])
