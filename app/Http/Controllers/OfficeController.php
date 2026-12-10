<?php

namespace App\Http\Controllers;

use App\Models\OfficeTask;
use App\Models\Worker;
use App\Services\OfficeRouter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** شاشة المكتب (/office) والـ API بتاعها (/api/office) */
class OfficeController extends Controller
{
    /** مرجع موظف: "w3" أو 3 */
    private const WORKER_REF = 'regex:/^w?\\d+$/';

    /** الصفحة — بتطبع توكن الـ API في <meta name="office-token"> */
    public function page(Request $request, OfficeRouter $router): View
    {
        $user = $request->user();
        $token = $request->session()->get('office_token');

        if (! $token || ! hash_equals((string) $user->office_token, hash('sha256', $token))) {
            $token = Str::random(48);
            $user->forceFill(['office_token' => hash('sha256', $token)])->save();
            $request->session()->put('office_token', $token);
        }

        return view('office.index', [
            'officeToken' => $token,
            'roleKeywords' => $router->keywordsForClient(),
        ]);
    }

    /** GET /api/office — نفس شكل api-response.example.json بالظبط، من غير data wrapper */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        return $this->json([
            'version' => 1,
            'generated_at' => now()->toIso8601String(),
            'owner' => [
                'id' => 'u'.$user->id,
                'name' => $user->name,
                'initials' => mb_substr(trim($user->name), 0, 1),
                'color' => '#f2a44a',
            ],
            'workers' => Worker::query()->orderBy('desk_index')->orderBy('id')->get()
                ->map(fn (Worker $w) => $w->toOffice())->values(),
            'tasks' => OfficeTask::query()->orderBy('id')->get()
                ->map(fn (OfficeTask $t) => $t->toOffice())->values(),
        ]);
    }

    /**
     * POST /api/office/tasks — من الصفحة أو من أي تول (Telegram / WhatsApp / سكريبت).
     * لو مفيش worker_id: السيرفر بيختار التخصص من العنوان (أو role_key لو اتبعت)
     * ويسند المهمة للسب-إيجنت بتاع التخصص ده.
     */
    public function store(Request $request, OfficeRouter $router): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:70'],
            'kind' => ['sometimes', Rule::in(['agent', 'self'])],
            'worker_id' => ['nullable', self::WORKER_REF],
            'role_key' => ['nullable', 'string', Rule::in(array_keys($router->roles()))],
            'source' => ['sometimes', Rule::in(['telegram', 'whatsapp', 'manual'])],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $kind = $data['kind'] ?? 'agent';
        $worker = $this->worker($data['worker_id'] ?? null);
        $assignment = $worker ? 'manual' : 'auto';
        $roleKey = $worker?->role_key;

        if (! $worker && $kind === 'agent') {
            $roleKey = $data['role_key'] ?? $router->roleFor($data['title']);
            $worker = $router->workerFor($roleKey);
        }

        $task = OfficeTask::create([
            'title' => trim($data['title']),
            'kind' => $kind,
            'role_key' => $roleKey,
            'source' => $data['source'] ?? 'manual',
            'status' => 'waiting',
            'assignment' => $assignment,
            'worker_id' => $worker?->id,
            'note' => $data['note'] ?? null,
        ]);

        return $this->json($task->refresh()->toOffice(), 201);
    }

    /** PATCH /api/office/tasks/{task} — status / progress / assignee */
    public function update(Request $request, OfficeRouter $router, string $officeTask): JsonResponse
    {
        $task = OfficeTask::findOrFail((int) ltrim($officeTask, 't'));

        $data = $request->validate([
            'status' => ['sometimes', Rule::in(['waiting', 'working', 'done'])],
            'progress' => ['sometimes', 'numeric', 'between:0,1'],
            'assignee' => ['sometimes', 'nullable', self::WORKER_REF],
        ]);

        if (array_key_exists('assignee', $data)) {
            $worker = $this->worker($data['assignee']);
            $task->assignment = $worker ? 'manual' : 'auto';
            if ($worker) {
                $task->role_key = $worker->role_key;
            } elseif ($task->kind === 'agent') {
                // "توزيع تلقائي" = رجّعها للسب-إيجنت بتاع تخصصها بدل ما تفضل في الطابور من غير حد
                $task->role_key ??= $router->roleFor($task->title);
                $worker = $router->workerFor($task->role_key);
            }
            $task->worker_id = $worker?->id;
        }
        if (array_key_exists('progress', $data)) {
            $task->progress = (float) $data['progress'];
        }
        if (array_key_exists('status', $data)) {
            $task->status = $data['status'];
            if ($data['status'] === 'done') {
                $task->progress = 1;
            } elseif ($data['status'] === 'waiting' && ! array_key_exists('progress', $data) && $task->getOriginal('status') === 'done') {
                $task->progress = 0;
            }
        }
        $task->done_at = $task->status === 'done' ? ($task->done_at ?? now()) : null;

        $task->save();

        return $this->json($task->toOffice());
    }

    /** "w3" أو 3 (الواجهة بتبعت الاتنين) → الموظف، ولازم يكون موجود */
    private function worker(string|int|null $ref): ?Worker
    {
        if ($ref === null || $ref === '') {
            return null;
        }

        $worker = Worker::find((int) ltrim((string) $ref, 'w'));
        abort_unless($worker, 422, 'الموظف ده مش موجود.');

        return $worker;
    }

    private function json(array $payload, int $status = 200): JsonResponse
    {
        return response()->json($payload, $status, [], JSON_UNESCAPED_UNICODE);
    }
}
