<x-guest-layout>
  <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-xs font-mono uppercase tracking-widest text-[#6E6E73] hover:text-[#1C1C1E] mb-5">← Volver al inicio de sesión</a>
  <p class="text-sm text-[#6E6E73] mb-4">Escribe tu correo y te enviaremos un enlace para crear una nueva contraseña.</p>
  @if (session('status'))<p class="text-sm text-[#5A738E] mb-4">Te enviamos el enlace. Revisa tu correo.</p>@endif
  <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
    @csrf
    <div><label for="email" class="block text-[11px] font-mono uppercase tracking-wider text-[#6E6E73] mb-1.5">Correo electrónico</label><input id="email" type="email" name="email" value="{{ old('email') }}" required class="w-full bg-[#F0F1F2]/60 border border-[#BFC0C0] rounded-lg px-4 py-3 text-sm focus:bg-white focus:border-[#5A738E] focus:outline-none">@error('email')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror</div>
    <button class="w-full bg-[#1C1C1E] hover:bg-[#5A738E] text-[#F0F1F2] font-bold uppercase tracking-widest text-xs py-3.5 rounded-lg">Enviar enlace</button>
  </form>
</x-guest-layout>
