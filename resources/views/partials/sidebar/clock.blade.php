@php
    $hour = (int) $now->format('G');
    $greeting = match (true) {
        $hour < 5 => 'سهرانين',
        $hour < 12 => 'صباح الخير',
        $hour < 17 => 'نهارك سعيد',
        default => 'مساء الخير',
    };
    $firstName = auth()->user() ? explode(' ', trim(auth()->user()->name))[0] : '';
@endphp

<article class="clock-card">
    <span class="clock-hello">{{ $greeting }}{{ $firstName ? ' يا '.$firstName : '' }}</span>
    <div class="clock-time">
        <span data-clock>{{ ar_num($now->format('g:i')) }}</span>
        <span class="clock-suffix" data-clock-suffix>{{ $now->format('A') === 'AM' ? 'ص' : 'م' }}</span>
    </div>
    <span class="clock-date">{{ ar_day($today) }}</span>
    <span class="clock-rule"></span>
</article>
