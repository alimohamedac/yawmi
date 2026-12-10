<?php

use App\Models\OfficeTask;
use App\Services\OfficeRouter;
use Illuminate\Database\Migrations\Migration;

/**
 * المهام اللي اتعملت قبل التوزيع على السيرفر فضلت في الطابور من غير تخصص ولا موظف
 * (والواجهة مش بتعرف تسندها لحد). بنوزّعها مرة واحدة بنفس قواعد config/office.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $router = app(OfficeRouter::class);

        OfficeTask::query()
            ->where('kind', 'agent')->where('status', 'waiting')->whereNull('worker_id')
            ->each(function (OfficeTask $task) use ($router) {
                $task->role_key ??= $router->roleFor($task->title);
                $task->worker_id = $router->workerFor($task->role_key)?->id;
                $task->save();
            });
    }

    public function down(): void
    {
        // مفيش رجوع — التوزيع مش بيمسح داتا
    }
};
