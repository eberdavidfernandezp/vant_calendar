<section id="web-apps" class="w-full overflow-hidden bg-gradient-to-br from-[#121214] via-[#1C1C1E] to-[#1A242F] border-y border-[#5A738E]/40 text-[#F0F1F2] px-5 sm:px-8 lg:px-16 xl:px-24 py-12 lg:py-20 lg:min-h-[75vh] flex items-center">
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center w-full">
    <div class="order-1 lg:col-span-7 space-y-6">
      <p class="inline-block text-[11px] font-mono tracking-widest uppercase px-3 py-1 rounded-full bg-[#5A738E]/20 border border-[#5A738E]/50">// DESARROLLO A MEDIDA · SYS_WEB</p>
      <h2 class="text-3xl sm:text-4xl lg:text-5xl xl:text-6xl font-extrabold tracking-tight leading-none">SITIOS WEB &amp; APPS WEB <span class="text-[#5A738E]">DE ALTO RENDIMIENTO</span></h2>
      <p class="text-[#BFC0C0]">Para todo tipo de empresas: infraestructura digital diseñada para potenciar tu marketing digital, multiplicar tu exposición y cerrar más ventas.</p>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-2">
        @foreach (['CÓMO POTENCIA TU MARKETING' => [
            'Convierte el tráfico de tus redes sociales (Instagram, TikTok, Ads) en clientes reales.',
            'Aumenta tu exposición en buscadores (SEO técnico) y proyecta máxima autoridad.',
            'Elimina la fricción del DM: catálogos, reservas y embudos automatizados 24/7.',
            'Código propio ultrarrápido (PHP / Laravel / JS) adaptado a cualquier negocio.'],
          'PARA QUIÉN ES' => [
            'PYMEs y negocios locales que necesitan su primera web profesional o landing de ventas.',
            'Empresas en expansión que requieren e-commerce, catálogos o sistemas de reservas.',
            'Marcas consolidadas que necesitan Apps Web a medida, paneles (CRM/ERP) o integraciones.']] as $titulo => $items)
          <div class="bg-[#2C2C2E]/40 border border-[#6E6E73]/30 rounded-xl p-5 backdrop-blur-sm hover:border-[#5A738E]/60 transition-colors">
            <h3 class="font-bold text-sm mb-3">{{ $titulo }}</h3>
            <ul class="space-y-2 text-sm text-[#BFC0C0]">@foreach ($items as $item)<li>— {{ $item }}</li>@endforeach</ul>
          </div>
        @endforeach
      </div>
      <a href="{{ route('vant.chat', ['custom' => 1, 'service' => 'web_app']) }}" class="inline-block w-full sm:w-auto text-center bg-[#F0F1F2] text-[#1C1C1E] hover:bg-[#5A738E] hover:text-[#F0F1F2] font-bold uppercase tracking-wider text-xs sm:text-sm px-8 py-4 rounded-lg shadow-[0_0_25px_rgba(90,115,142,0.35)] transition-all duration-300">Cotizar Sitio Web / App Web →</a>
    </div>
    <div class="order-2 lg:col-span-5 relative flex flex-col gap-4">
      <div aria-hidden="true" class="absolute inset-0 pointer-events-none" style="background:radial-gradient(circle,rgba(90,115,142,.25),transparent 70%);filter:blur(40px)"></div>
      @php $fx = 'object-cover rounded-xl border border-[#6E6E73]/40 bg-[#2C2C2E] grayscale hover:grayscale-0 hover:-translate-y-1 transition-all duration-500'; @endphp
      <img loading="lazy" alt="Dashboard y App Web de alto rendimiento VANT" src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1200&q=80" class="relative w-full h-56 sm:h-64 lg:h-72 shadow-2xl {{ $fx }}">
      <div class="relative grid grid-cols-2 gap-4">
        <img loading="lazy" alt="Desarrollo de código limpio PHP Laravel" src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80" class="w-full h-32 sm:h-36 shadow-lg {{ $fx }}">
        <img loading="lazy" alt="Diseño UX UI moderno para conversión" src="https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&w=800&q=80" class="w-full h-32 sm:h-36 shadow-lg {{ $fx }}">
      </div>
      <p class="absolute -top-3 right-0 sm:right-4 bg-[#1C1C1E]/90 backdrop-blur-md border border-[#5A738E]/60 px-4 py-2 rounded-lg shadow-xl text-xs font-bold">⚡ +SEO / +CONVERSIÓN 24/7</p>
    </div>
  </div>
</section>
