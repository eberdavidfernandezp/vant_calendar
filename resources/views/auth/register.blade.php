<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-xl font-bold tracking-wide text-[#1C1C1E] uppercase">Crear Usuario</h2>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Nombre completo -->
        <div>
            <label for="name" class="block text-[11px] font-mono uppercase tracking-wider text-[#6E6E73] mb-1.5">
                Nombre completo
            </label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                class="w-full bg-[#F0F1F2]/60 border border-[#BFC0C0] rounded-lg px-4 py-3 text-sm text-[#1C1C1E] placeholder-[#6E6E73] focus:bg-white focus:border-[#5A738E] focus:ring-2 focus:ring-[#5A738E]/20 focus:outline-none transition" />
            @error('name')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Correo electrónico -->
        <div>
            <label for="email" class="block text-[11px] font-mono uppercase tracking-wider text-[#6E6E73] mb-1.5">
                Correo electrónico
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                class="w-full bg-[#F0F1F2]/60 border border-[#BFC0C0] rounded-lg px-4 py-3 text-sm text-[#1C1C1E] placeholder-[#6E6E73] focus:bg-white focus:border-[#5A738E] focus:ring-2 focus:ring-[#5A738E]/20 focus:outline-none transition" />
            @error('email')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Contraseña -->
        <div>
            <label for="password" class="block text-[11px] font-mono uppercase tracking-wider text-[#6E6E73] mb-1.5">
                Contraseña
            </label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                class="w-full bg-[#F0F1F2]/60 border border-[#BFC0C0] rounded-lg px-4 py-3 text-sm text-[#1C1C1E] placeholder-[#6E6E73] focus:bg-white focus:border-[#5A738E] focus:ring-2 focus:ring-[#5A738E]/20 focus:outline-none transition" />
            @error('password')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirmar contraseña -->
        <div>
            <label for="password_confirmation" class="block text-[11px] font-mono uppercase tracking-wider text-[#6E6E73] mb-1.5">
                Confirmar contraseña
            </label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                class="w-full bg-[#F0F1F2]/60 border border-[#BFC0C0] rounded-lg px-4 py-3 text-sm text-[#1C1C1E] placeholder-[#6E6E73] focus:bg-white focus:border-[#5A738E] focus:ring-2 focus:ring-[#5A738E]/20 focus:outline-none transition" />
            @error('password_confirmation')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Código de Administrador -->
        <div>
            <label for="admin_code" class="block text-[11px] font-mono uppercase tracking-wider text-[#6E6E73] mb-1.5">
                Código de Administrador
            </label>
            <div class="relative">
                <input id="admin_code" type="password" name="admin_code" required autocomplete="off"
                    placeholder="Ingresa el código privado de VANT"
                    class="w-full bg-[#F0F1F2]/60 border border-[#BFC0C0] rounded-lg px-4 py-3 pr-12 text-sm text-[#1C1C1E] placeholder-[#6E6E73] focus:bg-white focus:border-[#5A738E] focus:ring-2 focus:ring-[#5A738E]/20 focus:outline-none transition" />
                <button type="button" onclick="toggleAdminCode()" aria-label="Mostrar u ocultar código"
                    class="absolute inset-y-0 right-0 flex items-center px-3 text-[#6E6E73] hover:text-[#1C1C1E] transition">
                    <svg id="adminCodeEye" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </button>
            </div>
            @error('admin_code')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Botón Registrar -->
        <div class="pt-2">
            <button type="submit"
                class="w-full bg-[#1C1C1E] hover:bg-[#5A738E] text-[#F0F1F2] font-bold uppercase tracking-widest text-xs py-3.5 rounded-lg transition-all duration-300 shadow-sm">
                Crear usuario
            </button>
        </div>

        <div class="text-center pt-2">
            <a href="{{ route('login') }}" class="text-xs text-[#6E6E73] hover:text-[#1C1C1E] transition">
                ¿Ya tienes cuenta? <span class="font-semibold text-[#5A738E]">Iniciar sesión →</span>
            </a>
        </div>
    </form>

    <script>
        // Ojo para ver u ocultar las contraseñas.
        ['password', 'password_confirmation'].forEach(id => {
            const i = document.getElementById(id);
            if (!i) return;
            const b = document.createElement('button');
            b.type = 'button'; b.textContent = '👁 Mostrar / ocultar'; b.className = 'mt-1 text-xs text-[#6E6E73]';
            b.onclick = () => i.type = i.type === 'password' ? 'text' : 'password';
            i.after(b);
        });
        function toggleAdminCode() {
            const input = document.getElementById('admin_code');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</x-guest-layout>