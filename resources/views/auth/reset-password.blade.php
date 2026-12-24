<x-guest-layout>
  <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-xs font-mono uppercase tracking-widest text-[#6E6E73] hover:text-[#1C1C1E] mb-5">← Volver al login</a>
  <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
    @csrf
    <input type="hidden" name="token" value="{{ $request->route('token') }}">
    @foreach (['email' => ['Correo electrónico', 'email'], 'password' => ['Nueva contraseña', 'password'], 'password_confirmation' => ['Confirmar contraseña', 'password']] as $campo => [$texto, $tipo])
      <div><label for="{{ $campo }}" class="block text-[11px] font-mono uppercase tracking-wider text-[#6E6E73] mb-1.5">{{ $texto }}</label><input id="{{ $campo }}" name="{{ $campo }}" type="{{ $tipo }}" value="{{ $campo === 'email' ? old('email', $request->email) : '' }}" required class="w-full bg-[#F0F1F2]/60 border border-[#BFC0C0] rounded-lg px-4 py-3 text-sm focus:bg-white focus:border-[#5A738E] focus:outline-none">@error($campo)<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror</div>
    @endforeach
    <button class="w-full bg-[#1C1C1E] hover:bg-[#5A738E] text-[#F0F1F2] font-bold uppercase tracking-widest text-xs py-3.5 rounded-lg">Restablecer contraseña</button>
  </form>
</x-guest-layout>
