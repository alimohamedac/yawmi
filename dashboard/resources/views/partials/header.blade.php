@php
    $nav = [
        ['مساحتي', '#top'],
        ['الأهداف', '#cat-goals'],
        ['الشهر', '#cat-month'],
        ['الصحة', '#cat-health'],
        ['التطوير', '#cat-growth'],
        ['الشغل', '#cat-work'],
        ['الفلوس', '#cat-money'],
        ['السجل', '#cat-log'],
    ];
    $weekOfMonth = (int) ceil($today->day / 7);
@endphp

<header class="topbar">
    <div class="topbar-main">
        <a class="brand" href="#top">
            <span class="brand-avatar">{{ $brand['initial'] }}</span>
            <span class="brand-text">
                <span class="brand-name">{{ $brand['name'] }}</span>
                <span class="brand-latin">{{ $brand['latin'] }}</span>
            </span>
        </a>

        <nav class="nav" aria-label="أقسام اللوحة">
            @foreach ($nav as $i => [$label, $href])
                <a class="nav-item {{ $i === 0 ? 'is-active' : '' }}" href="{{ $href }}">{{ $label }}</a>
            @endforeach
        </nav>

        <div class="date-chip">
            <span class="date-chip-text">
                <b>{{ ar_day($today) }}</b>
                <small>{{ ar_time($now) }}</small>
            </span>
            <span class="date-chip-icon"><x-icon name="clock" :size="18" /></span>
        </div>
    </div>

    <div class="topbar-sub">
        <span class="topbar-sub-text">
            {{ ar_short_day($today) }} · اليوم يبدأ {{ ar_num(config('dashboard.day_start')) }}
        </span>
        <a class="week-chip" href="?month={{ $today->format('Y-m') }}">
            الأسبوع {{ ar_num($weekOfMonth) }} من {{ $today->translatedFormat('F') }}
        </a>
    </div>
</header>
