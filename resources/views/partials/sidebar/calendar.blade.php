<article class="card cal-card" id="calendar">
    <div class="cal-head">
        <span class="cal-month">{{ $calendar['label'] }}</span>
        <span class="cal-navs">
            <a class="cal-nav" href="?month={{ $calendar['prev'] }}" title="{{ $calendar['prev_label'] }}" aria-label="الشهر السابق">
                <x-icon name="chevron-right" :size="14" />
            </a>
            <a class="cal-nav" href="?month={{ $calendar['next'] }}" title="{{ $calendar['next_label'] }}" aria-label="الشهر الجاي">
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

        @foreach ($calendar['days'] as $day)
            <span class="cal-day {{ $day['is_today'] ? 'is-today' : '' }} {{ $day['is_past'] ? 'is-past' : '' }}"
                  title="{{ ar_num($day['day']) }} — {{ ar_num($day['tasks']) }} تاسك">
                <span class="cal-num">{{ ar_num($day['day']) }}</span>
                @if ($day['tasks'] > 0 || $day['blocks'] > 0)
                    <span class="cal-dot {{ $day['tasks'] > 0 && $day['done'] === $day['tasks'] ? 'is-full' : '' }}"></span>
                @endif
            </span>
        @endforeach
    </div>

    <div class="cal-legend">
        <span class="cal-legend-dot"></span>
        النهارده — {{ ar_short_day($today) }}
    </div>
</article>
