<div class="duo">
    <article class="card mini-card">
        <header class="mini-head">
            <h3>مثبت</h3>
            <span class="mini-icon"><x-icon name="pin" :size="15" /></span>
        </header>

        @forelse ($pinned as $note)
            <p class="mini-body">{{ $note->body }}</p>
        @empty
            <p class="mini-empty">لسه محتاج الداتا — مفيش حاجة مثبتة</p>
        @endforelse
    </article>

    <article class="card mini-card">
        <header class="mini-head">
            <h3>آخر تعديل</h3>
            <span class="mini-icon"><x-icon name="clock" :size="15" /></span>
        </header>

        @if ($lastActivity)
            <p class="mini-body">{{ $lastActivity['kind'] }}: {{ $lastActivity['label'] }}</p>
            <p class="mini-time">{{ ar_time($lastActivity['at']) }} · {{ ar_num($lastActivity['at']->diffForHumans()) }}</p>
        @else
            <p class="mini-empty">لسه محتاج الداتا — أي تعديل هيتسجل هنا</p>
        @endif
    </article>
</div>
