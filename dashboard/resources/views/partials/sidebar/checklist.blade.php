<article class="card check-card">
    <header class="check-head">
        <span class="check-title">بداية اليوم</span>
        <span class="check-sun"><x-icon name="sun" :size="16" /></span>
    </header>

    <div class="voice-row">
        <button type="button" class="voice-btn" disabled title="تسجيل صوتي — مش في النسخة دي">
            <x-icon name="play" :size="18" />
        </button>
        <span class="voice-text">
            <b>تسجيل صوتي</b>
            <small>مش متاح في النسخة دي</small>
        </span>
    </div>

    <ul class="check-list">
        @foreach ($checklist as $item)
            <li>
                <form method="POST" action="{{ route('checklist.toggle', $item) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="check-row {{ $item->is_done ? 'is-done' : '' }}">
                        <span class="check-dot"></span>
                        <span class="check-label">{{ $item->label }}</span>
                    </button>
                </form>
            </li>
        @endforeach
    </ul>

    <form class="check-add" method="POST" action="{{ route('checklist.store') }}">
        @csrf
        <input class="input input-sm" type="text" name="label" placeholder="بند جديد" maxlength="80" required>
        <button class="btn btn-ghost btn-sm" type="submit">أضف</button>
    </form>

    <a class="btn btn-ghost btn-block share-btn"
       href="https://wa.me/?text={{ rawurlencode('سكور النهارده ' . ar_num($score) . ' من ١٠٠ — ' . ar_short_day($today)) }}"
       target="_blank" rel="noopener">
        <x-icon name="share" :size="15" />
        شارك حاجة
    </a>
</article>
