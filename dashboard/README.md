# مساحتي — لوحة يومية شخصية (Laravel 13 + Blade)

لوحة يوم بالعربي، RTL حقيقي، مبنية على تصميم الاسكرين شوت اللي بعتّه — بس كل حاجة فيها
بتتقرا وتتكتب في الداتابيز، مش واجهة ثابتة.

- **Laravel 13** (`laravel/framework: ^13.0`) على **PHP 8.3**
- **Blade** + ملف CSS واحد مكتوب بالإيد + ملف JS صغير (فانيلا)
- **مفيش** Livewire ولا Inertia ولا Alpine ولا Tailwind ولا jQuery ولا Vite

---

## التشغيل (٥ أوامر)

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed      # بيعمل الداتابيز ويحط بيانات تجريبية معقولة
php artisan serve               # http://127.0.0.1:8000
```

لو `database/database.sqlite` مش موجود:

```bash
touch database/database.sqlite
```

المشروع بيستخدم SQLite افتراضيًا (`DB_CONNECTION=sqlite` في `.env.example`)، فمش محتاج
تشغّل MySQL. لو عايز MySQL: غيّر بيانات `DB_*` في `.env` وشغّل `php artisan migrate --seed`.

**التوقيت:** `config/app.php` فيه `timezone => Africa/Cairo` و `locale => ar`، فالساعة
والتواريخ وأسماء الشهور كلها بالعربي على توقيت القاهرة.

---

## اللي بيشتغل فعلاً (مش شكل)

| الحاجة | المكان |
|---|---|
| تعديل تاسك (خلص / رجّع) | `PATCH /tasks/{task}/toggle` |
| إضافة تاسك من الفورم | `POST /tasks` |
| شيك ليست «بداية اليوم» (تعديل + إضافة بند) | `PATCH /checklist/{item}/toggle` · `POST /checklist` |
| عداد المية (+ / −) بـ fetch من غير reload | `POST /counter/water` |
| التايمر (تشغيل / إيقاف / تصفير) | `POST /timer/{start\|stop\|reset}` |
| «إبدأ يومي»: بيولّد بلوكات رسمة اليوم + الشيك ليست + العدادات من قالب واحد | `POST /day/start` |
| ملاحظات النهارده (حفظ + حفظ تلقائي أثناء الكتابة) | `POST /notes` · `POST /notes/autosave` |
| تقويم الشهر (تنقّل بين الشهور) | `GET /?month=2026-11` |
| سكور اليوم والسلسلة والسكور الأسبوعي | بتتحسب من نفس البيانات وتتخزن في `daily_logs` |

اللي **مش** موجود بشكل مقصود: تسجيل صوتي (الزر موجود ومعطّل وبمكتوب عليه «مش متاح في
النسخة دي»)، وتسجيل دخول/أكتر من مستخدم — الأعمدة `user_id` موجودة في كل الجداول
والخدمة فيها `userId()` واحدة بترجّع `null`، فلما تضيف auth بتخليها `auth()->id()`
وتفلتر بيها.

---

## الداتابيز

```
categories      ٨ أقسام (مساحتي، الأهداف، الشهر، الصحة، التطوير، الشغل، الفلوس، السجل)
tasks           التاسكات: تاريخ استحقاق + وقت + أولوية + خلص/لسه
checklist_items بنود «بداية اليوم» (لكل يوم)
routines        الروتين (صباح/مساء) + routine_checks (مين اتعمل في أي يوم)
day_blocks      بلوكات رسمة اليوم (من دقيقة كام لدقيقة كام + نوع + لون)
day_counters    عدادات اليوم: المية والتايمر (صف واحد لكل مفتاح في اليوم)
notes           ملاحظات الروتين + المثبت
goals           أهداف الشهر/الربع/السنة
daily_logs      سكور كل يوم (أساس السلسلة والسكور الأسبوعي)
```

الـ seeder (`database/seeders/DashboardSeeder.php`) بيحط بيانات قريبة من الواقع:
٧ تاسكات النهارده (اتنين خلصوا)، ٩ بلوكات في رسمة اليوم، ٦ بنود روتين، ٥ أهداف،
وملاحظات، وسجل ٥ أيام فاتوا — عشان اللوحة تطلع مليانة من أول تشغيل.

---

## الشكل

- `dir="rtl"` على `<html>` + خصائص منطقية (`inset-inline-start`، `margin-inline-start`)
  — مفيش `float: left` ولا `transform: scaleX(-1)`.
- **أرقام عربية-هندية** في كل حاجة بتظهر للمستخدم (`ar_num()` في `app/Support/helpers.php`).
- **أيقونات SVG مضمّنة** (`resources/views/components/icon.blade.php`) وصور الأقسام
  **رسومات SVG** (`components/scene.blade.php`) — صفر ملفات صور وصفر طلبات زيادة.
- الخط: `Noto Kufi Arabic` ثم `Cairo` ثم `Tajawal` (خطوط النظام، مفيش طلب خارجي).
- اسم البراند وبداية اليوم وهدف المية وألوان بلوكات اليوم كلهم في `config/dashboard.php`
  — غيّر الاسم من `brand` ومش هتلمس أي Blade.

---

## الأداء (اللي اتعمل بالظبط، وليه)

1. **فهارس على الأعمدة اللي بتتقرا فعلاً**: `tasks(due_date, is_done)`،
   `tasks(category_id, is_done)`، `tasks(user_id, due_date)`، `checklist_items(day, position)`،
   `day_blocks(day, start_minute)`، `day_counters` unique `(day, key)`،
   `notes(kind, is_pinned)`، `notes(updated_at)`، `goals(scope, year, month)`، `daily_logs` unique `(day)`.
2. **مقارنة تواريخ على العمود نفسه** (`where('due_date', '2026-12-06')`) مش `whereDate()`
   — `whereDate` بيلف العمود في دالة فالفهرس بيتلغى.
   (ومشان كده فيه `app/Models/Concerns/DateOnly.php`: في SQLite لو استخدمت cast `date`
   عادي، لارافيل بيخزّن `2026-12-06 00:00:00` والمقارنة بتفشل — الـ trait بيخزّن اليوم بس.)
3. **استعلام واحد لكل كارت، مش لكل صف**:
   - الأقسام: استعلام واحد `GROUP BY category_id` مع `SUM(CASE WHEN is_done …)`.
   - التاسكات: استعلام واحد، والأقسام بتتربط من الكوليكشن المحمّل (`setRelation`) بدل lazy load.
   - الروتين: استعلام واحد بـ `withExists` بدل استعلام لكل روتين.
   - المثبت + ملاحظة النهارده: استعلام واحد بـ `orWhere`.
   - «آخر تعديل»: استعلام واحد بـ `UNION ALL` على ٣ جداول.
   - التقويم: استعلامين مجمّعين للشهر كله (مش ٣٠ يوم × ٢).
   - السكور والسلسلة والسكور الأسبوعي: بيتحسبوا من نفس البيانات المحمّلة — **صفر** استعلامات زيادة.
4. **كاش ٥ دقايق** على الأقسام والتقويم (`config/dashboard.php => cache_ttl`)،
   والكاش بيتفضّى تلقائيًا لما أي تاسك يتعدّل (`syncTodayScore`).
   بنكاش **مصفوفات** مش موديلز عشان الـ unserialize يبقى أرخص.
5. **صفر N+1**: مفيش أي `->relation` جوه loop، وكل العلاقات اللي في الـ Blade محمّلة مقدمًا.
6. **الأصول**: CSS واحد (~600 سطر، مفيش framework)، JS واحد (~170 سطر)، أيقونات وصور SVG
   مضمّنة → مفيش أي طلب شبكة للأصول غير الملفين دول.

### الأرقام (مقاسة، مش تقديرية)

```bash
php artisan dashboard:perf
```

```
قبل (N+1، من غير كاش):      159 استعلام — 2.9 ms
بعد (كاش بارد):             17 استعلام — 1.8 ms
بعد (كاش دافي):             12 استعلام — 0.5 ms
```

«قبل» هو `app/Support/NaiveDashboard.php`: نفس اللوحة بأسلوب استعلام-جوه-loop، من غير
كاش ولا eager loading (موجود للقياس بس، مش مستخدم في التطبيق).

وفي اختبار بيتأكد إن اللوحة مش بتعدّي ١٥ استعلام:

```bash
php artisan test
```

---

## الهيكل

```
app/
  Http/Controllers/     DashboardController + ٥ كنترولرز صغيرين للأكشنز
  Models/               Category, Task, ChecklistItem, Routine, RoutineCheck,
                        DayBlock, DayCounter, Note, Goal, DailyLog
  Models/Concerns/      DateOnly (تخزين أعمدة date كـ Y-m-d)
  Services/             DashboardService (كل بيانات اللوحة) · DayPlanner (قالب اليوم)
  Support/              helpers.php (ar_num, ar_time, ar_day, minutes_label…) · NaiveDashboard
  Console/Commands/     DashboardPerf
database/migrations/    ٨ ملفات (categories, tasks, checklist, routines, day, notes, goals, logs)
database/seeders/       DashboardSeeder
resources/views/
  layouts/app.blade.php
  dashboard/index.blade.php
  partials/             ticker · header · footer · sidebar/{clock,calendar,checklist}
                        dashboard/{toolbar,stats,timer,categories,category-card,timeline,routine,pinned}
  components/           icon.blade.php · scene.blade.php
public/css/app.css      كل الستايل
public/js/app.js        الساعة · علامة «دلوقتي» · التايمر · عداد المية · الحفظ التلقائي
```

---

## ملاحظات صغيرة

- زر «شارك حاجة» بيفتح واتساب برسالة فيها سكور النهارده — مفيش أي إرسال تلقائي.
- «تسجيل صوتي» معطّل بشكل واضح، مش زر بيعمل نفسه شغال.
- التصميم متجاوب: تحت ١١٨٠ بكسل الأقسام بتبقى عمودين، وتحت ٩٠٠ بكسل السايدبار بينزل تحت.
