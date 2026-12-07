@props(['scene' => 'sea'])
{{-- رسومات الأقسام SVG مضمّنة: مفيش ملفات صور ولا طلبات شبكة --}}
<svg class="scene" viewBox="0 0 400 170" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">
    @switch($scene)
        @case('sea')
            <defs>
                <linearGradient id="sc-sea-sky" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0" stop-color="#f8d9a4"/><stop offset=".55" stop-color="#cfe0e8"/><stop offset="1" stop-color="#9fc4d8"/>
                </linearGradient>
                <linearGradient id="sc-sea-water" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0" stop-color="#4d86a8"/><stop offset="1" stop-color="#26526e"/>
                </linearGradient>
            </defs>
            <rect width="400" height="170" fill="url(#sc-sea-sky)"/>
            <circle cx="288" cy="62" r="26" fill="#fbe7b8" opacity=".95"/>
            <rect y="86" width="400" height="84" fill="url(#sc-sea-water)"/>
            <path d="M0 96h400M0 112h400M0 130h400" stroke="#e8f2f7" stroke-opacity=".28" stroke-width="2"/>
            <path d="M236 92h130M258 100h96" stroke="#fbe7b8" stroke-opacity=".55" stroke-width="3" stroke-linecap="round"/>
            @break
        @case('mountain')
            <defs>
                <linearGradient id="sc-mtn-sky" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0" stop-color="#bcd6e6"/><stop offset="1" stop-color="#eaf1f4"/>
                </linearGradient>
            </defs>
            <rect width="400" height="170" fill="url(#sc-mtn-sky)"/>
            <path d="M0 128 88 44l74 84z" fill="#5b7f95"/>
            <path d="M74 60 88 44l15 16-14-6z" fill="#f2f7fa"/>
            <path d="M120 138 220 38l104 100z" fill="#3d6076"/>
            <path d="M204 54 220 38l17 17-16-7z" fill="#f2f7fa"/>
            <path d="M0 138h400v32H0z" fill="#2b4757"/>
            <path d="M0 138h400" stroke="#6e8fa3" stroke-width="2"/>
            @break
        @case('coffee')
            <defs>
                <linearGradient id="sc-cof-bg" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0" stop-color="#efe4d2"/><stop offset="1" stop-color="#cdbda3"/>
                </linearGradient>
            </defs>
            <rect width="400" height="170" fill="url(#sc-cof-bg)"/>
            <rect x="36" y="26" width="150" height="120" rx="6" fill="#f8f3e7" transform="rotate(-6 111 86)"/>
            <path d="M58 62h104M58 80h104M58 98h72" stroke="#c8b9a2" stroke-width="3" stroke-linecap="round" transform="rotate(-6 111 86)"/>
            <ellipse cx="284" cy="118" rx="62" ry="16" fill="#8d7a5f" opacity=".28"/>
            <circle cx="284" cy="86" r="46" fill="#f6efe2"/>
            <circle cx="284" cy="86" r="36" fill="#5a3b28"/>
            <circle cx="284" cy="86" r="24" fill="#33200f"/>
            <path d="M266 78a20 20 0 0 1 30-6" stroke="#a9825c" stroke-opacity=".5" stroke-width="3" fill="none"/>
            @break
        @case('stretch')
            <defs>
                <linearGradient id="sc-str-bg" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0" stop-color="#dfe7e1"/><stop offset="1" stop-color="#a9bdb2"/>
                </linearGradient>
            </defs>
            <rect width="400" height="170" fill="url(#sc-str-bg)"/>
            <path d="M0 128 400 106v64H0z" fill="#8ea79a"/>
            <path d="M0 128 400 106" stroke="#7d9689" stroke-width="3"/>
            <ellipse cx="120" cy="112" rx="30" ry="20" fill="#2f3b3c"/>
            <ellipse cx="196" cy="104" rx="30" ry="20" fill="#26302f"/>
            <path d="M96 96 168 86" stroke="#f2f6f4" stroke-width="7" stroke-linecap="round"/>
            <circle cx="300" cy="96" r="18" fill="#c9d6cd" opacity=".8"/>
            @break
        @case('books')
            <defs>
                <linearGradient id="sc-bk-bg" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0" stop-color="#3a3a44"/><stop offset="1" stop-color="#1f1f26"/>
                </linearGradient>
            </defs>
            <rect width="400" height="170" fill="url(#sc-bk-bg)"/>
            @foreach ([[30, 42, 18, '#b8865b'], [52, 34, 22, '#8d6a4a'], [78, 50, 16, '#d9c7a3'], [98, 40, 20, '#5f6f7a'], [122, 46, 15, '#a8794f'], [252, 44, 18, '#c2a24c'], [274, 38, 22, '#7d5a3f'], [300, 52, 16, '#9aa7ae'], [320, 42, 20, '#b8865b'], [346, 48, 15, '#6f5a45']] as [$x, $h, $w, $c])
                <rect x="{{ $x }}" y="{{ 138 - $h }}" width="{{ $w }}" height="{{ $h }}" fill="{{ $c }}"/>
            @endforeach
            <path d="M0 60h400M0 138h400" stroke="#4a4a55" stroke-width="7"/>
            @break
        @case('desk')
            <defs>
                <linearGradient id="sc-dsk-bg" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0" stop-color="#dfe6ea"/><stop offset="1" stop-color="#a4b7c2"/>
                </linearGradient>
            </defs>
            <rect width="400" height="170" fill="url(#sc-dsk-bg)"/>
            <rect x="0" y="128" width="400" height="42" fill="#b58a5e"/>
            <rect x="96" y="28" width="208" height="88" rx="7" fill="#26333c"/>
            <rect x="108" y="38" width="184" height="68" rx="4" fill="#3f6f8a"/>
            <path d="M120 52h84M120 68h140M120 84h60" stroke="#cfe3ee" stroke-opacity=".55" stroke-width="4" stroke-linecap="round"/>
            <rect x="150" y="116" width="100" height="10" rx="4" fill="#4a5a63"/>
            <rect x="60" y="118" width="70" height="8" rx="4" fill="#8e6b48"/>
            @break
        @case('plant')
            <defs>
                <linearGradient id="sc-plt-bg" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0" stop-color="#eef2e6"/><stop offset="1" stop-color="#c3d3bc"/>
                </linearGradient>
            </defs>
            <rect width="400" height="170" fill="url(#sc-plt-bg)"/>
            <path d="M186 118c0-34 6-56 22-70" stroke="#5d8a54" stroke-width="5" fill="none" stroke-linecap="round"/>
            <ellipse cx="232" cy="52" rx="34" ry="18" fill="#6d9d5f" transform="rotate(-18 232 52)"/>
            <ellipse cx="172" cy="76" rx="30" ry="15" fill="#7fae6c" transform="rotate(14 172 76)"/>
            <path d="M160 116h76l-10 44h-56z" fill="#b07a5a"/>
            <path d="M160 116h76" stroke="#96634a" stroke-width="5"/>
            <path d="M0 152h400" stroke="#a7bda0" stroke-width="4"/>
            @break
        @default
            <defs>
                <linearGradient id="sc-pen-bg" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0" stop-color="#f2e9d8"/><stop offset="1" stop-color="#d8c9b2"/>
                </linearGradient>
            </defs>
            <rect width="400" height="170" fill="url(#sc-pen-bg)"/>
            <rect x="54" y="30" width="180" height="120" rx="6" fill="#fbf7ef" transform="rotate(4 144 90)"/>
            <path d="M78 66h132M78 88h132M78 110h96" stroke="#cfc2ab" stroke-width="3" stroke-linecap="round" transform="rotate(4 144 90)"/>
            <path d="M300 34 336 118l-16 12-24-88z" fill="#2f3a44"/>
            <path d="M300 34l-12-6 4 22z" fill="#8f9aa2"/>
            <ellipse cx="262" cy="150" rx="60" ry="10" fill="#b9a68c" opacity=".45"/>
    @endswitch
</svg>
