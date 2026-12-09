<section class="stats" aria-label="إحصائيات اليوم">
    <article class="card stat-card">
        <div class="stat-main">
            <span class="stat-label">{{ $isToday ? 'سكور النهارده' : 'سكور اليوم ده' }}</span>
            <span class="stat-value">{{ ar_num($score) }} <span class="stat-of">من ١٠٠</span></span>
            <span class="stat-hint">بداية اليوم {{ ar_num($checklistDone) }}/{{ ar_num($checklist->count()) }} · الروتين {{ ar_num($routinesDone) }}/{{ ar_num($routines->count()) }}</span>
        </div>
        <div class="ring" style="--p: {{ $score }}">
            <span class="ring-label">{{ ar_num($score) }}٪</span>
        </div>
    </article>

    <article class="card stat-card">
        <div class="stat-main">
            <span class="stat-label">سكور الأسبوع</span>
            <span class="stat-value">{{ ar_num($weekScore) }}٪</span>
            <span class="stat-hint">آخر ٧ أيام</span>
        </div>
        <div class="week-bars" aria-hidden="true">
            @foreach ($weekDays as $day)
                <span class="week-bar {{ $day['is_today'] ? 'is-today' : '' }}"
                      title="{{ $day['letter'] }} — {{ $day['score'] === null ? 'مفيش سجل' : ar_num($day['score']).'٪' }}">
                    <i style="height: {{ $day['score'] === null ? 6 : max(6, (int) round($day['score'] * 0.44)) }}%"></i>
                </span>
            @endforeach
        </div>
    </article>

    <article class="card stat-card">
        <div class="stat-main">
            <span class="stat-label">السلسلة</span>
            <span class="stat-value">{{ ar_num($streak) }} <span class="stat-of">{{ $streak === 1 ? 'يوم' : 'أيام' }}</span></span>
            <span class="stat-hint">{{ $streak > 0 ? 'كمّل، كل يوم ٧٠٪ أو أكتر' : 'محتاج يوم ٧٠٪ تبدأ السلسلة' }}</span>
        </div>
        <div class="streak-tile">
            <x-icon name="flame" :size="20" />
        </div>
    </article>

    <article class="card stat-card stat-card-wide">
        <div class="goal-head">
            <span class="goal-tile"><x-icon name="target" :size="18" /></span>
            <span class="stat-label">تقدّم أهداف {{ $today->translatedFormat('F') }} {{ ar_num($today->year) }}</span>
        </div>
        <div class="goal-bar"><i style="width: {{ $goalPct }}%"></i></div>
        <span class="goal-meta">
            {{ ar_num($goalProgress) }} من {{ ar_num($goalTarget) }} · {{ ar_num($goalPct) }}٪
        </span>
    </article>
</section>
