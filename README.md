# يومي (YAWMI) — لوحة يومك الشخصية (Laravel 13 + Blade)

<img src="public/brand/mark.svg" width="64" alt="يومي">

لوحة يوم بالعربي، RTL حقيقي: التاسكات، الروتين، رسمة اليوم، الأهداف، والسجل — كل حاجة
بتتقرا وتتكتب في الداتابيز. الهوية والألوان في [`docs/brand/BRAND.md`](docs/brand/BRAND.md).

- **Laravel 13** على **PHP 8.3+**
- **Blade** + ملف CSS واحد + ملف JS صغير (فانيلا) — مفيش Vite ولا npm خالص
- دخول لصاحب اللوحة بس (مفيش تسجيل حسابات من الموقع)

---

## التشغيل المحلي

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite   # لو SQLite
php artisan migrate --seed       # محلي: أقسام + بيانات تجريبية + حساب demo
php artisan serve                # http://127.0.0.1:8000
```

حساب التجربة المحلي: `demo@yawmi.test` / `password` (بيتعمل بس لما `APP_ENV` مش production).

```bash
php artisan test                 # ٢٧ تست: الدخول، كل الأكشنز، الصفحات، وعدد الاستعلامات
```

---

## الرفع على السيرفر (production)

**المتطلبات:** PHP 8.3+ (`pdo_mysql`, `mbstring`, `intl`, `openssl`)، Composer، MySQL/MariaDB، Nginx أو Apache.

```bash
git clone <repo> yawmi && cd yawmi
composer install --no-dev --optimize-autoloader
cp .env.example .env
#   عدّل .env:
#   APP_ENV=production  APP_DEBUG=false  APP_URL=https://your-domain
#   DB_CONNECTION=mysql + بيانات الداتابيز
#   SESSION_SECURE_COOKIE=true   LOG_LEVEL=warning
php artisan key:generate
php artisan migrate --force --seed        # على production: الأقسام والروتين بس، من غير بيانات تجريبية
php artisan yawmi:user you@example.com --name="اسمك"   # بيسألك عن الباسورد مخفي
php artisan optimize                       # config + routes + views cache
```

- خلّي الـ **document root** يشاور على فولدر `public/` بس.
- صلاحيات الكتابة: `storage/` و `bootstrap/cache/` لازم يبقوا writable لمستخدم السيرفر (`www-data`).
- **HTTPS** لازم (Let's Encrypt). لو ورا Cloudflare أو load balancer فعّل سطر `trustProxies` في `bootstrap/app.php`.
- مفيش queue worker ولا cron مطلوبين.

**التحديث بعد كده:**

```bash
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear && php artisan optimize
```

**نسيت الباسورد؟** `php artisan yawmi:user you@example.com` تاني وحط باسورد جديد.

**مثال Nginx:**

```nginx
server {
    server_name your-domain;
    root /var/www/yawmi/public;
    index index.php;
    location / { try_files $uri $uri/ /index.php?$query_string; }
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }
    location ~ /\.(?!well-known) { deny all; }
}
```

---

## اللي بيشتغل

| الحاجة | فين |
|---|---|
| **أي يوم**: امبارح / بكرة / أي يوم من التقويم (`/?day=2026-12-08`) — تخطط وتراجع | التولبار + التقويم |
| تاسكات: إضافة (يوم + ساعة + قسم + أهمية)، خلص/رجّع، **أجّل لبكرة**، مسح | `POST /tasks` · `PATCH /tasks/{id}/toggle\|move` · `DELETE /tasks/{id}` |
| **المتأخر**: تاسكات أيام فاتت ولسه مفتوحة بتظهر في النهارده مع «للنهارده» | قسم «متأخر» |
| الروتين: دوس عليه يتعلّم، أضف روتين، شيله | `/routines` |
| بداية اليوم (شيك ليست): إضافة، تعليم، مسح | `/checklist` |
| رسمة اليوم: إضافة بلوك (من/لـ/نوع) ومسحه، وعلامة «دلوقتي» | `/blocks` |
| «إبدأ يومي»: بيجهّز الرسمة والشيك ليست من القالب لأي يوم | `POST /day/start` |
| عداد المية + تايمر التركيز (من غير reload) | `POST /counter/water` · `POST /timer/{start\|stop\|reset}` |
| ملاحظات اليوم (حفظ تلقائي) + المثبت (ثبّت / شيل) | `/notes` |
| **صفحة لكل قسم** (متأخر / جاي / خلص) | `/c/{slug}` |
| **الأهداف**: إضافة، +/− للتقدّم، مسح | `/c/goals` |
| **السجل**: سكور آخر ٣٠ يوم، وكل يوم بيفتح لوحته | `/c/log` |
| سكور اليوم والسلسلة والسكور الأسبوعي | بيتحسبوا وبيتخزنوا في `daily_logs` |
| تقدر تضيفها للشاشة الرئيسية في الموبايل (PWA manifest + أيقونات) | `public/manifest.webmanifest` |

**الأمان:** كل الصفحات ورا `auth`، الدخول عليه حد ٥ محاولات غلط لكل إيميل+IP (١٥ دقيقة)،
CSRF على كل الفورمز، هيدرز أمان (`X-Frame-Options`, `nosniff`, `Referrer-Policy`, HSTS على HTTPS)،
`noindex` عشان جوجل ميأرشفش اللوحة، والعداد بيقبل مفاتيح معروفة بس.

**مستخدم واحد:** اللوحة معمولة لشخص واحد — أي حساب بيدخل بيشوف نفس الداتا.
الأعمدة `user_id` موجودة لو حبيت تحوّلها لأكتر من مستخدم بعدين.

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

`EssentialsSeeder` (على السيرفر) بيحط الأقسام الـ ٨ والروتين الافتراضي بس.
`DashboardSeeder` (محلي/تست بس) بيحط بيانات قريبة من الواقع:
٧ تاسكات النهارده (اتنين خلصوا)، ٩ بلوكات في رسمة اليوم، ٦ بنود روتين، ٥ أهداف،
وملاحظات، وسجل ٥ أيام فاتوا — عشان اللوحة تطلع مليانة من أول تشغيل.

---

## الشكل

- `dir="rtl"` على `<html>` + خصائص منطقية (`inset-inline-start`، `margin-inline-start`)
  — مفيش `float: left` ولا `transform: scaleX(-1)`.
- **أرقام عربية-هندية** في كل حاجة بتظهر للمستخدم (`ar_num()` في `app/Support/helpers.php`).
- **أيقونات SVG مضمّنة** (`resources/views/components/icon.blade.php`) وصور الأقسام
  **رسومات SVG** (`components/scene.blade.php`) — صفر ملفات صور وصفر طلبات زيادة.
- الخط: `Noto Kufi Arabic` من Google Fonts (ولو مش متاح: `Cairo` ثم `Tajawal` ثم خطوط النظام).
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

## المكتب (/office) — توزيع المهام على السب-إيجنتس

كل مهمة بتتكتب في المكتب (من الصفحة أو من أي تول) من غير ما تحدد مين يعملها،
السيرفر بيقرا عنوانها ويبعتها للسب-إيجنت المتخصص (المحتوى، المتجر، المونتاج، النشر، …).
القواعد كلها في `config/office.php`. عشان تضيف تصنيف جديد: ضيف سطر هناك + موظف بنفس
الـ `role_key` في `OfficeSeeder`، وبعدين `php artisan db:seed --class=OfficeSeeder`.

### ربط تول خارجية (بوت تيليجرام / واتساب / سكريبت)

```bash
php artisan yawmi:office-token you@example.com          # بيطبع توكن ثابت مرة واحدة
php artisan yawmi:office-token you@example.com --revoke # إلغاؤه
```

```bash
curl -X POST https://your-domain/api/office/tasks \
  -H "Authorization: Bearer yo_..." -H "Content-Type: application/json" \
  -d '{"title":"كاروسيل عن العروض","source":"telegram"}'
```

الحقول: `title` (مطلوب، ٧٠ حرف)، `kind` (`agent`/`self`)، `source` (`telegram`/`whatsapp`/`manual`)،
`role_key` (اختياري — لو عايز تحدد التخصص بنفسك)، `worker_id` (اختياري)، `note`.
