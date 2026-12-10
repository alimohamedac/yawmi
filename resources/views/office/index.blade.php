<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>يومي — المكتب</title>
<meta name="office-token" content="{{ $officeToken ?? '' }}">
<link rel="stylesheet" href="{{ asset('vendor/office/styles.css') }}?v={{ filemtime(public_path('vendor/office/styles.css')) }}" />
</head>
<body>

<header class="topbar">
  <div class="brand">
    <div class="logo" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
    <div class="brand-text">
      <h1>يومي</h1>
      <p>مكتب الشغل</p>
    </div>
  </div>

  <div class="counters" id="counters">
    <div class="counter is-working" data-key="working">
      <span class="cnt-num" id="cnt-working">0</span>
      <span class="cnt-lbl">شغالين</span>
    </div>
    <div class="counter is-queued" data-key="queued">
      <span class="cnt-num" id="cnt-queued">0</span>
      <span class="cnt-lbl">في الطابور</span>
    </div>
    <div class="counter is-done" data-key="done">
      <span class="cnt-num" id="cnt-done">0</span>
      <span class="cnt-lbl">خلصوا</span>
    </div>
  </div>

  <div class="topbar-end">
    <div class="now" id="now">--:--</div>
  </div>
</header>

<main class="layout">

  <section class="stage-wrap">
    <div class="stage" id="stage">
      <canvas id="office" width="800" height="480" aria-label="مكتب يومي"></canvas>
      <div class="labels" id="labels" aria-hidden="true"></div>
      <div class="zones" aria-hidden="true">
        <span class="zone" style="left:23%;top:71%">الاستراحة</span>
        <span class="zone" style="left:82%;top:31%">غرفة الاجتماعات</span>
        <span class="zone" style="left:77%;top:71%">الألعاب</span>
      </div>
      <div class="toast" id="toast" role="status" aria-live="polite"></div>
    </div>
    <p class="stage-hint">اللي معاه شغل قاعد على مكتبه. اللي مفيش معاه حاجة نزل الاستراحة.</p>
  </section>

  <aside class="shelf">
    <div class="shelf-head">
      <h2>رف المهام</h2>
      <div class="tabs" id="tabs">
        <button class="tab is-on" data-filter="all">الكل</button>
        <button class="tab" data-filter="working">شغال</button>
        <button class="tab" data-filter="waiting">طابور</button>
        <button class="tab" data-filter="done">خلص</button>
      </div>
    </div>

    <form class="composer" id="composer" autocomplete="off">
      <input class="c-title" id="c-title" type="text" placeholder="اكتب مهمة جديدة…" maxlength="70" />
      <div class="c-row">
        <div class="seg" id="c-kind" role="group" aria-label="مين ينفذها">
          <button type="button" class="seg-btn is-on" data-kind="agent">المساعد</button>
          <button type="button" class="seg-btn" data-kind="self">أنا</button>
        </div>
        <select class="c-who" id="c-who" aria-label="مين يعملها">
          <option value="">توزيع تلقائي</option>
        </select>
        <button class="c-add" type="submit" title="ضيف مهمة">+ ضيف</button>
      </div>
    </form>

    <div class="task-list" id="task-list"></div>
    <div class="shelf-foot" id="shelf-foot"></div>
  </aside>

</main>

<script>
  window.YAWMY_CONFIG = {
    endpoint: "{{ url('/api/office') }}",
    pollMs: 6000,
    tokenMeta: "office-token",
    authHeader: "Authorization",
    authScheme: "Bearer",
    tasksPath: "/api/office/tasks",
    taskPath: "/api/office/tasks/{id}",
    roleKeywords: @json($roleKeywords ?? [], JSON_UNESCAPED_UNICODE),
    fallbackRole: @json(config('office.fallback_role'))
  };
</script>
<script src="{{ asset('vendor/office/app.js') }}?v={{ filemtime(public_path('vendor/office/app.js')) }}"></script>
</body>
</html>
