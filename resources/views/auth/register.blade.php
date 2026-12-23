<x-guest-layout>
  <form method="POST" action="{{ route('register') }}">
    @csrf
    @include('auth.partials-field', ['name' => 'name', 'label' => 'Nombre completo', 'type' => 'text', 'auto' => 'name'])
    @include('auth.partials-field', ['name' => 'email', 'label' => 'Correo electrónico', 'type' => 'email', 'auto' => 'username'])
    @include('auth.partials-field', ['name' => 'password', 'label' => 'Contraseña', 'type' => 'password', 'auto' => 'new-password'])
    @include('auth.partials-field', ['name' => 'password_confirmation', 'label' => 'Confirmar contraseña', 'type' => 'password', 'auto' => 'new-password'])
    <button class="w-full bg-[#1C1C1E] hover:bg-[#5A738E] text-[#F0F1F2] font-bold uppercase tracking-widest text-xs py-3.5 rounded-lg transition-all duration-300 shadow-sm">Crear usuario</button>
  </form>
  <p class="text-center text-sm mt-5"><a href="{{ route('login') }}" class="hover:text-[#5A738E]">¿Ya tienes cuenta? Iniciar sesión →</a></p>
</x-guest-layout>
