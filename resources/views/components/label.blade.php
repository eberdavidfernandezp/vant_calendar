@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-[11px] font-mono uppercase tracking-wider text-[#6E6E73] mb-1.5']) }}>
    {{ $value ?? $slot }}
</label>