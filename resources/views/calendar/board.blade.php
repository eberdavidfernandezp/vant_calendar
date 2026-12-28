@extends('layouts.app')

@section('title', 'Tablero - Vant Calendar')

@section('topbar')
    @include('calendar.components.month_nav', ['route' => 'calendar.board'])
@endsection

@section('content')
    @include('calendar.components.flash')

<div class="mb-4">
    <h1 class="text-3xl font-medium">Calendario</h1>
    <p class="mt-1 text-sm text-[#6E6E73] dark:text-[#BFC0C0]">Tus publicaciones del mes en el calendario</p>
</div>

<div class="rounded-2xl border border-[#BFC0C0]/40 dark:border-[#6E6E73]/40 bg-white dark:bg-[#2C2C2E] shadow-sm overflow-hidden w-full">
    <div class="grid grid-cols-7 border-b border-[#BFC0C0]/60 dark:border-[#6E6E73]/30 text-center text-[9px] sm:text-[11px] font-medium text-[#6E6E73] dark:text-[#BFC0C0] py-2.5">
        <div>LUN</div>
        <div>MAR</div>
        <div>MIÉ</div>
        <div>JUE</div>
        <div>VIE</div>
        <div>SÁB</div>
        <div>DOM</div>
    </div>

    <div class="grid grid-cols-7 auto-rows-fr bg-[#6E6E73]/20 gap-[1px]">
        @for ($i = 1; $i < $firstDayOfWeek; $i++)
            <div class="bg-[#F0F1F2] dark:bg-[#1C1C1E]/60 min-h-[85px] sm:min-h-[130px] p-1 sm:p-2 opacity-30"></div>
        @endfor

        @for ($day = 1; $day <= $daysInMonth; $day++)
            @php
                $dayEvents = $eventsByDay[$day] ?? collect();
                $isToday = ($day == date('j') && $month == date('m') && $year == date('Y'));
            @endphp

            <div class="bg-white dark:bg-[#2C2C2E] min-h-[85px] sm:min-h-[130px] p-1 sm:p-2 flex flex-col justify-between transition hover:bg-[#6E6E73]/10 overflow-hidden">
                <div class="flex justify-between items-center mb-1">
                    <span class="text-[11px] sm:text-xs font-medium {{ $isToday ? 'bg-[#5A738E] text-white w-5 h-5 sm:w-6 sm:h-6 flex items-center justify-center rounded-full shadow-sm' : 'text-[#1C1C1E] dark:text-[#F0F1F2]' }}">
                        {{ $day }}
                    </span>
                    @if($dayEvents->count() > 0)
                        <span class="text-[8px] sm:text-[9px] text-[#6E6E73] dark:text-[#BFC0C0] font-light hidden sm:inline">
                            {{ $dayEvents->count() }} {{ $dayEvents->count() == 1 ? 'post' : 'posts' }}
                        </span>
                    @endif
                </div>

                <div class="space-y-1 overflow-y-auto max-h-[60px] sm:max-h-[105px] pr-0.5">
                    @foreach($dayEvents as $event)
                        @php
                            $badgeStyle = 'bg-[#6E6E73]/30 text-[#1C1C1E] dark:text-[#F0F1F2] border border-[#6E6E73]/50';
                            $socialName = '';
                            if ($event->socialMedia) {
                                if ($event->socialMedia->instagram) { $socialName = 'IG'; $badgeStyle = 'bg-[#6E6E73]/20 text-[#1C1C1E] dark:text-[#F0F1F2] border border-[#6E6E73]/50'; }
                                elseif ($event->socialMedia->tiktok) { $socialName = 'TK'; $badgeStyle = 'bg-[#6E6E73]/20 text-[#1C1C1E] dark:text-[#F0F1F2] border border-[#6E6E73]/50'; }
                                elseif ($event->socialMedia->x) { $socialName = 'X'; $badgeStyle = 'bg-[#6E6E73]/20 text-[#1C1C1E] dark:text-[#F0F1F2] border border-[#6E6E73]/50'; }
                                elseif ($event->socialMedia->linkedin) { $socialName = 'IN'; $badgeStyle = 'bg-[#6E6E73]/20 text-[#1C1C1E] dark:text-[#F0F1F2] border border-[#6E6E73]/50'; }
                                elseif ($event->socialMedia->facebook) { $socialName = 'FB'; $badgeStyle = 'bg-[#6E6E73]/20 text-[#1C1C1E] dark:text-[#F0F1F2] border border-[#6E6E73]/50'; }
                            }
                        @endphp

                        <a href="{{ route('calendar.show', $event->id_calendar) }}" class="block {{ $badgeStyle }} px-1 py-0.5 sm:py-1 rounded-xl text-left transition hover:brightness-125 shadow-sm group">
                            <div class="flex items-center justify-between gap-1">
                                <span class="text-[8px] sm:text-[9px] font-medium">
                                    {{ $socialName }}
                                </span>
                                <span class="text-[7px] sm:text-[8px] text-[#6E6E73] dark:text-[#BFC0C0] hidden sm:inline">
                                    {{ $event->date->hour ?? '' }}
                                </span>
                            </div>
                            <p class="text-[9px] sm:text-[10px] text-[#1C1C1E] dark:text-[#F0F1F2] truncate mt-0.5 font-normal">
                                {{ $event->copyRecord->copy ?? 'Sin copy' }}
                            </p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endfor
    </div>
</div>
@endsection