@extends('layouts.app')

@section('title', $category->title.' — يومي')

@php
    $scopeLabels = ['year' => 'هدف السنة', 'quarter' => 'هدف الربع', 'month' => 'هدف الشهر'];
@endphp

@section('content')
    <div class="cat-page">
        <article class="card cat-hero">
            <div class="cat-hero-scene accent-bar-{{ $category->accent }}">
                <x-scene :scene="$category->scene" />
            </div>
            <div class="cat-hero-body">
                <span class="cat-chip is-static"><x-icon :name="$category->icon" :size="20" /></span>
                <div>
                    <h1 class="cat-hero-title">{{ $category->title }}</h1>
                    <p class="cat-desc">{{ $category->description }}</p>
                </div>
                <div class="cat-hero-stats">
                    <span><b>{{ ar_num($upcoming->count()) }}</b> جاي</span>
                    <span class="{{ $overdue->isNotEmpty() ? 'text-pink' : '' }}"><b>{{ ar_num($overdue->count()) }}</b> متأخر</span>
                    <span class="text-green"><b>{{ ar_num($done->count()) }}</b> خلص مؤخرًا</span>
                </div>
            </div>
        </article>

        @if ($category->slug === 'goals')
            <section class="section">
                <div class="section-head">
                    <h2 class="section-title"><span class="dot"></span>أهداف {{ ar_num($today->year) }}</h2>
                </div>
                <article class="card list-card">
                    @forelse ($goals as $goal)
                        @php $pct = $goal->target > 0 ? (int) round(min(1, $goal->progress / $goal->target) * 100) : 0; @endphp
                        <div class="goal-row {{ $goal->is_done ? 'is-done' : '' }}">
                            <div class="goal-info">
                                <span class="goal-scope">{{ $scopeLabels[$goal->scope] ?? $goal->scope }}{{ $goal->scope === 'month' && $goal->month ? ' · '.\Illuminate\Support\Carbon::create($goal->year, $goal->month, 1)->translatedFormat('F') : '' }}</span>
                                <b>{{ $goal->title }}</b>
                                <div class="goal-bar"><i style="width: {{ $pct }}%"></i></div>
                                <span class="goal-meta">{{ ar_num($goal->progress) }} من {{ ar_num($goal->target) }} · {{ ar_num($pct) }}٪</span>
                            </div>
                            <div class="goal-actions">
                                <form method="POST" action="{{ route('goals.step', $goal) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="action" value="dec">
                                    <button class="counter-btn" type="submit" aria-label="خطوة لورا"><span class="counter-minus">−</span></button>
                                </form>
                                <form method="POST" action="{{ route('goals.step', $goal) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="action" value="inc">
                                    <button class="counter-btn" type="submit" aria-label="خطوة لقدام"><x-icon name="plus" :size="14" /></button>
                                </form>
                                <form method="POST" action="{{ route('goals.destroy', $goal) }}" data-confirm="تمسح الهدف «{{ $goal->title }}»؟">
                                    @csrf @method('DELETE')
                                    <button class="x-btn" type="submit" aria-label="امسح الهدف">×</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="mini-empty">مفيش أهداف للسنة دي لسه — ابدأ بهدف واحد واضح.</p>
                    @endforelse

                    <form class="block-form" method="POST" action="{{ route('goals.store') }}">
                        @csrf
                        <input class="input input-sm" type="text" name="title" placeholder="الهدف (مثلاً: قراءة ١٢ كتاب)" maxlength="100" required>
                        <select class="input input-sm" name="scope" aria-label="المدة">
                            <option value="month">الشهر ده</option>
                            <option value="quarter">الربع ده</option>
                            <option value="year">السنة دي</option>
                        </select>
                        <label class="mini-field">الرقم <input class="input input-sm" type="number" name="target" min="1" max="10000" value="1" required></label>
                        <button class="btn btn-ghost btn-sm" type="submit">أضف هدف</button>
                    </form>
                </article>
            </section>
        @endif

        @if ($category->slug === 'log')
            <section class="section">
                <div class="section-head">
                    <h2 class="section-title"><span class="dot"></span>سكور آخر ٣٠ يوم</h2>
                </div>
                <article class="card list-card">
                    @forelse ($logs as $log)
                        <a class="log-row" href="{{ route('dashboard', $log->day->isToday() ? [] : ['day' => $log->day->toDateString()]) }}">
                            <span class="log-day">{{ ar_short_day($log->day) }}</span>
                            <span class="log-bar"><i style="width: {{ (int) $log->score }}%" class="{{ $log->score >= 70 ? 'is-good' : '' }}"></i></span>
                            <span class="log-score">{{ ar_num($log->score) }}٪</span>
                            <span class="log-tasks">{{ ar_num($log->tasks_done) }}/{{ ar_num($log->tasks_total) }} تاسك</span>
                        </a>
                    @empty
                        <p class="mini-empty">السجل بيتملي لوحده كل ما تخلّص تاسكات وروتين.</p>
                    @endforelse
                </article>
            </section>
        @endif

        <section class="section">
            <div class="section-head">
                <h2 class="section-title"><span class="dot"></span>تاسكات {{ $category->title }}</h2>
            </div>

            <article class="card list-card">
                <form class="block-form" method="POST" action="{{ route('tasks.store') }}">
                    @csrf
                    <input type="hidden" name="category_id" value="{{ $category->id }}">
                    <input class="input input-sm" type="text" name="title" placeholder="تاسك جديد في {{ $category->title }}" maxlength="120" required>
                    <input class="input input-sm" type="date" name="due_date" value="{{ $today->toDateString() }}" required aria-label="اليوم">
                    <input class="input input-sm" type="time" name="due_time" aria-label="الساعة">
                    <button class="btn btn-primary btn-sm" type="submit">أضف</button>
                </form>

                @foreach ([['متأخر', $overdue, 'is-overdue'], ['جاي', $upcoming, ''], ['خلص مؤخرًا', $done, 'is-done']] as [$groupLabel, $group, $rowClass])
                    @continue($group->isEmpty())
                    <h3 class="group-title">{{ $groupLabel }} <small>({{ ar_num($group->count()) }})</small></h3>
                    <ul class="task-list">
                        @foreach ($group as $task)
                            <li class="task-row {{ $rowClass }}">
                                <form method="POST" action="{{ route('tasks.toggle', $task) }}" class="task-main">
                                    @csrf @method('PATCH')
                                    <button class="task-btn" type="submit">
                                        <span class="task-check"><x-icon name="check" :size="12" /></span>
                                        <span class="task-title">{{ $task->title }}</span>
                                        <span class="task-time">
                                            {{ $task->due_date->isToday() ? 'النهارده' : ($task->due_date->isTomorrow() ? 'بكرة' : ar_short_day($task->due_date)) }}
                                            @if ($task->due_time) · {{ ar_num(substr($task->due_time, 0, 5)) }} @endif
                                        </span>
                                    </button>
                                </form>
                                <div class="task-actions">
                                    <a class="chip-btn" href="{{ route('dashboard', $task->due_date->isToday() ? [] : ['day' => $task->due_date->toDateString()]) }}">افتح اليوم</a>
                                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" data-confirm="تمسح «{{ $task->title }}»؟">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="x-btn" aria-label="امسح التاسك">×</button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endforeach

                @if ($overdue->isEmpty() && $upcoming->isEmpty() && $done->isEmpty())
                    <p class="mini-empty">مفيش تاسكات هنا لسه.</p>
                @endif
            </article>
        </section>
    </div>
@endsection
