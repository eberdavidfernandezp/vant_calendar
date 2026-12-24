<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VANT | VENEZUELA</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800;900&family=Oswald:wght@500;600;700&family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #e5e5e7;
            color: #121214;
            overflow-x: hidden;
        }

        .font-condensed {
            font-family: 'Oswald', sans-serif;
        }

        .bx1 {
            margin-top: 1rem;
        }

        .formChat {
            max-width: 80%;
            justify-self: center;
        }

        /* Regla exclusiva para PC (pantallas mayores a 1024px) */
        @media (min-width: 1024px) {
            .navBar {
                position: fixed;
                margin-top: 2rem;
            }
        }
    </style>
</head>

<body class="min-h-[100dvh] relative flex flex-col justify-between w-full overflow-x-hidden">

    @include('vant.components.navbar')

    <main class="flex-1 w-full px-4 sm:px-6 md:px-12 pt-20 pb-8">
  <div class="w-full max-w-xl mx-auto flex flex-col gap-4 text-[#F0F1F2]">
    <a href="{{ route('vant.home') }}" class="inline-flex items-center gap-2 text-xs font-mono uppercase tracking-widest text-[#6E6E73] hover:text-[#F0F1F2]">← Volver</a>
    <div class="w-full bg-[#2C2C2E] border border-[#6E6E73]/40 p-4 sm:p-5 rounded-xl text-sm break-words">
      <p class="text-[#5A738E] text-xs font-mono mb-1">// ASISTENTE DE PROYECTOS</p>
      <p>¿Los planes START, PRO o PREMIUM se ajustan a tu proyecto?</p>
    </div>
    @unless (request()->boolean('custom'))
    <div id="gate" class="grid gap-2 sm:grid-cols-2">
      <a href="{{ route('vant.home') }}#plans" class="rounded-lg bg-[#2C2C2E] border border-[#6E6E73] p-3 text-center">Sí, quiero ver o elegir un plan</a>
      <button type="button" id="gateNo" class="rounded-lg bg-[#5A738E] p-3">No, necesito una cotización a medida</button>
    </div>
    @endunless
    <form id="chatQuoteForm" class="w-full bg-[#2C2C2E] border border-[#6E6E73]/30 p-4 sm:p-6 md:p-8 rounded-2xl space-y-4 transition-opacity duration-500 {{ request()->boolean('custom') ? '' : 'hidden opacity-0' }}">
      @csrf
      <div>
        <label for="client_name" class="block text-[11px] font-mono uppercase tracking-wider text-[#BFC0C0] mb-1.5">Cliente / Marca</label>
        <input class="w-full bg-[#1C1C1E] border border-[#6E6E73] text-[#F0F1F2] text-base sm:text-sm px-4 py-3 rounded-lg" id="client_name" name="client_name" placeholder="Cliente / Marca" required minlength="2" maxlength="80">
      </div>
      <div>
        <label for="client_email" class="block text-[11px] font-mono uppercase tracking-wider text-[#BFC0C0] mb-1.5">Correo</label>
        <input class="w-full bg-[#1C1C1E] border border-[#6E6E73] text-[#F0F1F2] text-base sm:text-sm px-4 py-3 rounded-lg" id="client_email" name="client_email" type="email" placeholder="correo@ejemplo.com" required maxlength="120">
      </div>
      <div>
        <label for="project_type" class="block text-[11px] font-mono uppercase tracking-wider text-[#BFC0C0] mb-1.5">Tipo de proyecto</label>
        <select class="w-full bg-[#1C1C1E] border border-[#6E6E73] text-[#F0F1F2] text-base sm:text-sm px-4 py-3 rounded-lg" id="project_type" name="project_type" required>
          <option value="Desarrollo Web de Alto Rendimiento">Desarrollo Web de Alto Rendimiento</option>
          <option value="Sistemas Visuales y Branding">Sistemas Visuales y Branding</option>
          <option value="Auditoría y Estrategia Digital">Auditoría y Estrategia Digital</option>
          <option value="Sitio Web / App Web a medida (Enfoque en Marketing y Ventas)" @selected(request('service') === 'web_app')>Sitio Web / App Web a medida (Enfoque en Marketing y Ventas)</option>
      </select>
      </div>
      <div>
        <label for="budget_range" class="block text-[11px] font-mono uppercase tracking-wider text-[#BFC0C0] mb-1.5">Presupuesto estimado (USD)</label>
        <select class="w-full bg-[#1C1C1E] border border-[#6E6E73] text-[#F0F1F2] text-base sm:text-sm px-4 py-3 rounded-lg" id="budget_range" name="budget_range" required>
          <option value="$500 - $1,000">Presupuesto: $500 – $1,000 USD</option>
          <option value="$1,000 - $3,000">Presupuesto: $1,000 – $3,000 USD</option>
          <option value="$3,000+">Presupuesto: $3,000+ USD (Enterprise)</option>
      </select>
        <p class="mt-1.5 text-xs text-[#BFC0C0]">Monto aproximado que tienes disponible para invertir en este proyecto.</p>
      </div>
      <div>
        <label for="message" class="block text-[11px] font-mono uppercase tracking-wider text-[#BFC0C0] mb-1.5">Requerimiento</label>
        <textarea class="w-full bg-[#1C1C1E] border border-[#6E6E73] text-[#F0F1F2] text-base sm:text-sm px-4 py-3 rounded-lg" id="message" name="message" rows="4" placeholder="Describe tu requerimiento (mínimo 15 caracteres)" required minlength="15" maxlength="600">{{ request()->filled('proyecto') ? 'Quiero un sistema similar al de '.\Illuminate\Support\Str::limit((string) request('proyecto'), 100) : '' }}</textarea>
      </div>
      <button id="btnMail" class="hidden md:block w-full bg-[#5A738E] rounded-lg p-3 font-bold">Enviar cotización por correo</button>
      <div class="grid grid-cols-1 gap-3 md:hidden"><button id="btnWa" class="w-full bg-[#25D366] text-black rounded-lg p-3 font-bold">Enviar solicitud por WhatsApp</button></div>
      <p id="chatMsg" role="alert" class="text-sm text-red-400"></p>
    </form>
  </div>
