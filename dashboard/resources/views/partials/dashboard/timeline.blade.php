<section class="section" id="timeline">
    <div class="section-head">
        <h2 class="section-title"><span class="dot"></span>رسمة اليوم</h2>
    </div>

    <article class="card timeline-card">
        <div class="timeline-head">
            <span class="timeline-date">{{ ar_short_day($today) }}</span>
            <span class="timeline-hours">
                من {{ ar_num(config('dashboard.day_start')) }} لـ {{ ar_num(config('dashboard.day_end')) }}
            </span>
        </div>

        <div class="timeline-track">
            @forelse ($blocks as $block)
                <span class="tl-block kind-{{ $block['kind'] }}"
                      style="inset-inline-start: {{ $block['start_pct'] }}%; width: {{ $block['width_pct'] }}%"
                      title="{{ $block['label'] }} — {{ ar_num(intdiv($block['start'], 60)) }}:{{ ar_num(str_pad($block['start'] % 60, 2, '0', STR_PAD_LEFT)) }}">
                </span>
            @empty
                <span class="timeline-empty">لسه محتاج الداتا — مفيش خطة مكتوبة لليوم لسه</span>
            @endforelse

            <span class="tl-marker" style="inset-inline-start: {{ $nowPct }}%" data-marker>
                <span class="tl-marker-dot"></span>
                <span class="tl-marker-label" data-marker-label>دلوقتي {{ ar_time($now) }}</span>
            </span>
        </div>

        <div class="timeline-ticks">
            @foreach (range(1, 23, 2) as $hour)
                <span>{{ ar_num(str_pad($hour, 2, '0', STR_PAD_LEFT)) }}:٠٠</span>
            @endforeach
        </div>

        <div class="timeline-legend">
            @foreach ($blockKinds as $kind => $meta)
                <span class="legend-item"><i style="background: {{ $meta['color'] }}"></i>{{ $meta['label'] }}</span>
            @endforeach
        </div>
    </article>
</section>
