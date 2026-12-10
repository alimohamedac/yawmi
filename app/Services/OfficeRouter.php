<?php

namespace App\Services;

use App\Models\Worker;

/**
 * بيقرر كل مهمة تروح لأنهي سب-إيجنت (موظف في المكتب).
 * القواعد كلها في config/office.php — نفس القواعد بتتبعت للواجهة عشان التخمين يبقى واحد.
 */
class OfficeRouter
{
    /** @return array<string, array{label: string, keywords: list<string>}> */
    public function roles(): array
    {
        return config('office.roles', []);
    }

    public function isRole(?string $key): bool
    {
        return $key !== null && array_key_exists($key, $this->roles());
    }

    /** التخصص من العنوان: الكلمة اللي بتيجي الأول في العنوان بتكسب، ولو مفيش → fallback */
    public function roleFor(string $title): string
    {
        $haystack = mb_strtolower($title);
        $best = null;
        $bestPos = PHP_INT_MAX;

        foreach ($this->roles() as $key => $role) {
            foreach ($role['keywords'] ?? [] as $word) {
                $pos = mb_strpos($haystack, mb_strtolower($word));
                if ($pos !== false && $pos < $bestPos) {
                    [$best, $bestPos] = [$key, $pos];
                }
            }
        }

        return $best ?? (string) config('office.fallback_role', 'research');
    }

    /**
     * الموظف اللي ياخد المهمة: صاحب نفس التخصص وعليه أقل شغل مفتوح.
     * لو مفيش حد بالتخصص ده → null (والواجهة بتعيّن حد جديد على مكتب فاضي).
     */
    public function workerFor(string $roleKey): ?Worker
    {
        return Worker::query()
            ->where('role_key', $roleKey)
            ->withCount(['tasks as open_tasks' => fn ($q) => $q->where('status', '!=', 'done')])
            ->orderBy('open_tasks')
            ->orderBy('id')
            ->first();
    }

    /** للواجهة: {role_key: [كلمات]} عشان التخمين الفوري قبل رد السيرفر */
    public function keywordsForClient(): array
    {
        return array_map(fn (array $r) => array_values($r['keywords'] ?? []), $this->roles());
    }
}
