<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

/**
 * توكن ثابت للتولز اللي بتكتب مهام في المكتب:
 *   php artisan yawmi:office-token you@example.com
 * بيطبع التوكن مرة واحدة بس (المتخزن sha256). تشغيله تاني بيلغي القديم.
 *   php artisan yawmi:office-token you@example.com --revoke
 */
class OfficeToken extends Command
{
    protected $signature = 'yawmi:office-token {email} {--revoke : إلغاء التوكن من غير عمل جديد}';

    protected $description = 'عمل (أو إلغاء) توكن API ثابت للتولز اللي بتبعت مهام للمكتب';

    public function handle(): int
    {
        $user = User::query()->where('email', strtolower(trim((string) $this->argument('email'))))->first();

        if (! $user) {
            $this->error('مفيش حساب بالإيميل ده.');

            return self::FAILURE;
        }

        if ($this->option('revoke')) {
            $user->forceFill(['office_api_token' => null])->save();
            $this->info('التوكن اتلغى.');

            return self::SUCCESS;
        }

        $token = 'yo_'.Str::random(48);
        $user->forceFill(['office_api_token' => hash('sha256', $token)])->save();

        $this->line('احفظه دلوقتي — مش هيظهر تاني:');
        $this->line($token);
        $this->newLine();
        $this->line('مثال:');
        $this->line('  curl -X POST '.url('/api/office/tasks').' \\');
        $this->line('    -H "Authorization: Bearer '.$token.'" -H "Content-Type: application/json" \\');
        $this->line('    -d \'{"title":"كاروسيل عن العروض","source":"telegram"}\'');

        return self::SUCCESS;
    }
}
