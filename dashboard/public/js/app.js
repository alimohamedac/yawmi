/* اللوحة: كل حاجة هنا فانيلا JS — مفيش أي مكتبة. */
(function () {
    'use strict';

    var cfg = window.DASHBOARD || {};
    var tz = cfg.timezone || 'Africa/Cairo';
    var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

    function arDigits(value) {
        return String(value).replace(/[0-9]/g, function (d) {
            return '٠١٢٣٤٥٦٧٨٩'[Number(d)];
        });
    }

    function pad(n) {
        return n < 10 ? '0' + n : String(n);
    }

    function nowParts() {
        var parts = new Intl.DateTimeFormat('en-GB', {
            timeZone: tz, hour: '2-digit', minute: '2-digit', hour12: false
        }).formatToParts(new Date());

        var out = {};
        parts.forEach(function (part) {
            if (part.type !== 'literal') {
                out[part.type] = part.value;
            }
        });

        return { hours: Number(out.hour) % 24, minutes: Number(out.minute) };
    }

    /* ١) الساعة في الكارت الغامق */
    var clock = document.querySelector('[data-clock]');
    var suffix = document.querySelector('.clock-suffix');

    function tickClock() {
        if (!clock) {
            return;
        }
        var t = nowParts();
        var isAm = t.hours < 12;
        var h12 = t.hours % 12 || 12;
        clock.textContent = arDigits(h12 + ':' + pad(t.minutes));
        if (suffix) {
            suffix.textContent = isAm ? 'ص' : 'م';
        }
    }

    /* ٢) علامة "دلوقتي" على رسمة اليوم */
    var marker = document.querySelector('[data-marker]');
    var markerLabel = document.querySelector('[data-marker-label]');

    function tickMarker() {
        if (!marker) {
            return;
        }
        var t = nowParts();
        var pct = ((t.hours * 60 + t.minutes) / 1440) * 100;
        marker.style.insetInlineStart = pct + '%';
        if (markerLabel) {
            markerLabel.textContent = 'دلوقتي ' + arDigits((t.hours % 12 || 12) + ':' + pad(t.minutes)) + ' ' + (t.hours < 12 ? 'ص' : 'م');
        }
    }

    /* ٣) التايمر */
    var timerEl = document.querySelector('[data-timer]');
    var timerSeconds = Number((timerEl && timerEl.dataset.seconds) || 0);
    var timerRunning = timerEl && timerEl.dataset.running === '1';
    var timerBase = Date.now();

    function tickTimer() {
        if (!timerEl) {
            return;
        }
        var seconds = timerSeconds + (timerRunning ? Math.floor((Date.now() - timerBase) / 1000) : 0);
        var h = Math.floor(seconds / 3600);
        var m = Math.floor((seconds % 3600) / 60);
        var s = seconds % 60;
        timerEl.textContent = arDigits(pad(h) + ':' + pad(m) + ':' + pad(s));
    }

    var timerForm = document.querySelector('[data-timer-form]');
    if (timerForm) {
        timerForm.addEventListener('submit', function (event) {
            event.preventDefault();
            var url = timerRunning ? timerForm.dataset.actionStop : timerForm.dataset.actionStart;

            fetch(url, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: new FormData(timerForm)
            }).then(function (r) { return r.json(); }).then(function (data) {
                timerRunning = !!data.running;
                timerSeconds = Number(data.seconds || 0);
                timerBase = Date.now();
                timerEl.dataset.running = timerRunning ? '1' : '0';
                var button = timerForm.querySelector('[data-timer-toggle]');
                if (button) {
                    button.textContent = timerRunning ? 'إيقاف' : 'شغّل';
                }
                tickTimer();
            });
        });
    }

    /* ٤) عداد المية */
    var counter = document.querySelector('[data-counter]');
    if (counter) {
        counter.addEventListener('click', function (event) {
            var button = event.target.closest('[data-step]');
            if (!button) {
                return;
            }
            var body = new FormData();
            body.append('action', Number(button.dataset.step) > 0 ? 'inc' : 'dec');

            fetch(counter.dataset.counter, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: body
            }).then(function (r) { return r.json(); }).then(function (data) {
                var value = counter.querySelector('[data-counter-value]');
                if (value) {
                    value.textContent = data.label;
                }
            });
        });
    }

    /* ٥) حفظ تلقائي لمربع الملاحظات */
    var note = document.querySelector('[data-autosave]');
    var noteState = document.querySelector('[data-note-state]');
    if (note && note.dataset.autosave) {
        var timer = null;
        note.addEventListener('input', function () {
            if (noteState) {
                noteState.textContent = 'بيتحفظ…';
            }
            clearTimeout(timer);
            timer = setTimeout(function () {
                var body = new FormData();
                body.append('body', note.value);

                fetch(note.dataset.autosave, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                    body: body
                }).then(function (r) { return r.json(); }).then(function (data) {
                    if (noteState) {
                        noteState.textContent = 'اتحفظ ' + data.at;
                    }
                });
            }, 900);
        });
    }

    /* ٦) إظهار فورم التاسك الجديد */
    var toggle = document.querySelector('[data-toggle-new-task]');
    var form = document.querySelector('[data-new-task-form]');
    if (toggle && form) {
        toggle.addEventListener('click', function () {
            form.hidden = !form.hidden;
            if (!form.hidden) {
                var input = form.querySelector('input[name="title"]');
                if (input) {
                    input.focus();
                }
            }
        });
    }

    tickClock();
    tickMarker();
    tickTimer();
    setInterval(tickClock, 1000);
    setInterval(tickMarker, 20000);
    setInterval(tickTimer, 1000);
})();
