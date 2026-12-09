@php
    $activeSlug = request()->route('slug');
    $weekOfMonth = (int) ceil($today->day / 7);
    $user = auth()->user();
@endphp

<header class="topbar">
    <div class="topbar-main">
        <a class="brand" href="{{ route('dashboard') }}" aria-label="يومي — الرئيسية">
            <img class="brand-mark" src="{{ asset('brand/mark.svg') }}" alt="" width="40" height="40">
            <span class="brand-text">
                <span class="brand-name">{{ $brand['name'] }}</span>
                <span class="brand-latin">{{ $brand['latin'] }}</span>
            </span>
        </a>

        <nav class="nav" aria-label="أقسام اللوحة">
            <a class="nav-item {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}">اليوم</a>
            @foreach ($categories as $navCategory)
                @continue($navCategory->slug === 'home')
                <a class="nav-item {{ $activeSlug === $navCategory->slug ? 'is-active' : '' }}"
                   href="{{ route('categories.show', $navCategory->slug) }}">{{ $navCategory->title }}</a>
            @endforeach
        </nav>

        <div class="topbar-end">
            <div class="date-chip">
                <span class="date-chip-text">
                    <b>{{ ar_day($today) }}</b>
                    <small data-header-time>{{ ar_time($now) }}</small>
                </span>
                <span class="date-chip-icon"><x-icon name="clock" :size="18" /></span>
            </div>

            @if ($user)
                <form method="POST" action="{{ route('logout') }}" class="user-chip">
                    @csrf
                    <span class="user-initial" aria-hidden="true">{{ mb_substr($user->name, 0, 1) }}</span>
                    <button type="submit" class="user-logout" title="خروج ({{ $user->email }})">خروج</button>
                </form>
            @endif
        </div>
    </div>

    <div class="topbar-sub">
        <span class="topbar-sub-text">
            {{ ar_short_day($today) }} · اليوم يبدأ {{ ar_num(config('dashboard.day_start')) }}
        </span>
        <span class="week-chip">
            الأسبوع {{ ar_num($weekOfMonth) }} من {{ $today->translatedFormat('F') }}
        </span>
    </div>
</header>
