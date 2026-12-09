<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Support\Day;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class NoteController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
            'kind' => ['nullable', 'in:routine,pinned'],
        ], [], ['body' => 'نص الملاحظة']);

        $kind = $data['kind'] ?? 'routine';
        $day = Day::fromRequest($request)->toDateString();

        if ($kind === 'routine') {
            // ملاحظة واحدة لكل يوم — زرار «حفظ» بيحدّثها بدل ما يكرّرها
            Note::updateOrCreate(['kind' => 'routine', 'day' => $day], ['body' => $data['body']]);
        } else {
            Note::create(['kind' => 'pinned', 'body' => trim($data['body']), 'is_pinned' => true, 'day' => $day]);
        }

        return back()->with('status', $kind === 'pinned' ? 'اتثبتت فوق.' : 'الملاحظة اتحفظت.');
    }

    public function pin(Note $note): RedirectResponse
    {
        $note->update(['is_pinned' => ! $note->is_pinned]);

        return back()->with('status', $note->is_pinned ? 'اتثبتت فوق.' : 'اتشالت من المثبت.');
    }

    public function destroy(Note $note): RedirectResponse
    {
        $note->delete();

        return back()->with('status', 'الملاحظة اتمسحت.');
    }

    /** حفظ تلقائي لمربع ملاحظات اليوم (من غير ما الصفحة تتعملها reload) */
    public function autosave(Request $request): JsonResponse
    {
        $data = $request->validate(['body' => ['nullable', 'string', 'max:1000']]);

        $note = Note::firstOrNew([
            'kind' => 'routine',
            'day' => Day::fromRequest($request)->toDateString(),
        ]);

        $note->body = (string) ($data['body'] ?? '');
        $note->save();

        return response()->json([
            'saved' => true,
            'at' => ar_time(Carbon::now()),
        ]);
    }
}
