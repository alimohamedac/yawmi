<?php

namespace App\Http\Controllers;

use App\Models\Routine;
use App\Models\RoutineCheck;
use App\Services\DashboardService;
use App\Support\Day;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RoutineController extends Controller
{
    public function __construct(private readonly DashboardService $dashboard) {}

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'slot' => ['required', 'in:morning,evening'],
        ], [], ['name' => 'اسم الروتين']);

        Routine::create([
            'name' => trim($data['name']),
            'slot' => $data['slot'],
            'position' => min(255, (int) Routine::query()->max('position') + 1),
            'is_active' => true,
        ]);

        $this->dashboard->syncTodayScore(Day::fromRequest($request));

        return back()->with('status', 'الروتين اتضاف.');
    }

    /** علّم الروتين إنه اتعمل (أو رجّعه) في اليوم المختار */
    public function toggle(Request $request, Routine $routine): RedirectResponse
    {
        $day = Day::fromRequest($request);

        $check = RoutineCheck::query()
            ->where('routine_id', $routine->id)
            ->where('day', $day->toDateString())
            ->first();

        if ($check) {
            $check->delete();
        } else {
            RoutineCheck::create(['routine_id' => $routine->id, 'day' => $day->toDateString(), 'is_done' => true]);
        }

        $this->dashboard->syncTodayScore($day);

        return back();
    }

    /** بنقفل الروتين بدل ما نمسحه، عشان السجل القديم يفضل صح */
    public function destroy(Request $request, Routine $routine): RedirectResponse
    {
        $routine->update(['is_active' => false]);

        $this->dashboard->syncTodayScore(Day::fromRequest($request));

        return back()->with('status', 'الروتين اتشال من اليوم.');
    }
}
