<article class="card cal-card" id="calendar">
    <div class="cal-head">
        <span class="cal-month">{{ $calendar['label'] }}</span>
        <span class="cal-navs">
            <a class="cal-nav" href="{{ route('dashboard', ['month' => $calendar['prev']] + \App\Support\Day::query($day)) }}" title="{{ $calendar['prev_label'] }}" aria-label="الشهر اللي فات">
                <x-icon name="chevron-right" :size="14" />
            </a>
            <a class="cal-nav" href="{{ route('dashboard', ['month' => $calendar['next']] + \App\Support\Day::query($day)) }}" title="{{ $calendar['next_label'] }}" aria-label="الشهر الجاي">
                <x-icon name="chevron-left" :size="14" />
            </a>
        </span>
    </div>

    <div class="cal-grid cal-weekdays">
        @foreach ($calendar['weekdays'] as $letter)
            <span class="cal-weekday">{{ $letter }}</span>
        @endforeach
    </div>

    <div class="cal-grid cal-days">
        @for ($i = 0; $i < $calendar['offset']; $i++)
            <span class="cal-day is-blank"></span>
        @endfor

        @foreach ($calendar['days'] as $calDay)
            <a class="cal-day {{ $calDay['is_today'] ? 'is-today' : '' }} {{ $calDay['is_selected'] ?? false ? 'is-selected' : '' }} {{ $calDay['is_past'] ? 'is-past' : '' }}"
               href="{{ route('dashboard', $calDay['is_today'] ? [] : ['day' => $calDay['key']]) }}"
               title="{{ ar_num($calDay['day']) }} — {{ $calDay['tasks'] > 0 ? ar_num($calDay['done']).' من '.ar_num($calDay['tasks']).' تاسك' : 'مفيش تاسكات' }}">
                <span class="cal-num">{{ ar_num($calDay['day']) }}</span>
                @if ($calDay['tasks'] > 0 || $calDay['blocks'] > 0)
                    <span class="cal-dot {{ $calDay['tasks'] > 0 && $calDay['done'] === $calDay['tasks'] ? 'is-full' : '' }}"></span>
                @endif
            </a>
        @endforeach
    </div>

    <div class="cal-legend">
        <span class="cal-legend-dot"></span> النهارده
        <span class="cal-legend-dot is-full"></span> خلص كله
        <span class="cal-legend-dot is-some"></span> فيه تاسكات
    </div>
</article>
