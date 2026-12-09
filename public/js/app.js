/* يومي — كل حاجة هنا فانيلا JS، مفيش أي مكتبة. الصفحة بتشتغل من غيره كمان. */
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

    function arTime(t) {
        return arDigits((t.hours % 12 || 12) + ':' + pad(t.minutes)) + ' ' + (t.hours < 12 ? 'ص' : 'م');
    }

    /* طلب JSON — لو السيشن خلصت (419/401) بنعمل reload عشان يرجع لصفحة الدخول */
    function postJson(url, body) {
        return fetch(url, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            body: body,
            credentials: 'same-origin'
        }).then(function (r) {
            if (r.status === 419 || r.status === 401) {
                window.location.reload();
                throw new Error('session');
            }
            if (!r.ok) {
                throw new Error('http ' + r.status);
            }
            return r.json();
        });
    }

    /* ١) الساعة */
    var clock = document.querySelector('[data-clock]');
    var suffix = document.querySelector('[data-clock-suffix]');
    var headerTime = document.querySelector('[data-header-time]');

    function tickClock() {
        var t = nowParts();
        if (clock) {
            clock.textContent = arDigits((t.hours % 12 || 12) + ':' + pad(t.minutes));
        }
        if (suffix) {
            suffix.textContent = t.hours < 12 ? 'ص' : 'م';
        }
        if (headerTime) {
            headerTime.textContent = arTime(t);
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
        marker.style.insetInlineStart = ((t.hours * 60 + t.minutes) / 1440) * 100 + '%';
        if (markerLabel) {
            markerLabel.textContent = 'دلوقتي ' + arTime(t);
        }
    }

    /* ٣) التايمر */
    var timerEl = document.querySelector('[data-timer]');
    var timerSeconds = Number((timerEl && timerEl.dataset.seconds) || 0);
    var timerRunning = !!(timerEl && timerEl.dataset.running === '1');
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

    function applyTimer(data) {
        timerRunning = !!data.running;
        timerSeconds = Number(data.seconds || 0);
        timerBase = Date.now();
        timerEl.dataset.running = timerRunning ? '1' : '0';
        var button = document.querySelector('[data-timer-toggle]');
        if (button) {
            button.textContent = timerRunning ? 'إيقاف' : 'شغّل';
        }
        tickTimer();
    }

    var timerForm = document.querySelector('[data-timer-form]');
    if (timerForm && timerEl) {
        timerForm.addEventListener('submit', function (event) {
            event.preventDefault();
            var url = timerRunning ? timerForm.dataset.actionStop : timerForm.dataset.actionStart;
            postJson(url, new FormData(timerForm)).then(applyTimer).catch(function () {});
        });
    }

    var timerReset = document.querySelector('[data-timer-reset]');
    if (timerReset && timerEl) {
        timerReset.addEventListener('submit', function (event) {
            event.preventDefault();
            postJson(timerReset.action, new FormData(timerReset)).then(applyTimer).catch(function () {});
        });
    }

    /* ٤) عداد المية */
    var counter = document.querySelector('[data-counter]');
    if (counter) {
        counter.addEventListener('click', function (event) {
            var button = event.target.closest('[data-step]');
            if (!button || button.disabled) {
                return;
            }
            var body = new FormData();
            body.append('action', Number(button.dataset.step) > 0 ? 'inc' : 'dec');
            if (counter.dataset.day) {
                body.append('day', counter.dataset.day);
            }

            button.disabled = true;
            postJson(counter.dataset.counter, body).then(function (data) {
                var value = counter.querySelector('[data-counter-value]');
                if (value) {
                    value.textContent = data.label;
                }
            }).catch(function () {}).then(function () {
                button.disabled = false;
            });
        });
    }

    /* ٥) حفظ تلقائي لمربع الملاحظات */
    var note = document.querySelector('[data-autosave]');
    var noteState = document.querySelector('[data-note-state]');
    if (note && note.dataset.autosave) {
        var saveTimer = null;
        var noteForm = note.form;
        note.addEventListener('input', function () {
            if (noteState) {
                noteState.textContent = 'بيتحفظ…';
            }
            clearTimeout(saveTimer);
            saveTimer = setTimeout(function () {
                var body = new FormData();
                body.append('body', note.value);
                var dayInput = noteForm && noteForm.querySelector('input[name="day"]');
                if (dayInput) {
                    body.append('day', dayInput.value);
                }

                postJson(note.dataset.autosave, body).then(function (data) {
                    if (noteState) {
                        noteState.textContent = 'اتحفظ ' + data.at;
                    }
                }).catch(function (err) {
                    if (noteState && err.message !== 'session') {
                        noteState.textContent = 'محصلش حفظ — دوس «حفظ»';
                    }
                });
            }, 900);
        });
    }

    /* ٦) فورم التاسك الجديد */
    var toggle = document.querySelector('[data-toggle-new-task]');
    var newTaskForm = document.querySelector('[data-new-task-form]');
    if (toggle && newTaskForm) {
        toggle.addEventListener('click', function () {
            newTaskForm.hidden = !newTaskForm.hidden;
            toggle.setAttribute('aria-expanded', newTaskForm.hidden ? 'false' : 'true');
            if (!newTaskForm.hidden) {
                var input = newTaskForm.querySelector('input[name="title"]');
                if (input) {
                    input.focus();
                }
            }
        });
    }

    /* ٧) تأكيد المسح من غير popup: أول ضغطة «متأكد؟»، التانية تمسح */
    document.addEventListener('submit', function (event) {
        var form = event.target;
        if (!form.dataset || !form.dataset.confirm || form.dataset.armed === '1') {
            return;
        }
        event.preventDefault();
        var button = form.querySelector('button[type="submit"]');
        form.dataset.armed = '1';
        if (button) {
            button.dataset.label = button.textContent;
            button.textContent = 'متأكد؟';
            button.classList.add('is-armed');
            button.title = form.dataset.confirm;
        }
        setTimeout(function () {
            form.dataset.armed = '';
            if (button) {
                button.textContent = button.dataset.label;
                button.classList.remove('is-armed');
            }
        }, 3500);
    }, true);

    /* ٨) نفضل في نفس مكان الصفحة بعد أي فورم (من غير ما نطلع لفوق) */
    document.addEventListener('submit', function (event) {
        if (!event.defaultPrevented) {
            try { sessionStorage.setItem('yawmi:scroll', JSON.stringify({ y: window.scrollY, t: Date.now() })); } catch (e) {}
        }
    });
    try {
        var saved = JSON.parse(sessionStorage.getItem('yawmi:scroll') || 'null');
        sessionStorage.removeItem('yawmi:scroll');
        if (saved && Date.now() - saved.t < 15000) {
            window.scrollTo(0, saved.y);
        }
    } catch (e) {}

    /* ٩) رسالة النجاح بتختفي لوحدها */
    var flash = document.querySelector('[data-flash]');
    if (flash) {
        setTimeout(function () { flash.classList.add('is-hiding'); }, 3500);
        setTimeout(function () { flash.remove(); }, 4200);
    }

    tickClock();
    tickMarker();
    tickTimer();
    setInterval(tickClock, 1000);
    setInterval(tickMarker, 20000);
    setInterval(tickTimer, 1000);
})();
