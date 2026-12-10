<?php

namespace Database\Seeders;

use App\Models\OfficeTask;
use App\Models\Worker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * موظفين المكتب (سب-إيجنت لكل تخصص في config/office.php، مكاتب 0..9) + مهام تجريبية.
 * أول ٨ نفس api-response.example.json بالظبط. المهام التجريبية مش بتنزل على production.
 */
class OfficeSeeder extends Seeder
{
    public const WORKERS = [
            ['name' => 'علي', 'role' => 'تفريغ الكلام', 'role_key' => 'transcribe', 'desk_index' => 0, 'shirt' => '#4fa3d1', 'pants' => '#2f3d4d', 'skin' => '#e8b48c', 'hair' => '#2b2b33', 'idle_line' => 'بيسمع الويس نوت للمرة العاشرة', 'work_line' => 'بيحوّل الكلام'],
            ['name' => 'أحمد', 'role' => 'فصل الأصوات', 'role_key' => 'separate', 'desk_index' => 1, 'shirt' => '#a98be0', 'pants' => '#3a3350', 'skin' => '#c98f68', 'hair' => '#1f1b22', 'idle_line' => 'بيقول للصوت انت لوحدك', 'work_line' => 'بيفصل الأصوات'],
            ['name' => 'ليلى', 'role' => 'الكتابة', 'role_key' => 'write', 'desk_index' => 2, 'shirt' => '#f2a44a', 'pants' => '#4a3524', 'skin' => '#f2c9a4', 'hair' => '#6b4423', 'idle_line' => 'بيكتب سطر ويمسحه', 'work_line' => 'بيكتب السكريبت'],
            ['name' => 'منة', 'role' => 'التحليل', 'role_key' => 'analyze', 'desk_index' => 3, 'shirt' => '#5fd0c2', 'pants' => '#25403d', 'skin' => '#e8b48c', 'hair' => '#2b2b33', 'idle_line' => 'بيعد الأرقام ويطلع عينه', 'work_line' => 'بيحلّل الأرقام'],
            ['name' => 'حسام', 'role' => 'المونتاج', 'role_key' => 'edit', 'desk_index' => 4, 'shirt' => '#e2645a', 'pants' => '#3d2a2a', 'skin' => '#c98f68', 'hair' => '#141118', 'idle_line' => 'بيقص في الفيديو وبيقطع في أعصابه', 'work_line' => 'بيقصر الفيديو'],
            ['name' => 'ياسمين', 'role' => 'تصميم الكاروسيل', 'role_key' => 'carousel', 'desk_index' => 5, 'shirt' => '#8bc46a', 'pants' => '#2c3a26', 'skin' => '#f2c9a4', 'hair' => '#4a2f1e', 'idle_line' => 'بيظبط المسافات بين السلايدات', 'work_line' => 'بيعمل كاروسيل'],
            ['name' => 'كريم', 'role' => 'تصميم الثمبنيل', 'role_key' => 'thumbnail', 'desk_index' => 6, 'shirt' => '#f06d9b', 'pants' => '#3d2330', 'skin' => '#e8b48c', 'hair' => '#22161c', 'idle_line' => 'بيجرّب لون تاني للثمبنيل', 'work_line' => 'بيصمّم الثمبنيل'],
            ['name' => 'سلمى', 'role' => 'النشر', 'role_key' => 'publish', 'desk_index' => 7, 'shirt' => '#7f9de0', 'pants' => '#2a3347', 'skin' => '#c98f68', 'hair' => '#2b2b33', 'idle_line' => 'بيستنى الوقت المناسب للنشر', 'work_line' => 'بيرفع الريل'],
            ['name' => 'عمر', 'role' => 'المتجر', 'role_key' => 'ecommerce', 'desk_index' => 8, 'shirt' => '#e0b44a', 'pants' => '#3a3224', 'skin' => '#e8b48c', 'hair' => '#2b2b33', 'idle_line' => 'بيعدّ الأوردرات اللي جاية', 'work_line' => 'بيظبط المتجر'],
            ['name' => 'نور', 'role' => 'البحث والمهام العامة', 'role_key' => 'research', 'desk_index' => 9, 'shirt' => '#6cc0e0', 'pants' => '#263a47', 'skin' => '#c98f68', 'hair' => '#1f1b22', 'idle_line' => 'بيقرا كل حاجة على النت', 'work_line' => 'بيدوّر ويجمّع'],
    ];

