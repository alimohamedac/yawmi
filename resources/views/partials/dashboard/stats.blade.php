<section class="stats" aria-label="إحصائيات اليوم">
    <article class="card stat-card">
        <div class="stat-main">
            <span class="stat-label">{{ $isToday ? 'سكور النهارده' : 'سكور اليوم ده' }}</span>
            <span class="stat-value">{{ ar_num($score) }} <span class="stat-of">من ١٠٠</span></span>
            <span class="stat-hint">بداية اليوم {{ ar_num($checklistDone) }}/{{ ar_num($checklist->count()) }}</span>
        </div>
        <div class="ring" style="--p: {{ $score }}">
            <span class="ring-label">{{ ar_num($score) }}٪</span>
        </div>
    </article>
</section>
