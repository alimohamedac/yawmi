<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

/**
 * عمل/تحديث حساب صاحب اللوحة من السيرفر:
 *   php artisan yawmi:user you@example.com --name="علي محمد"
 * الباسورد بيتسأل عنه مخفي (مش بيتكتب في الـ history).
 */
class CreateUser extends Command
{
    protected $signature = 'yawmi:user {email} {--name= : الاسم اللي بيظهر في اللوحة} {--password= : (اختياري) للسكريبتات بس}';

    protected $description = 'عمل أو تحديث حساب الدخول للوحة';

    public function handle(): int
    {
        $email = strtolower(trim((string) $this->argument('email')));
        $user = User::query()->where('email', $email)->first();

        $name = $this->option('name') ?: ($user?->name ?? $this->ask('الاسم'));
        $password = $this->option('password') ?: $this->secret('الباسورد (٨ حروف على الأقل)');

        $validator = Validator::make(compact('email', 'name', 'password'), [
            'email' => ['required', 'email', 'max:190'],
            'name' => ['required', 'string', 'max:60'],
            'password' => ['required', 'string', 'min:8', 'max:190'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = User::query()->updateOrCreate(['email' => $email], ['name' => $name, 'password' => $password]);

        $this->info(($user->wasRecentlyCreated ? 'Created' : 'Updated')." user #{$user->id} <{$email}>.");

        return self::SUCCESS;
    }
}
