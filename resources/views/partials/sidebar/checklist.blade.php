@php
    $dayKey = $day->toDateString();
    $nextTask = $tasks->first(fn ($task) => ! $task->is_done);
@endphp

<article class="card check-card">
    <header class="check-head">
        <span class="check-title">بداية اليوم</span>
        <span class="check-sun"><x-icon name="sun" :size="16" /></span>
    </header>

    <div class="next-row">
        <span class="next-icon"><x-icon name="arrow-start" :size="16" /></span>
        <span class="next-text">
            <small>{{ $isToday ? 'اللي عليك دلوقتي' : 'أول تاسك' }}</small>
            @if ($nextTask)
                <b>{{ $nextTask->title }}</b>
                @if ($nextTask->due_time)
                    <em>الساعة {{ ar_num(substr($nextTask->due_time, 0, 5)) }}</em>
                @endif
            @else
                <b>{{ $tasksTotal > 0 ? 'خلصت كل التاسكات 🎉' : 'مفيش تاسكات لسه' }}</b>
            @endif
        </span>
    </div>

    <ul class="check-list">
        @forelse ($checklist as $item)
            <li class="check-item">
                <form method="POST" action="{{ route('checklist.toggle', $item) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="check-row {{ $item->is_done ? 'is-done' : '' }}" aria-pressed="{{ $item->is_done ? 'true' : 'false' }}">
                        <span class="check-dot"></span>
                        <span class="check-label">{{ $item->label }}</span>
                    </button>
                </form>
                <form method="POST" action="{{ route('checklist.destroy', $item) }}" class="row-action">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="x-btn" aria-label="شيل البند">×</button>
                </form>
            </li>
        @empty
            <li class="mini-empty">مفيش بنود — أضف أول بند أو دوس «إبدأ يومي».</li>
        @endforelse
    </ul>

    <form class="check-add" method="POST" action="{{ route('checklist.store') }}">
        @csrf
        <input type="hidden" name="day" value="{{ $dayKey }}">
        <input class="input input-sm" type="text" name="label" placeholder="بند جديد" maxlength="80" required aria-label="بند جديد">
        <button class="btn btn-ghost btn-sm" type="submit">أضف</button>
    </form>

    <a class="btn btn-ghost btn-block share-btn"
       href="https://wa.me/?text={{ rawurlencode('سكور '.($isToday ? 'النهارده ' : '').ar_num($score).' من ١٠٠ — '.ar_short_day($day).' · يومي') }}"
       target="_blank" rel="noopener noreferrer">
        <x-icon name="share" :size="15" />
        شارك سكورك
    </a>
</article>
