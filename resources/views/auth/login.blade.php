<x-guest-layout>
  @if (session('status'))<p class="mb-4 text-sm text-[#5A738E]">{{ session('status') }}</p>@endif
  <form method="POST" action="{{ route('login') }}">
    @csrf
    @include('auth.partials-field', ['name' => 'email', 'label' => 'Correo electrónico', 'type' => 'email', 'auto' => 'username'])
    @include('auth.partials-field', ['name' => 'password', 'label' => 'Contraseña', 'type' => 'password', 'auto' => 'current-password'])
    <div class="flex justify-between text-xs text-[#6E6E73] mb-5">
      <label class="flex gap-2"><input type="checkbox" name="remember" class="accent-[#5A738E]"> Recordarme</label>
      @if (Route::has('password.request'))<a href="{{ route('password.request') }}" class="hover:underline">¿Olvidaste tu contraseña?</a>@endif
    </div>
    <button class="w-full bg-[#1C1C1E] hover:bg-[#5A738E] text-[#F0F1F2] font-bold uppercase tracking-widest text-xs py-3.5 rounded-lg transition-all duration-300 shadow-sm">Iniciar sesión</button>
  </form>
  <p class="text-center text-sm mt-5"><a href="{{ route('register') }}" class="hover:text-[#5A738E]">¿Nuevo en el equipo? Crear usuario →</a></p>
</x-guest-layout>
