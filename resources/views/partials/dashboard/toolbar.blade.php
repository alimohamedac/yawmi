@php
    $dayUrl = fn ($d) => route('dashboard', \App\Support\Day::query($d));
    $dayName = match (true) {
        $isToday => 'النهارده',
        $day->isTomorrow() => 'بكرة',
        $day->isYesterday() => 'امبارح',
        default => ar_short_day($day),
    };
@endphp

<div class="toolbar">
    <div class="toolbar-head">
        <h1 class="section-title"><span class="dot"></span>{{ $isToday ? 'لوحة النهارده' : 'لوحة '.ar_short_day($day) }}</h1>

        <nav class="day-switch" aria-label="التنقل بين الأيام">
            <a class="day-nav" href="{{ $dayUrl($day->copy()->subDay()) }}" aria-label="اليوم اللي قبله" title="اليوم اللي قبله">
                <x-icon name="chevron-right" :size="14" />
            </a>
            <span class="day-label {{ $isToday ? 'is-today' : '' }}">{{ $dayName }}</span>
            <a class="day-nav" href="{{ $dayUrl($day->copy()->addDay()) }}" aria-label="اليوم اللي بعده" title="اليوم اللي بعده">
                <x-icon name="chevron-left" :size="14" />
            </a>
            @unless ($isToday)
                <a class="day-today" href="{{ route('dashboard') }}">ارجع للنهارده</a>
            @endunless
        </nav>
    </div>

    <div class="toolbar-actions">
        <form method="POST" action="{{ route('day.start') }}">
            @csrf
            <input type="hidden" name="day" value="{{ $day->toDateString() }}">
            <button type="submit" class="btn btn-primary" title="بيحط رسمة اليوم وبنود بداية اليوم من القالب">
                <x-icon name="play" :size="14" />
                {{ $isToday ? 'إبدأ يومي' : 'جهّز اليوم ده' }}
            </button>
        </form>

        <button type="button" class="btn btn-ghost" data-toggle-new-task aria-expanded="false">
            <x-icon name="plus" :size="15" />
            تاسك جديد
        </button>
    </div>

    <p class="toolbar-note">
        @if ($tasksTotal === 0)
            لسه مفيش تاسكات {{ $isToday ? 'النهارده' : 'في اليوم ده' }}
        @elseif ($tasksTotal === $tasksDone)
            خلصت كل تاسكات {{ $isToday ? 'النهارده' : 'اليوم ده' }} — {{ ar_num($tasksTotal) }} من {{ ar_num($tasksTotal) }}
        @else
            عندك {{ ar_tasks_label($tasksTotal - $tasksDone) }} من {{ ar_num($tasksTotal) }}
        @endif
        @if ($overdue->isNotEmpty())
            · <a href="#overdue" class="text-pink">{{ ar_num($overdue->count()) }} متأخر</a>
        @endif
    </p>
</div>

<form class="new-task-form card" method="POST" action="{{ route('tasks.store') }}" data-new-task-form
      @unless ($errors->has('title') || $errors->has('due_date') || $errors->has('due_time')) hidden @endunless>
    @csrf
    <input type="hidden" name="day" value="{{ $day->toDateString() }}">
    <div class="new-task-grid">
        <label class="field field-wide">
            <span class="field-label">التاسك</span>
            <input class="input" type="text" name="title" placeholder="مثلاً: مكالمة العميل" maxlength="120" required value="{{ old('title') }}">
        </label>
        <label class="field">
            <span class="field-label">القسم</span>
            <select class="input" name="category_id">
                <option value="">بدون قسم</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->title }}</option>
                @endforeach
            </select>
        </label>
        <label class="field">
            <span class="field-label">اليوم</span>
            <input class="input" type="date" name="due_date" value="{{ old('due_date', $day->toDateString()) }}" required>
        </label>
        <label class="field">
            <span class="field-label">الساعة (اختياري)</span>
            <input class="input" type="time" name="due_time" value="{{ old('due_time') }}">
        </label>
        <label class="field">
            <span class="field-label">الأهمية</span>
            <select class="input" name="priority">
                <option value="1">عالية</option>
                <option value="2" selected>عادية</option>
                <option value="3">مش مستعجلة</option>
            </select>
        </label>
        <button class="btn btn-primary field-submit" type="submit">حفظ التاسك</button>
    </div>
</form>
