<div class="duo">
    <article class="card mini-card">
        <header class="mini-head">
            <h3>مثبت</h3>
            <span class="mini-icon"><x-icon name="pin" :size="15" /></span>
        </header>

        @forelse ($pinned as $note)
            <div class="pinned-row">
                <p class="mini-body">{{ $note->body }}</p>
                <form method="POST" action="{{ route('notes.pin', $note) }}" class="row-action">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="x-btn" aria-label="شيل من المثبت" title="شيل من المثبت">×</button>
                </form>
            </div>
        @empty
            <p class="mini-empty">مفيش حاجة مثبتة — ثبّت فكرة أو ميعاد مهم.</p>
        @endforelse

        <form class="check-add" method="POST" action="{{ route('notes.store') }}">
            @csrf
            <input type="hidden" name="kind" value="pinned">
            <input class="input input-sm" type="text" name="body" placeholder="حاجة عايزها قدامك دايمًا…" maxlength="300" required aria-label="ملاحظة مثبتة">
            <button class="btn btn-ghost btn-sm" type="submit">ثبّت</button>
        </form>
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
            <p class="mini-empty">أي تعديل هيتسجل هنا.</p>
        @endif
    </article>
</div>
