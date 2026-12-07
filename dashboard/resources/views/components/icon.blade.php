@props(['name' => 'dot', 'size' => 18, 'stroke' => 1.6])
<svg class="icon" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none"
     stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round"
     aria-hidden="true" focusable="false">
    @switch($name)
        @case('home')
            <path d="M4 10.7 12 4l8 6.7V19a1.4 1.4 0 0 1-1.4 1.4H5.4A1.4 1.4 0 0 1 4 19z"/>
            <path d="M9.6 20.4v-5.6h4.8v5.6"/>
            @break
        @case('target')
            <circle cx="12" cy="12" r="8"/>
            <circle cx="12" cy="12" r="4.2"/>
            <circle cx="12" cy="12" r="1" fill="currentColor" stroke="none"/>
            @break
        @case('calendar')
            <rect x="3.8" y="5.4" width="16.4" height="14.8" rx="2.6"/>
            <path d="M8 3.4v4M16 3.4v4M3.8 10h16.4"/>
            @break
        @case('heart')
            <path d="M12 20.2s-7.4-4.5-7.4-9.4A4.2 4.2 0 0 1 12 8.2a4.2 4.2 0 0 1 7.4 2.6c0 4.9-7.4 9.4-7.4 9.4z"/>
            @break
        @case('book')
            <path d="M6 4.2h10.2a2.2 2.2 0 0 1 2.2 2.2v13.4H8.2A2.2 2.2 0 0 1 6 17.6z"/>
            <path d="M6 8.2h12.4"/>
            @break
        @case('briefcase')
            <rect x="3.4" y="7.6" width="17.2" height="12" rx="2.6"/>
            <path d="M9 7.6V6.2a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v1.4M3.4 12.6h17.2"/>
            @break
        @case('wallet')
            <rect x="3.4" y="6.4" width="17.2" height="12.6" rx="2.6"/>
            <path d="M15.4 12.7h5.2"/>
            <circle cx="15.6" cy="12.7" r="1.1" fill="currentColor" stroke="none"/>
            @break
        @case('clock')
            <circle cx="12" cy="12" r="8.2"/>
            <path d="M12 7.4V12l3.1 2"/>
            @break
        @case('flame')
            <path d="M12 3.6c3.1 3.4 5.2 5.7 5.2 9.1a5.2 5.2 0 1 1-10.4 0c0-2 .9-3.5 2.2-4.9.6 1.4 1.4 2.3 2.4 2.7-.5-2.4-.3-4.5.6-6.9z"/>
            @break
        @case('pin')
            <path d="M9.2 3.8h5.6l-.9 5 3 3.1v2H7.1v-2l3-3.1z"/>
            <path d="M12 13.9v6.3"/>
            @break
        @case('sun')
            <circle cx="12" cy="12" r="3.7"/>
            <path d="M12 3v2.2M12 18.8V21M3 12h2.2M18.8 12H21M5.6 5.6l1.6 1.6M16.8 16.8l1.6 1.6M18.4 5.6l-1.6 1.6M7.2 16.8l-1.6 1.6"/>
            @break
        @case('play')
            <path d="M8.6 5.6 18.4 12l-9.8 6.4z" fill="currentColor" stroke="none"/>
            @break
        @case('pause')
            <rect x="8" y="5.6" width="3" height="12.8" rx="1.2" fill="currentColor" stroke="none"/>
            <rect x="13" y="5.6" width="3" height="12.8" rx="1.2" fill="currentColor" stroke="none"/>
            @break
        @case('stop')
            <rect x="7.4" y="7.4" width="9.2" height="9.2" rx="2.2"/>
            @break
        @case('mic')
            <rect x="9.2" y="3.2" width="5.6" height="10" rx="2.8"/>
            <path d="M5.8 11.2a6.2 6.2 0 0 0 12.4 0M12 17.4V20.6"/>
            @break
        @case('plus')
            <path d="M12 5.4v13.2M5.4 12h13.2"/>
            @break
        @case('check')
            <path d="M5.2 12.6l4.5 4.5L18.9 7.4"/>
            @break
        @case('dots')
            @foreach ([[8, 8], [16, 8], [8, 16], [16, 16]] as [$cx, $cy])
                <circle cx="{{ $cx }}" cy="{{ $cy }}" r="1.25" fill="currentColor" stroke="none"/>
            @endforeach
            @break
        @case('share')
            <path d="M12 15.4V3.8M8 7.8l4-4 4 4M5.4 14.2v4.4a1.6 1.6 0 0 0 1.6 1.6h10a1.6 1.6 0 0 0 1.6-1.6v-4.4"/>
            @break
        @case('reset')
            <path d="M4.4 12a7.6 7.6 0 1 0 2.7-5.8"/>
            <path d="M4 4.2v4.6h4.6"/>
            @break
        @case('chevron-left')
            <path d="M14.6 6 9 12l5.6 6"/>
            @break
        @case('chevron-right')
            <path d="M9.4 6 15 12l-5.6 6"/>
            @break
        @case('arrow-start')
            <path d="M19 12H5M11 6l-6 6 6 6"/>
            @break
        @case('edit')
            <path d="M15.4 4.6l4 4L9 19H5v-4z"/>
            @break
        @case('sparkle')
            <path d="M12 3.6l1.7 4.7 4.7 1.7-4.7 1.7L12 16.4l-1.7-4.7L5.6 10l4.7-1.7z"/>
            @break
        @default
            <circle cx="12" cy="12" r="3"/>
    @endswitch
</svg>