</main>
<div id="chatOk" style="display:none" class="fixed inset-0 z-[100] items-center justify-center bg-black/75 p-4">
  <div class="max-w-md text-center bg-[#1C1C1E] text-[#F0F1F2] border border-[#6E6E73] rounded-xl p-6 space-y-4">
    <p class="text-4xl text-[#5A738E]">✓</p><p id="chatOkText"></p>
    <a href="{{ route('vant.home') }}" class="block bg-[#5A738E] rounded-lg p-3 font-bold">Aceptar y volver al inicio</a>
  </div>
</div>
<script>
(() => {
  const f = document.getElementById('chatQuoteForm'), msg = document.getElementById('chatMsg'), no = document.getElementById('gateNo');
  if (no) no.onclick = () => { f.classList.remove('hidden'); requestAnimationFrame(() => f.classList.remove('opacity-0')); document.getElementById('gate').remove(); };
  f.onsubmit = async e => {
    e.preventDefault(); msg.textContent = '';
    const d = Object.fromEntries(new FormData(f));
    // Manda el botón pulsado (o el visible), no el ancho de pantalla.
    if (e.submitter?.id === 'btnWa' || document.getElementById('btnMail').offsetParent === null) {
      const texto = `*¡SOLICITUD PERSONALIZADA VANT!*\n\n👤 *Cliente / Marca:* ${d.client_name}\n📧 *Correo:* ${d.client_email}\n📁 *Tipo de Proyecto:* ${d.project_type}\n💰 *Presupuesto Estimado:* ${d.budget_range}\n📝 *Requerimiento:* ${d.message}`;
      location.href = 'https://api.whatsapp.com/send?phone=584120770039&text=' + encodeURIComponent(texto);
      return;
    }
    const btn = document.getElementById('btnMail'); btn.disabled = true; btn.textContent = 'Enviando...';
    try {
      const r = await fetch(@json(route('vant.dispatch.lead', [], false)), {method: 'POST',
        headers: {'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': d._token},
        body: JSON.stringify({...d, dispatch_channel: 'smtp'})});
      const res = await r.json();
      if (!r.ok) throw new Error(r.status === 422 ? Object.values(res.errors)[0][0] : (res.status === 'error' ? res.message : 'No se pudo enviar. Intenta de nuevo.'));
      f.reset(); document.getElementById('chatOkText').textContent = res.message;
      document.getElementById('chatOk').style.display = 'flex';
    } catch (err) { msg.textContent = err.message; }
    btn.disabled = false; btn.textContent = 'Enviar cotización por correo';
  };
})();
</script>
</body>
</html>
