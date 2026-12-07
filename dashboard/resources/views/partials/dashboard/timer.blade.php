<article class="card timer-card">
    <div class="timer-info">
        <span class="timer-title">تايمر اليوم</span>
        <span class="timer-hint">بيتشف على اليوم وبيكمل لو عدّى ١٢ بالليل</span>
    </div>

    <div class="timer-clock" data-timer
         data-running="{{ ($timer?->started_at) ? '1' : '0' }}"
         data-seconds="{{ $timerSeconds }}">٠٠:٠٠:٠٠</div>

    <div class="timer-actions">
        <form method="POST" action="{{ route('timer.handle', 'start') }}" data-timer-form
              data-action-start="{{ route('timer.handle', 'start') }}"
              data-action-stop="{{ route('timer.handle', 'stop') }}">
            @csrf
            <button class="btn btn-primary" type="submit" data-timer-toggle>
                {{ ($timer?->started_at) ? 'إيقاف' : 'شغّل' }}
            </button>
        </form>
        <form method="POST" action="{{ route('timer.handle', 'reset') }}" data-timer-form>
            @csrf
            <button class="btn btn-ghost" type="submit">
                <x-icon name="reset" :size="14" />
                صفّر
            </button>
        </form>
    </div>

    <button class="icon-btn" type="button" aria-label="خيارات التايمر" disabled>
        <x-icon name="dots" :size="18" />
    </button>
</article>
