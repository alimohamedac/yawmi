<section class="section" id="routine">
    <div class="section-head">
        <h2 class="section-title"><span class="dot"></span>روتين النهارده</h2>
    </div>

    <article class="card routine-card">
        <div class="routine-top">
            <div class="routine-remaining">
                <span class="gold-label">باقي اليوم</span>
                <span class="gold-sub">المتبقي {{ minutes_label($remaining) }}</span>
            </div>

            <div class="counter" data-counter="{{ route('counter.adjust', 'water') }}">
                <button class="counter-btn" type="button" data-step="1" aria-label="زوّد كوباية">
                    <x-icon name="plus" :size="14" />
                </button>
                <span class="counter-value">
                    <b data-counter-value>{{ ar_num($waterValue) }}</b>
                    <small>من {{ ar_num($waterTarget) }} كوباية</small>
                </span>
                <button class="counter-btn" type="button" data-step="-1" aria-label="قلّل كوباية">
                    <span class="counter-minus">−</span>
                </button>
            </div>
        </div>

        <div class="routine-grid">
            <span class="routine-label">بداية اليوم</span>
            <div class="routine-cell">
                <ul class="routine-list">
                    @foreach ($routines->where('slot', 'morning') as $routine)
                        <li class="{{ $routine->done_today ? 'is-done' : '' }}">
                            <span class="routine-dot"></span>{{ $routine->name }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <span class="routine-label">آخر اليوم</span>
            <div class="routine-cell">
                <ul class="routine-list">
                    @foreach ($routines->where('slot', 'evening') as $routine)
                        <li class="{{ $routine->done_today ? 'is-done' : '' }}">
                            <span class="routine-dot"></span>{{ $routine->name }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <span class="routine-label">تاسكات النهارده</span>
            <div class="routine-cell">
                @if ($tasksTotal === 0)
                    <p class="routine-empty">مفيش تاسكات مكتوبة لليوم ده — اكتب تاسك تحت.</p>
                @else
                    <ul class="task-list">
                        @foreach ($tasks as $task)
                            <li class="task-row {{ $task->is_done ? 'is-done' : '' }}">
                                <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="task-btn" type="submit">
                                        <span class="task-check"><x-icon name="check" :size="12" /></span>
                                        <span class="task-title">{{ $task->title }}</span>
                                        @if ($task->due_time)
                                            <span class="task-time">{{ ar_num(substr($task->due_time, 0, 5)) }}</span>
                                        @endif
                                        @if ($task->category)
                                            <span class="task-cat">{{ $task->category->title }}</span>
                                        @endif
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <form class="note-form" method="POST" action="{{ route('tasks.store') }}">
                    @csrf
                    <input class="input" type="text" name="title" placeholder="تاسك جديد" maxlength="120" required>
                    <button class="btn btn-primary" type="submit">أضف</button>
                </form>
            </div>
        </div>

        <div class="routine-notes">
            <label class="notes-label" for="routine-note">ملاحظات النهارده</label>
            <form method="POST" action="{{ route('notes.store') }}" data-note-form>
                @csrf
                <input type="hidden" name="kind" value="routine">
                <textarea class="textarea" id="routine-note" name="body" rows="3"
                          placeholder="اكتب أي حاجة عايز تفتكرها عن النهارده…"
                          data-autosave="{{ route('notes.autosave') }}">{{ $routineNote?->body }}</textarea>
                <div class="notes-actions">
                    <button class="btn btn-primary" type="submit">حفظ</button>
                    <span class="notes-state" data-note-state>{{ $routineNote ? 'آخر حفظ '.ar_time($routineNote->updated_at) : 'لسه مفيش ملاحظات' }}</span>
                </div>
            </form>
        </div>
    </article>
</section>
