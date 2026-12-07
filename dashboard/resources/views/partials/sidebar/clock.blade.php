@php
    $hour = (int) $now->format('G');
    $greeting = match (true) {
        $hour < 12 => 'صباح الخير',
        $hour < 17 => 'نهارك سعيد',
        default => 'مساء الخير',
    };
@endphp

<article class="clock-card">
    <span class="clock-hello">{{ $greeting }} {{ $brand['name'] }}</span>
    <div class="clock-time">
        <span data-clock>{{ ar_num($now->format('g:i')) }}</span>
        <span class="clock-suffix">{{ $now->format('A') === 'AM' ? 'ص' : 'م' }}</span>
    </div>
    <span class="clock-date">{{ ar_day($today) }}</span>
    <span class="clock-rule"></span>
</article>
