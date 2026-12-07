<div class="toolbar">
    <div class="toolbar-head">
        <h1 class="section-title"><span class="dot"></span>لوحة النهارده</h1>
    </div>

    <div class="toolbar-actions">
        <form method="POST" action="{{ route('day.start') }}">
            @csrf
            <button type="submit" class="btn btn-primary">
                <x-icon name="play" :size="14" />
                إبدأ يومي
            </button>
        </form>

        <button type="button" class="btn btn-ghost" data-toggle-new-task>
            <x-icon name="plus" :size="15" />
            تاسك جديد
        </button>

        <button type="button" class="btn btn-ghost" disabled title="تسجيل صوتي — مش في النسخة دي">
            <x-icon name="mic" :size="15" />
            تسجيل صوتي
        </button>
    </div>

    <p class="toolbar-note">
        @if ($tasksTotal === 0)
            لسه مفيش تاسكات النهارده
        @else
            عندك {{ ar_tasks_label($tasksTotal - $tasksDone) }} النهارده من {{ ar_num($tasksTotal) }}
        @endif
    </p>
</div>

<form class="new-task-form card" method="POST" action="{{ route('tasks.store') }}" data-new-task-form hidden>
    @csrf
    <div class="new-task-grid">
        <input class="input" type="text" name="title" placeholder="اسم التاسك" maxlength="120" required>
        <select class="input" name="category_id">
            <option value="">بدون قسم</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->title }}</option>
            @endforeach
        </select>
        <input class="input" type="time" name="due_time">
        <button class="btn btn-primary" type="submit">حفظ</button>
    </div>
</form>
