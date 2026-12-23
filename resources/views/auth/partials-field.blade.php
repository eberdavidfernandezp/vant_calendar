<div class="mb-4">
  <label for="{{ $name }}" class="block text-[11px] font-mono uppercase tracking-wider text-[#6E6E73] mb-1.5">{{ $label }}</label>
  <div class="relative">
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $type === 'password' ? '' : old($name) }}" required autocomplete="{{ $auto }}" class="w-full bg-[#F0F1F2]/60 border border-[#BFC0C0] rounded-lg px-4 py-3 text-sm placeholder-[#6E6E73] focus:bg-white focus:border-[#5A738E] focus:ring-2 focus:ring-[#5A738E]/20 focus:outline-none transition {{ $type === 'password' ? 'pr-12' : '' }}">
    @if ($type === 'password')<button type="button" data-eye aria-label="Mostrar u ocultar contraseña" class="absolute right-3 top-2.5">👁</button>@endif
  </div>
  @error($name)<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
</div>
