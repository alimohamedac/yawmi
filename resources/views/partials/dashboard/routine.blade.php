@php
    $dayKey = $day->toDateString();
    $priorityLabels = [1 => 'عالية', 3 => 'مش مستعجلة'];
@endphp

<section class="section" id="routine">
    <div class="section-head">
        <h2 class="section-title"><span class="dot"></span>{{ $isToday ? 'روتين وتاسكات النهارده' : 'روتين وتاسكات اليوم' }}</h2>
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
            @foreach (['morning' => 'بداية اليوم', 'evening' => 'آخر اليوم'] as $slot => $slotLabel)
                <span class="routine-label">{{ $slotLabel }}</span>
                <div class="routine-cell">
                    <ul class="routine-list">
                        @forelse ($routines->where('slot', $slot) as $routine)
                            <li class="routine-item {{ $routine->done_today ? 'is-done' : '' }}">
                                <form method="POST" action="{{ route('routines.toggle', $routine) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="day" value="{{ $dayKey }}">
                                    <button type="submit" class="routine-btn" aria-pressed="{{ $routine->done_today ? 'true' : 'false' }}">
                                        <span class="routine-dot"></span>{{ $routine->name }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('routines.destroy', $routine) }}" class="row-action"
                                      data-confirm="تشيل «{{ $routine->name }}» من الروتين؟">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="day" value="{{ $dayKey }}">
                                    <button type="submit" class="x-btn" aria-label="شيل {{ $routine->name }}">×</button>
                                </form>
                            </li>
                        @empty
                            <li class="routine-empty">مفيش روتين هنا.</li>
                        @endforelse
                    </ul>
                </div>
            @endforeach

            <span class="routine-label"></span>
            <div class="routine-cell">
                <details class="inline-details">
                    <summary>+ روتين جديد</summary>
                    <form class="inline-form" method="POST" action="{{ route('routines.store') }}">
                        @csrf
                        <input type="hidden" name="day" value="{{ $dayKey }}">
                        <input class="input input-sm" type="text" name="name" placeholder="مثلاً: ورد قرآن" maxlength="60" required>
                        <select class="input input-sm" name="slot">
                            <option value="morning">بداية اليوم</option>
                            <option value="evening">آخر اليوم</option>
                        </select>
                        <button class="btn btn-ghost btn-sm" type="submit">أضف</button>
                    </form>
                </details>
            </div>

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

        <div class="routine-notes">
            <label class="notes-label" for="routine-note">ملاحظات اليوم</label>
            <form method="POST" action="{{ route('notes.store') }}" data-note-form>
                @csrf
                <input type="hidden" name="kind" value="routine">
                <input type="hidden" name="day" value="{{ $dayKey }}">
                <textarea class="textarea" id="routine-note" name="body" rows="3" maxlength="1000"
                          placeholder="اكتب أي حاجة عايز تفتكرها عن اليوم ده…"
                          data-autosave="{{ route('notes.autosave') }}">{{ $routineNote?->body }}</textarea>
                <div class="notes-actions">
                    <button class="btn btn-primary" type="submit">حفظ</button>
                    <span class="notes-state" data-note-state>{{ $routineNote ? 'آخر حفظ '.ar_time($routineNote->updated_at) : 'بتتحفظ لوحدها وانت بتكتب' }}</span>
                </div>
            </form>
        </div>
    </article>
</section>
