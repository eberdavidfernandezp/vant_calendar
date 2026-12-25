@inject('geo', 'App\Services\GeoPricingService')
@php
$paises = config('countries');
$detectedCountry = $geo->isoCode();
if (!isset($paises[$detectedCountry])) $detectedCountry = 'INTL';
$c = 'w-full bg-[#2C2C2E] border border-[#6E6E73]/40 rounded p-2 text-[#F0F1F2]';
@endphp
<div id="planModal" style="display:none" class="fixed inset-0 z-[100] items-center justify-center bg-black/75 backdrop-blur-sm p-4">
<form id="planForm" novalidate class="w-full max-w-lg max-h-full overflow-y-auto bg-[#1C1C1E] text-[#F0F1F2] border border-[#6E6E73] rounded-xl p-5 space-y-3 text-sm">
  @csrf
  <div class="flex justify-between"><b>SOLICITAR PLAN</b><button type="button" data-close>ESC ✕</button></div>
  <select name="plan_selected" class="{{ $c }}"><option value="START">PLAN START · {{ $geo->format(config('vant_plans.START.current_usd')) }}/mes</option><option value="PRO">PLAN PRO · {{ $geo->format(config('vant_plans.PRO.current_usd')) }}/mes</option><option value="PREMIUM">PLAN PREMIUM · {{ $geo->format(config('vant_plans.PREMIUM.current_usd')) }}/mes</option></select>
  <input type="hidden" name="client_type" value="persona">
  <div class="grid grid-cols-2 gap-1 bg-[#2C2C2E] rounded p-1">
    <button type="button" data-type="persona" class="rounded p-2 bg-[#5A738E]">Persona</button>
    <button type="button" data-type="empresa" class="rounded p-2">Empresa</button>
  </div>
  <div><input class="{{ $c }}" name="full_name" placeholder="Nombre y apellido / contacto" maxlength="80"></div>
  <div><input class="{{ $c }}" name="email" type="email" placeholder="correo@ejemplo.com" maxlength="120"></div>
  <div>
    <div class="flex gap-2">
      <select name="phone_dial_code" aria-label="Código de país" class="{{ $c }} !w-36 shrink-0">
        @foreach ($paises as $iso => $pais)
          <option value="{{ $pais['dial'] }}" data-iso="{{ $iso }}" data-ph="{{ $pais['ph'] }}" data-max="{{ $pais['max'] }}" data-tax="{{ $pais['tax'] }}" data-tax-ph="{{ $pais['taxPh'] }}" @selected($iso === $detectedCountry)>{{ $pais['flag'] }} {{ $iso }} {{ $pais['dial'] }}</option>
        @endforeach
      </select>
      <input type="hidden" name="country_code">
      <input class="{{ $c }} flex-1 min-w-0" name="phone_number" type="tel" inputmode="numeric">
    </div>
  </div>
  <div id="companyFields" style="display:grid;grid-template-rows:0fr;transition:grid-template-rows .3s">
    <fieldset disabled class="space-y-3 overflow-hidden min-h-0">
      <div><input class="{{ $c }}" name="company_name" placeholder="Empresa / marca" maxlength="100"></div>
      <div><label for="taxId" id="taxLabel" class="block mb-1"></label><input id="taxId" class="{{ $c }}" name="tax_id" maxlength="60"><input type="hidden" name="tax_id_type"></div>
    </fieldset>
  </div>
  <div><textarea class="{{ $c }}" name="project_goal" rows="3" maxlength="400" placeholder="¿Qué deseas lograr? (mínimo 15 caracteres)"></textarea><small id="goalCount">0/400</small></div>
  <label class="block"><span class="block mb-1">Método de pago preferido</span><select name="payment_method" class="{{ $c }}">@foreach ($geo->methods() as $id => [$titulo])<option value="{{ $id }}">{{ $titulo }}</option>@endforeach</select></label>
  <p class="text-xs text-[#BFC0C0]">No se realizará ningún cobro en este paso. Solo seleccionas tu método preferido para que nuestro equipo te envíe el enlace o los datos de pago al confirmar tu solicitud.</p>
  <p class="text-xs text-[#BFC0C0]">Precios en {{ $geo->region()['cur'] }} ({{ $geo->region()['flag'] }} {{ $geo->region()['name'] }}). El total puede variar por impuestos ({{ $geo->region()['tax'] }}).</p>
  <p id="planMsg" class="text-red-400" role="alert"></p>
  <button id="planSend" class="w-full bg-[#5A738E] rounded p-3 font-bold disabled:opacity-40">Enviar solicitud</button>
