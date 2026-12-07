<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class NoteController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:500'],
            'kind' => ['nullable', 'in:routine,pinned'],
            'is_pinned' => ['nullable', 'boolean'],
        ], [], ['body' => 'نص الملاحظة']);

        Note::create([
            'kind' => $data['kind'] ?? 'routine',
            'body' => $data['body'],
            'is_pinned' => (bool) ($data['is_pinned'] ?? false),
            'day' => Carbon::today()->toDateString(),
        ]);

        return back()->with('status', 'الملاحظة اتحفظت.');
    }

    public function pin(Note $note): RedirectResponse
    {
        $note->update(['is_pinned' => ! $note->is_pinned]);

        return back()->with('status', $note->is_pinned ? 'اتثبتت فوق.' : 'اتشالت من المثبت.');
    }

    /** حفظ تلقائي لمربع ملاحظات الروتين (من غير ما الصفحة تتعملها reload) */
    public function autosave(Request $request): JsonResponse
    {
        $data = $request->validate(['body' => ['nullable', 'string', 'max:1000']]);

        $note = Note::firstOrNew([
            'kind' => 'routine',
            'day' => Carbon::today()->toDateString(),
        ]);

        $note->body = (string) ($data['body'] ?? '');
        $note->save();

        return response()->json([
            'saved' => true,
            'at' => ar_time(Carbon::now()),
        ]);
    }
}
