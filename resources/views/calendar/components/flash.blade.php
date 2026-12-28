@foreach([
    'success' => 'bg-emerald-950/80 border-emerald-500/60 text-emerald-200',
    'error' => 'bg-red-950/80 border-red-500/60 text-red-200',
    'warning' => 'bg-amber-950/80 border-amber-500/60 text-amber-200',
    'info' => 'bg-[#2C2C2E] border-[#5A738E]/60 text-[#F0F1F2]',
] as $key => $classes)
    @if(session($key))
        <div role="{{ $key === 'error' ? 'alert' : 'status' }}" class="flex justify-between items-start gap-3 border {{ $classes }} px-4 py-3 rounded mb-6 text-sm">
            <span>{{ session($key) }}</span>
            <button type="button" aria-label="Cerrar" onclick="this.parentElement.remove();" class="font-medium">&times;</button>
        </div>
    @endif
@endforeach

@if($errors->any())
    <div role="alert" class="border bg-red-950/80 border-red-500/60 text-red-200 px-4 py-3 rounded mb-6 text-sm">
        @foreach($errors->all() as $message)
            <p>{{ $message }}</p>
        @endforeach
    </div>
@endif
