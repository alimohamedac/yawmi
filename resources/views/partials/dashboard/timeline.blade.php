@php
    $hm = fn (int $minutes) => ar_num(str_pad(intdiv($minutes, 60) % 24, 2, '0', STR_PAD_LEFT).':'.str_pad($minutes % 60, 2, '0', STR_PAD_LEFT));
@endphp

<section class="section" id="timeline">
    <div class="section-head">
        <h2 class="section-title"><span class="dot"></span>رسمة اليوم</h2>
    </div>

    <article class="card timeline-card">
        <div class="timeline-head">
            <span class="timeline-date">{{ ar_short_day($day) }}</span>
            <span class="timeline-hours">٢٤ ساعة · من ١٢ بالليل لـ ١٢ بالليل</span>
        </div>

        <div class="timeline-scroll">
            <div class="timeline-inner">
                <div class="timeline-track">
                    @forelse ($blocks as $block)
                        <span class="tl-block kind-{{ $block['kind'] }}"
                              style="inset-inline-start: {{ $block['start_pct'] }}%; width: {{ $block['width_pct'] }}%"
                              title="{{ $block['label'] }} — {{ $hm($block['start']) }} لـ {{ $hm($block['end']) }}">
                            <span class="tl-block-label">{{ $block['label'] }}</span>
                        </span>
                    @empty
                        <span class="timeline-empty">مفيش خطة لليوم ده لسه — دوس «{{ $isToday ? 'إبدأ يومي' : 'جهّز اليوم ده' }}» أو أضف بلوك تحت</span>
                    @endforelse

                    @if ($isToday)
                        <span class="tl-marker" style="inset-inline-start: {{ $nowPct }}%" data-marker>
                            <span class="tl-marker-dot"></span>
                            <span class="tl-marker-label" data-marker-label>دلوقتي {{ ar_time($now) }}</span>
                        </span>
                    @endif
                </div>

                <div class="timeline-ticks" aria-hidden="true">
                    @foreach (range(0, 24, 3) as $hour)
                        <span style="inset-inline-start: {{ round($hour / 24 * 100, 3) }}%">{{ ar_num(str_pad($hour % 24, 2, '0', STR_PAD_LEFT)) }}</span>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="timeline-legend">
            @foreach ($blockKinds as $kind => $meta)
                <span class="legend-item"><i class="kind-{{ $kind }}"></i>{{ $meta['label'] }}</span>
            @endforeach
        </div>

        <details class="inline-details timeline-edit" @if ($errors->has('label') || $errors->has('end') || $errors->has('start')) open @endif>
            <summary>عدّل الرسمة ({{ ar_num($blocks->count()) }} بلوك)</summary>

            @if ($blocks->isNotEmpty())
                <ul class="block-list">
                    @foreach ($blocks as $block)
                        <li>
                            <i class="legend-swatch kind-{{ $block['kind'] }}"></i>
                            <span class="block-time">{{ $hm($block['start']) }} – {{ $hm($block['end']) }}</span>
                            <span class="block-label">{{ $block['label'] }}</span>
                            <form method="POST" action="{{ route('blocks.destroy', $block['id']) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="x-btn" aria-label="شيل البلوك">×</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @endif

            <form class="block-form" method="POST" action="{{ route('blocks.store') }}">
                @csrf
                <input type="hidden" name="day" value="{{ $day->toDateString() }}">
                <input class="input input-sm" type="text" name="label" placeholder="اسم البلوك" maxlength="60" required value="{{ old('label') }}">
                <select class="input input-sm" name="kind" aria-label="النوع">
                    @foreach ($blockKinds as $kind => $meta)
                        <option value="{{ $kind }}" @selected(old('kind') === $kind)>{{ $meta['label'] }}</option>
                    @endforeach
                </select>
                <label class="mini-field">من <input class="input input-sm" type="time" name="start" required value="{{ old('start', '09:00') }}"></label>
                <label class="mini-field">لـ <input class="input input-sm" type="time" name="end" required value="{{ old('end', '10:00') }}"></label>
                <button class="btn btn-ghost btn-sm" type="submit">أضف</button>
            </form>
        </details>
    </article>
</section>
