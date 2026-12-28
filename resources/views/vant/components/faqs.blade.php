<section id="faqs" class="w-full bg-[#1C1C1E] text-[#F0F1F2] py-16 px-6">
  <div class="max-w-3xl mx-auto">
    <p class="text-xs text-[#5A738E]">Preguntas frecuentes</p>
    <h2 class="text-3xl font-semibold mb-8">RESOLVEMOS TUS DUDAS TÉCNICAS</h2>
    @foreach ([
      '¿Cuánto tiempo toma ver resultados con los planes de VANT?' => 'La estructura visual, optimización de perfil y primeras piezas salen en la primera semana. Los resultados medibles de alcance y prospectos calificados comienzan a consolidarse entre los días 30 y 60 de ejecución continua.',
      '¿Los precios incluyen impuestos locales?' => 'Los montos mostrados en tu moneda local son precios base calculados automáticamente según tu país de conexión. Dependiendo de tu región fiscal, pueden aplicarse impuestos locales (como IVA o retenciones) al momento de la facturación.',
      '¿Qué métodos de pago aceptan?' => 'En Venezuela operamos con Binance Pay (USDT), PagoMóvil a tasa BCV del día y efectivo en divisas en nuestro estudio en Mérida. Para Uruguay, LATAM y clientes internacionales aceptamos Mercado Pago, PayPal y Binance Pay (USDT).',
      '¿Qué pasa si ninguno de los 3 planes se ajusta a mi negocio?' => 'Si tu empresa requiere un desarrollo a medida, un ecosistema corporativo complejo o un volumen distinto de producción, puedes activar nuestro Chat de Cotización Personalizada para estructurar una propuesta exacta para tu caso.',
      '¿Puedo cambiar de plan o cancelar en cualquier momento?' => 'Sí. Trabajamos sin cláusulas de permanencia forzada. Puedes escalar de START a PRO o PREMIUM en el siguiente ciclo mensual según el crecimiento de tu marca.',
      '¿También diseñan sitios web y aplicaciones web para empresas?' => 'Sí. Desarrollamos sitios web corporativos, landing pages, tiendas y apps web a medida para todo tipo de empresas. Cada plataforma se construye pensando en el marketing digital: mayor exposición en internet, carga rápida y embudos listos para vender más. Como cada proyecto tiene requerimientos únicos, se contrata directamente a través de nuestro Chat de Cotización.',
    ] as $pregunta => $respuesta)
      <div class="border-b border-[#6E6E73]/40">
        <button type="button" data-faq aria-expanded="false" class="w-full flex justify-between gap-4 text-left py-4 font-medium"><span>{{ $pregunta }}</span><span class="text-[#5A738E]">+</span></button>
        <div class="grid transition-[grid-template-rows,visibility] duration-300" style="grid-template-rows:0fr;visibility:hidden"><p class="overflow-hidden min-h-0 text-[#BFC0C0]"><span class="block pb-4">{{ $respuesta }}</span></p></div>
      </div>
    @endforeach
    <div class="mt-10 bg-[#2C2C2E] border border-[#6E6E73]/40 rounded-xl p-6 space-y-4">
      <p>¿Ninguno de los planes START, PRO o PREMIUM se ajusta a tus requerimientos?</p>
      <a href="{{ route('vant.chat', ['custom' => 1]) }}" class="inline-block bg-[#5A738E] rounded-lg px-5 py-3 font-medium">Solicitar Cotización Personalizada →</a>
    </div>
  </div>
</section>
<script>
document.querySelectorAll('[data-faq]').forEach(b => b.onclick = () => {
  const abrir = b.getAttribute('aria-expanded') !== 'true';
  document.querySelectorAll('[data-faq]').forEach(x => {
    const on = x === b && abrir, panel = x.nextElementSibling;
    x.setAttribute('aria-expanded', on); x.lastElementChild.textContent = on ? '−' : '+';
    panel.style.gridTemplateRows = on ? '1fr' : '0fr'; panel.style.visibility = on ? 'visible' : 'hidden';
  });
});
</script>
