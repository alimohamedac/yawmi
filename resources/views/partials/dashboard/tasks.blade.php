@php
    $dayKey = $day->toDateString();
    $priorityLabels = [1 => 'عالية', 3 => 'مش مستعجلة'];
@endphp

<section class="section" id="tasks">
    <div class="section-head">
        <h2 class="section-title"><span class="dot"></span>{{ $isToday ? 'تاسكات النهارده' : 'تاسكات اليوم' }}</h2>
    </div>

    <article class="card routine-card">
        <div class="routine-top">
            <div class="routine-remaining">
                @if ($isToday)
                    <span class="gold-label">باقي اليوم</span>
                    <span class="gold-sub">المتبقي {{ minutes_label($remaining) }} (لحد {{ ar_num(config('dashboard.day_end')) }})</span>
                @else
                    <span class="gold-label">{{ ar_day($day) }}</span>
                    <span class="gold-sub">{{ $day->isFuture() ? 'بتخطط ليوم جاي' : 'بتراجع يوم فات' }}</span>
                @endif
            </div>

            <div class="counter" data-counter="{{ route('counter.adjust', 'water') }}" data-day="{{ $dayKey }}">
                <button class="counter-btn" type="button" data-step="1" aria-label="زوّد كوباية مية">
                    <x-icon name="plus" :size="14" />
                </button>
                <span class="counter-value">
                    <b data-counter-value>{{ ar_num($waterValue) }}</b>
                    <small>من {{ ar_num($waterTarget) }} كوباية مية</small>
                </span>
                <button class="counter-btn" type="button" data-step="-1" aria-label="قلّل كوباية مية">
                    <span class="counter-minus">−</span>
                </button>
            </div>
        </div>

        <div class="routine-grid">
            @if ($overdue->isNotEmpty())
                <span class="routine-label text-pink" id="overdue">متأخر</span>
                <div class="routine-cell">
                    <ul class="task-list">
                        @foreach ($overdue as $task)
                            <li class="task-row is-overdue">
                                <form method="POST" action="{{ route('tasks.toggle', $task) }}" class="task-main">
                                    @csrf
                                    @method('PATCH')
                                    <button class="task-btn" type="submit" title="علّمه خلص">
                                        <span class="task-check"><x-icon name="check" :size="12" /></span>
                                        <span class="task-title">{{ $task->title }}</span>
                                        <span class="task-time text-pink">{{ ar_short_day($task->due_date) }}</span>
                                        @if ($task->category)
                                            <span class="task-cat">{{ $task->category->title }}</span>
                                        @endif
                                    </button>
                                </form>
                                <div class="task-actions">
                                    <form method="POST" action="{{ route('tasks.move', $task) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="to" value="today">
                                        <button type="submit" class="chip-btn">للنهارده</button>
                                    </form>
                                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" data-confirm="تمسح «{{ $task->title }}»؟">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="x-btn" aria-label="امسح التاسك">×</button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <span class="routine-label">التاسكات</span>
            <div class="routine-cell">
                @if ($tasksTotal === 0)
                    <p class="routine-empty">مفيش تاسكات مكتوبة لليوم ده — اكتب أول تاسك تحت.</p>
                @else
                    <ul class="task-list">
                        @foreach ($tasks as $task)
                            <li class="task-row {{ $task->is_done ? 'is-done' : '' }} {{ $task->priority === 1 && ! $task->is_done ? 'is-high' : '' }}">
                                <form method="POST" action="{{ route('tasks.toggle', $task) }}" class="task-main">
                                    @csrf
                                    @method('PATCH')
                                    <button class="task-btn" type="submit" aria-pressed="{{ $task->is_done ? 'true' : 'false' }}">
                                        <span class="task-check"><x-icon name="check" :size="12" /></span>
                                        <span class="task-title">{{ $task->title }}</span>
                                        @if ($task->due_time)
                                            <span class="task-time">{{ ar_num(substr($task->due_time, 0, 5)) }}</span>
                                        @endif
                                        @if (isset($priorityLabels[$task->priority]) && ! $task->is_done)
                                            <span class="task-prio prio-{{ $task->priority }}">{{ $priorityLabels[$task->priority] }}</span>
                                        @endif
                                        @if ($task->category)
                                            <span class="task-cat">{{ $task->category->title }}</span>
                                        @endif
                                    </button>
                                </form>
                                <div class="task-actions">
                                    @if (! $task->is_done && ! $day->isFuture())
                                        <form method="POST" action="{{ route('tasks.move', $task) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="to" value="tomorrow">
                                            <button type="submit" class="chip-btn" title="أجّله لبكرة">لبكرة</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" data-confirm="تمسح «{{ $task->title }}»؟">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="x-btn" aria-label="امسح التاسك">×</button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <form class="note-form" method="POST" action="{{ route('tasks.store') }}">
                    @csrf
                    <input type="hidden" name="day" value="{{ $dayKey }}">
                    <input class="input" type="text" name="title" placeholder="تاسك سريع لليوم ده…" maxlength="120" required aria-label="تاسك جديد">
                    <button class="btn btn-primary" type="submit">أضف</button>
                </form>
            </div>
        </div>

    </article>
</section>