</form>
</div>
<div id="vantSuccessCommandPalette" style="display:none" class="fixed inset-0 z-[110] items-center justify-center bg-black/75 backdrop-blur-sm p-4">
  <div class="max-w-md text-center bg-[#1C1C1E] text-[#F0F1F2] border border-[#6E6E73] rounded-xl p-6 space-y-3">
    <div class="text-5xl text-[#5A738E]">✓</div>
    <h3 class="font-bold">SOLICITUD ENVIADA EXITOSAMENTE</h3>
    <p class="inline-block bg-[#2C2C2E] rounded px-3 py-1">Código: <span id="okCode"></span></p>
    <p id="okMsg" class="text-[#BFC0C0]"></p>
    <button id="okBtn" type="button" class="w-full bg-[#5A738E] rounded p-3 font-bold">Aceptar y volver al inicio</button>
  </div>
</div>
<script>
(() => {
  const init = () => {
    const $ = id => document.getElementById(id), m = $('planModal'), f = $('planForm'), send = $('planSend'), msg = $('planMsg');
    const el = n => f.elements[n];
    const show = (box, on) => box.style.display = on ? 'flex' : 'none';
    const type = v => {
      el('client_type').value = v;
      f.querySelectorAll('[data-type]').forEach(b => b.classList.toggle('bg-[#5A738E]', b.dataset.type === v));
      $('companyFields').style.gridTemplateRows = v === 'empresa' ? '1fr' : '0fr';
      $('companyFields').firstElementChild.disabled = v !== 'empresa';
    };
    const country = () => {
      const o = el('phone_dial_code').selectedOptions[0];
      el('phone_number').placeholder = o.dataset.ph; el('phone_number').maxLength = +o.dataset.max + 1;
      el('country_code').value = o.dataset.iso; el('tax_id_type').value = o.dataset.tax;
      $('taxLabel').textContent = o.dataset.tax; el('tax_id').placeholder = o.dataset.taxPh;
    };
    const clear = () => { msg.textContent = ''; f.querySelectorAll('.err').forEach(e => e.remove()); };
    const open = plan => { clear(); el('plan_selected').value = plan; show(m, true); };
    f.querySelectorAll('[data-type]').forEach(b => b.onclick = () => type(b.dataset.type));
    el('phone_dial_code').onchange = country; country();
    el('phone_number').oninput = e => e.target.value = e.target.value.replace(/\D/g, '');
    el('project_goal').oninput = e => $('goalCount').textContent = e.target.value.length + '/400';
    f.querySelector('[data-close]').onclick = () => show(m, false);
    addEventListener('keydown', e => e.key === 'Escape' && show(m, false));
    document.querySelectorAll('[data-open-plan]').forEach(b => b.addEventListener('click', e => { e.preventDefault(); open(b.dataset.openPlan); }));
    document.querySelectorAll('.plan-card').forEach(card => {
      const id = card.dataset.plan.toUpperCase(), b = document.createElement('button'), a = document.createElement('a');
      b.type = 'button'; b.textContent = 'Elegir plan'; b.className = 'mt-4 w-full rounded-full bg-black text-white py-3 font-bold';
      b.onclick = e => { e.stopPropagation(); open(id); };
      a.href = @json(url('planes')) + '/' + id.toLowerCase(); a.textContent = 'Ver detalles'; a.className = 'block mt-2 text-center underline';
      a.onclick = e => e.stopPropagation();
      card.append(b, a);
    });
    f.onsubmit = async e => {
      e.preventDefault(); clear(); send.disabled = true; send.textContent = 'Enviando solicitud...';
      try {
        const r = await fetch(@json(route('vant.service_request.store', [], false)), {method: 'POST', body: new FormData(f),
          headers: {Accept: 'application/json', 'X-CSRF-TOKEN': el('_token').value}});
        if (r.status === 419) throw new Error('La sesión expiró. Recarga la página.');
        const d = await r.json();
        if (r.status === 422) {
          Object.entries(d.errors).forEach(([k, v]) => {
            const p = document.createElement('p'); p.className = 'err text-red-400 text-xs'; p.textContent = v[0];
            el(k)?.closest('div').append(p);
          });
          throw new Error('Revisa los campos marcados.');
        }
        if (!r.ok) throw new Error('No se pudo enviar. Intenta de nuevo.');
        show(m, false); $('okCode').textContent = d.reference_code; $('okMsg').textContent = d.message;
        show($('vantSuccessCommandPalette'), true);
      } catch (err) { msg.textContent = err.message; }
      send.disabled = false; send.textContent = 'Enviar solicitud';
    };
    const plan = new URLSearchParams(location.search).get('plan');
    if (['START', 'PRO', 'PREMIUM'].includes(plan)) open(plan);
    if (@json(session('pago_ok', false))) {
      $('okCode').textContent = @json(session('pago_ok')); $('okMsg').textContent = 'Recibimos tu pago. Al confirmarse te enviaremos el correo.';
      show($('vantSuccessCommandPalette'), true);
    }
    $('okBtn').onclick = () => {
      f.reset(); type('persona'); country(); $('goalCount').textContent = '0/400';
      show($('vantSuccessCommandPalette'), false); location.href = @json(route('vant.home'));
    };
  };
  document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', init) : init();
})();
</script>
