# تركيب المكتب في لارافيل

الفولدر ده موقع ستاتيك بيشتغل لوحده (افتح `index.html` وخلاص، من غير build ولا أي مكتبة خارجية).
الملفات:

```
index.html      الصفحة
styles.css      التنسيق
app.js          الرسم والحركة والواجهة (ملف واحد)
mock-data.js    داتا تجريبية بشكل الـ API بالظبط
api-response.example.json   نفس الداتا كـ JSON صافي (شكل الرد المطلوب)
PROMPT.md       برومبت جاهز لأي أداة برمجة تكمّل جانب لارافيل
```

---

## 1) الملفات تروح فين

| الملف | مكانه في لارافيل |
|---|---|
| `index.html` | `resources/views/office/index.blade.php` |
| `styles.css` | `public/vendor/office/styles.css` |
| `app.js` | `public/vendor/office/app.js` |
| `mock-data.js` | مش بيروح السيرفر. للتطوير المحلي بس. |
| `api-response.example.json` | مرجع للشكل، مش بيتحمّل. |

لو بتستخدم Vite، بدل `public/vendor` حطهم في `resources/css` و `resources/js` واستدعيهم بـ `@vite`. لكن أبسط حاجة (ومن غير build) إنك تسيبهم في `public/vendor/office/`.

### تعديلات صغيرة على البلِيد

في `index.html` بدّل الروابط دي:

```html
<link rel="stylesheet" href="{{ asset('vendor/office/styles.css') }}">
...
<script src="{{ asset('vendor/office/app.js') }}"></script>
```

واحذف سطر `<script src="mock-data.js"></script>` (الـ API هو اللي هيجيب الداتا).
وحط قبل `app.js` سطر الإعداد:

```blade
<script>
  window.YAWMY_CONFIG = {
    endpoint: "{{ url('/api/office') }}",
    pollMs: 6000,
    tokenMeta: "office-token"
  };
</script>
```

ولو الـ API محمي بتوكن، ضيف في `<head>`:

```blade
<meta name="office-token" content="{{ session('office_token') }}">
```

> `app.js` بيقرا `YAWMY_CONFIG.endpoint`. لو لقيته فاضي بيلجأ لـ `window.YAWMY_DATA` (الموك).
> يعني تقدر تسيب الموك شغال لحد ما الـ API يخلص، وبعدها تحط الرابط بس.

---

## 2) شكل الـ endpoint

```
GET /api/office
```

بيرجّع JSON واحد فيه كل حاجة الصفحة محتاجاها (شوف `api-response.example.json`):

```json
{
  "version": 1,
  "generated_at": "2026-12-09T23:10:00+02:00",
  "owner": { "id": "ali", "name": "علي", "initials": "ع", "color": "#f2a44a" },
  "workers": [
    {
      "id": "w1",
      "name": "علي",
      "role": "تفريغ الكلام",
      "role_key": "transcribe",
      "desk_index": 0,
      "shirt": "#4fa3d1",
      "pants": "#2f3d4d",
      "skin": "#e8b48c",
      "hair": "#2b2b33",
      "idle_line": "بيسمع الويس نوت للمرة العاشرة",
      "work_line": "بيحوّل الكلام"
    }
  ],
  "tasks": [
    {
      "id": "t1",
      "title": "تفريغ ريل المطعم اللي بعته",
      "kind": "agent",
      "role_key": "transcribe",
      "source": "whatsapp",
      "status": "working",
      "assignment": "auto",
      "assignee": "w1",
      "progress": 0.42,
      "duration": 34,
      "created_at": "2026-12-09T22:41:00+02:00",
      "done_at": null,
      "note": null
    }
  ]
}
```

### معنى الحقول

**workers[]**

| الحقل | لزمته |
|---|---|
| `id` | معرّف ثابت |
| `name` | اسم الشخص اللي فوق دمه |
| `role` | اسم الشغل بالعربي (بيظهر في الرف) |
| `role_key` | `transcribe` / `separate` / `write` / `analyze` / `edit` / `carousel` / `thumbnail` / `publish` |
| `desk_index` | `0..9` — الصف الأول `0-4`، التاني `5-9`. سيبه `null` لو الموظف لسه من غير مكتب |
| `shirt` `pants` `skin` `hair` | ألوان الشخص (hex) |
| `idle_line` | الجملة اللي بتظهر وهو في الاستراحة |
| `work_line` | الجملة اللي بتظهر وهو شغال |

**tasks[]**

| الحقل | القيم |
|---|---|
| `kind` | `agent` (المساعد ينفذها) أو `self` (انت اللي هتعملها بأدواتك بره) |
| `status` | `waiting` / `working` / `done` |
| `assignment` | `auto` (توزيع تلقائي) أو `manual` (حددت الموظف بنفسك) |
| `assignee` | id الموظف أو `null` |
| `source` | `telegram` / `whatsapp` / `manual` — المهمة جاية منين |
| `progress` | `0..1` — بيظهر في الشريط تحت اسم الموظف وفي الكارت |
| `duration` | ثواني الشغل المتوقعة (الصفحة بتحسب بيها البروجرس لوحدها) |

> الصفحة مش بتفترض قناة واحدة. `source` بيظهر كـ شيب في الكارت، وأي قيمة جديدة بتطلع زي ما هي.

### ترتيب المكتب (أهم جزء)

الصفحة مش محتاجة تعرف تفاصيل الشغل. هي بس محتاجة:

