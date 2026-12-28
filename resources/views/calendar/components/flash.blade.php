@foreach([
    'success' => 'bg-emerald-100 border-transparent text-emerald-800 dark:bg-emerald-950/80 dark:border-emerald-500/60 dark:text-emerald-200',
    'error' => 'bg-red-100 border-transparent text-red-800 dark:bg-red-950/80 dark:border-red-500/60 dark:text-red-200',
    'warning' => 'bg-amber-100 border-transparent text-amber-800 dark:bg-amber-950/80 dark:border-amber-500/60 dark:text-amber-200',
    'info' => 'bg-[#F0F1F2] dark:bg-[#1C1C1E] border-[#5A738E]/60 text-[#1C1C1E] dark:text-[#F0F1F2]',
] as $key => $classes)
    @if(session($key))
        <div role="{{ $key === 'error' ? 'alert' : 'status' }}" class="flex justify-between items-start gap-3 border {{ $classes }} px-4 py-3 rounded-xl mb-6 text-sm">
            <span>{{ session($key) }}</span>
            <button type="button" aria-label="Cerrar" onclick="this.parentElement.remove();" class="font-medium"><svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </div>
    @endif
@endforeach

@if($errors->any())
    <div role="alert" class="border bg-red-100 border-transparent text-red-800 dark:bg-red-950/80 dark:border-red-500/60 dark:text-red-200 px-4 py-3 rounded-xl mb-6 text-sm">
        @foreach($errors->all() as $message)
            <p>{{ $message }}</p>
        @endforeach
    </div>
@endif