    /** 'worker' = رقم الموظف في WORKERS (من 1) أو null */
    public const TASKS = [
            ['title' => 'تفريغ ريل المطعم اللي بعته', 'kind' => 'agent', 'role_key' => 'transcribe', 'source' => 'whatsapp', 'status' => 'working', 'assignment' => 'auto', 'progress' => 0.42, 'duration' => 34, 'created_at' => '2026-12-09T22:41:00+02:00', 'done_at' => null, 'note' => null, 'worker' => 1],
            ['title' => 'فصل صوت المقابلة عن المزيكا', 'kind' => 'agent', 'role_key' => 'separate', 'source' => 'telegram', 'status' => 'working', 'assignment' => 'manual', 'progress' => 0.18, 'duration' => 46, 'created_at' => '2026-12-09T22:52:00+02:00', 'done_at' => null, 'note' => null, 'worker' => 2],
            ['title' => 'سكريبت ٣ ريلز لسيرفورا', 'kind' => 'agent', 'role_key' => 'write', 'source' => 'whatsapp', 'status' => 'working', 'assignment' => 'auto', 'progress' => 0.66, 'duration' => 40, 'created_at' => '2026-12-09T22:30:00+02:00', 'done_at' => null, 'note' => null, 'worker' => 3],
            ['title' => 'مونتاج ريل الألومنيوم — نسخة ٢', 'kind' => 'agent', 'role_key' => 'edit', 'source' => 'telegram', 'status' => 'working', 'assignment' => 'manual', 'progress' => 0.3, 'duration' => 52, 'created_at' => '2026-12-09T22:58:00+02:00', 'done_at' => null, 'note' => null, 'worker' => 5],
            ['title' => 'كاروسيل ٦ سلايدات عن الأسعار', 'kind' => 'agent', 'role_key' => 'carousel', 'source' => 'telegram', 'status' => 'waiting', 'assignment' => 'auto', 'progress' => 0, 'duration' => 38, 'created_at' => '2026-12-09T23:02:00+02:00', 'done_at' => null, 'note' => null, 'worker' => null],
            ['title' => 'ثمبنيل الريل الجديد', 'kind' => 'agent', 'role_key' => 'thumbnail', 'source' => 'whatsapp', 'status' => 'waiting', 'assignment' => 'manual', 'progress' => 0, 'duration' => 30, 'created_at' => '2026-12-09T23:05:00+02:00', 'done_at' => null, 'note' => null, 'worker' => 7],
            ['title' => 'أراجع عقد العميل قبل ما أبعته', 'kind' => 'self', 'role_key' => null, 'source' => 'manual', 'status' => 'waiting', 'assignment' => 'auto', 'progress' => 0, 'duration' => null, 'created_at' => '2026-12-09T22:20:00+02:00', 'done_at' => null, 'note' => 'مستنية عليك انت', 'worker' => null],
            ['title' => 'أجهّز أسعار الباقات الجديدة', 'kind' => 'self', 'role_key' => null, 'source' => 'whatsapp', 'status' => 'waiting', 'assignment' => 'auto', 'progress' => 0, 'duration' => null, 'created_at' => '2026-12-09T21:50:00+02:00', 'done_at' => null, 'note' => 'مستنية عليك انت', 'worker' => null],
            ['title' => 'تحليل أرقام الأسبوع اللي فات', 'kind' => 'agent', 'role_key' => 'analyze', 'source' => 'telegram', 'status' => 'done', 'assignment' => 'auto', 'progress' => 1, 'duration' => 44, 'created_at' => '2026-12-09T21:30:00+02:00', 'done_at' => '2026-12-09T22:14:00+02:00', 'note' => null, 'worker' => 4],
            ['title' => 'نشر ريل المطعم على الصفحة', 'kind' => 'agent', 'role_key' => 'publish', 'source' => 'whatsapp', 'status' => 'done', 'assignment' => 'auto', 'progress' => 1, 'duration' => 26, 'created_at' => '2026-12-09T21:00:00+02:00', 'done_at' => '2026-12-09T21:26:00+02:00', 'note' => null, 'worker' => 8],
    ];

    public function run(): void
    {
        $ids = [];
        foreach (self::WORKERS as $i => $worker) {
            $ids[$i + 1] = Worker::updateOrCreate(['role_key' => $worker['role_key']], $worker)->id;
        }

        if (app()->isProduction() || OfficeTask::query()->exists()) {
            return;
        }

        $tz = config('app.timezone');
        foreach (self::TASKS as $row) {
            $task = new OfficeTask(collect($row)->except(['worker', 'created_at', 'done_at'])->all());
            $task->worker_id = $row['worker'] ? $ids[$row['worker']] : null;
            $task->done_at = $row['done_at'] ? Carbon::parse($row['done_at'])->setTimezone($tz) : null;
            $task->created_at = $task->updated_at = Carbon::parse($row['created_at'])->setTimezone($tz);
            $task->save();
        }
    }
}