1. كل موظف معاه `desk_index` — ده اللي بيحدد مكتبه.
2. كل مهمة معاها `status` و `assignee`.
3. **الموظف اللي معاه مهمة `working` بيقعد على مكتبه.** اللي مفيش معاه حاجة بينزل الاستراحة ويلعب أو ياخد قهوة.

يعني لو عايز فلان يروح الاستراحة: خلي مفيش مهمة `working` مسندة ليه. مفيش أي أمر حركة تاني.

### المكاتب الفاضية

فيه 10 مكاتب و8 موظفين. المكتبين الفاضيين (`desk_index` 8 و9) بيستنوا حد جديد.
لو وصلت مهمة بتخصص مفيش له موظف (`role_key` غريب)، الصفحة بتوظّف حد جديد لوحدها على أول مكتب فاضي وتنزّل اسمه. لو مش عايز السلوك ده، خلي الـ API مايبعتش `role_key` غير للتخصصات الثمانية المعروفة.

---

## 3) جدول المهام

```php
// database/migrations/xxxx_create_tasks_table.php
Schema::create('tasks', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->enum('kind', ['agent', 'self'])->default('agent');
    $table->string('role_key')->nullable();
    $table->enum('source', ['telegram', 'whatsapp', 'manual'])->default('manual');
    $table->enum('status', ['waiting', 'working', 'done'])->default('waiting');
    $table->enum('assignment', ['auto', 'manual'])->default('auto');
    $table->foreignId('worker_id')->nullable()->constrained('workers')->nullOnDelete();
    $table->float('progress')->default(0);
    $table->unsignedInteger('duration')->nullable();
    $table->text('note')->nullable();
    $table->timestamp('done_at')->nullable();
    $table->timestamps();
});
```

وجداول مساعدة (اختيارية في أول نسخة):

```php
Schema::create('workers', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('role');
    $table->string('role_key');
    $table->unsignedTinyInteger('desk_index')->nullable();
    $table->string('shirt', 7)->default('#4fa3d1');
    $table->string('pants', 7)->default('#33323c');
    $table->string('skin', 7)->default('#e8b48c');
    $table->string('hair', 7)->default('#2b2b33');
    $table->string('idle_line')->nullable();
    $table->string('work_line')->nullable();
    $table->timestamps();
});
```

---

## 4) الكنترولر

```php
// app/Http/Controllers/OfficeController.php
namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Worker;

class OfficeController extends Controller
{
    public function index()
    {
        return response()->json([
            'version'      => 1,
            'generated_at' => now()->toIso8601String(),
            'owner'        => ['id' => 'ali', 'name' => 'علي', 'initials' => 'ع', 'color' => '#f2a44a'],
            'workers'      => Worker::orderBy('desk_index')->get()->map(fn ($w) => [
                'id'         => 'w' . $w->id,
                'name'       => $w->name,
                'role'       => $w->role,
                'role_key'   => $w->role_key,
                'desk_index' => $w->desk_index,
                'shirt'      => $w->shirt,
                'pants'      => $w->pants,
                'skin'       => $w->skin,
                'hair'       => $w->hair,
                'idle_line'  => $w->idle_line,
                'work_line'  => $w->work_line,
            ]),
            'tasks'        => Task::with('worker')->latest()->get()->map(fn ($t) => [
                'id'         => 't' . $t->id,
                'title'      => $t->title,
                'kind'       => $t->kind,
                'role_key'   => $t->role_key,
                'source'     => $t->source,
                'status'     => $t->status,
                'assignment' => $t->assignment,
                'assignee'   => $t->worker_id ? 'w' . $t->worker_id : null,
                'progress'   => (float) $t->progress,
                'duration'   => $t->duration,
                'created_at' => $t->created_at->toIso8601String(),
                'done_at'    => optional($t->done_at)->toIso8601String(),
                'note'       => $t->note,
            ]),
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }
}
```

> `JSON_UNESCAPED_UNICODE` مهم عشان العربي يرجع مقروء.

الراوت:

```php
// routes/api.php
Route::get('/office', [OfficeController::class, 'index']);           // الصفحة بتقرا
Route::post('/office/tasks', [OfficeController::class, 'store']);    // إضافة مهمة من الصفحة
Route::patch('/office/tasks/{task}', [OfficeController::class, 'update']); // تغيير الحالة
```

---

## 5) الصفحة بتكتب إيه (لو عايز تكمّل الحلقة)

النسخة الحالية بتقرا بس. لو عايز الصفحة تضيف مهام أو تقفل مهمة، لازم تضيف في `app.js`:

```js
fetch(cfg.endpoint + '/tasks', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
  body: JSON.stringify({ title, kind, worker_id })
});
```

والـ CSRF: لو الراوت في `web.php` لازم توكن. لو في `api.php` مفيش CSRF (استخدم Sanctum أو توكن بسيط).
سهّلها: خلي الـ POST في `api.php` ورا `auth:sanctum`.

---

## 6) ملاحظات

- الصفحة بتسأل الـ API كل `pollMs` (افتراضي 6 ثواني). متقللهاش أوي عشان ما تضربش السيرفر.
- الأسماء والألوان جاية من الـ API، فتقدر تغيّر فريقك من غير ما تلمس الكود.
- الخط: الصفحة بتستخدم خطوط النظام (`Noto Sans Arabic`, `Segoe UI`, `Tahoma`). مفيش خط خارجي محمّل. لو عايز خط مخصوص حط `@font-face` في `styles.css` مع ملف الخط في نفس الفولدر.
