<article class="card timer-card">
    <div class="timer-info">
        <span class="timer-title">تايمر التركيز</span>
        <span class="timer-hint">شغّله وانت بتشتغل — بيكمل حتى لو قفلت الصفحة.</span>
    </div>

    <div class="timer-clock" data-timer
         data-running="{{ ($timer?->started_at) ? '1' : '0' }}"
         data-seconds="{{ $timerSeconds }}">{{ ar_num(gmdate('H:i:s', min($timerSeconds, 86399))) }}</div>

    <div class="timer-actions">
        <form method="POST" action="{{ route('timer.handle', 'start') }}" data-timer-form
              data-action-start="{{ route('timer.handle', 'start') }}"
              data-action-stop="{{ route('timer.handle', 'stop') }}">
            @csrf
            <button class="btn btn-primary" type="submit" data-timer-toggle>
                {{ ($timer?->started_at) ? 'إيقاف' : 'شغّل' }}
            </button>
        </form>
        <form method="POST" action="{{ route('timer.handle', 'reset') }}" data-timer-reset>
            @csrf
            <button class="btn btn-ghost" type="submit">
                <x-icon name="reset" :size="14" />
                صفّر
            </button>
        </form>
    </div>
</article>
