<?php

namespace App\Http\Controllers;

use App\Models\OfficeTask;
use App\Models\Worker;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** شاشة المكتب (/office) والـ API بتاعها (/api/office) */
class OfficeController extends Controller
{
    /** الصفحة — بتطبع توكن الـ API في <meta name="office-token"> */
    public function page(Request $request): View
    {
        $user = $request->user();
        $token = $request->session()->get('office_token');

        if (! $token || ! hash_equals((string) $user->office_token, hash('sha256', $token))) {
            $token = Str::random(48);
            $user->forceFill(['office_token' => hash('sha256', $token)])->save();
            $request->session()->put('office_token', $token);
        }

        return view('office.index', ['officeToken' => $token]);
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

    /** POST /api/office/tasks */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:70'],
            'kind' => ['sometimes', Rule::in(['agent', 'self'])],
            'worker_id' => ['nullable', 'string', 'regex:/^w\d+$/'],
        ]);

        $workerId = $this->workerId($data['worker_id'] ?? null);

        $task = OfficeTask::create([
            'title' => $data['title'],
            'kind' => $data['kind'] ?? 'agent',
            'role_key' => $workerId ? Worker::find($workerId)->role_key : null,
            'source' => 'manual',
            'status' => 'waiting',
            'assignment' => $workerId ? 'manual' : 'auto',
            'worker_id' => $workerId,
        ]);

        return $this->json($task->refresh()->toOffice(), 201);
    }

    /** PATCH /api/office/tasks/{task} — status / progress / assignee */
    public function update(Request $request, OfficeTask $task): JsonResponse
    {
        $data = $request->validate([
            'status' => ['sometimes', Rule::in(['waiting', 'working', 'done'])],
            'progress' => ['sometimes', 'numeric', 'between:0,1'],
            'assignee' => ['sometimes', 'nullable', 'string', 'regex:/^w\d+$/'],
        ]);

        if (array_key_exists('assignee', $data)) {
            $task->worker_id = $this->workerId($data['assignee']);
            $task->assignment = $task->worker_id ? 'manual' : 'auto';
        }
        if (array_key_exists('progress', $data)) {
            $task->progress = (float) $data['progress'];
        }
        if (array_key_exists('status', $data)) {
            $task->status = $data['status'];
            $task->done_at = $data['status'] === 'done' ? ($task->done_at ?? now()) : null;
            if ($data['status'] === 'done') {
                $task->progress = 1;
            }
        }

        $task->save();

        return $this->json($task->toOffice());
    }

    /** "w3" → 3 (ولازم الموظف يكون موجود) */
    private function workerId(?string $prefixed): ?int
    {
        if ($prefixed === null) {
            return null;
        }

        $id = (int) substr($prefixed, 1);
        abort_unless(Worker::whereKey($id)->exists(), 422, 'الموظف ده مش موجود.');

        return $id;
    }

    private function json(array $payload, int $status = 200): JsonResponse
    {
        return response()->json($payload, $status, [], JSON_UNESCAPED_UNICODE);
    }
}
