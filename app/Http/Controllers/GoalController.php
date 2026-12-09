<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class GoalController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'scope' => ['required', 'in:year,quarter,month'],
            'target' => ['required', 'integer', 'min:1', 'max:10000'],
        ], [], ['title' => 'اسم الهدف', 'target' => 'الرقم المستهدف']);

        $today = Carbon::today();

        Goal::create([
            'title' => trim($data['title']),
            'scope' => $data['scope'],
            'year' => $today->year,
            'month' => $data['scope'] === 'month' ? $today->month : null,
            'target' => $data['target'],
            'progress' => 0,
        ]);

        return back()->with('status', 'الهدف اتضاف.');
    }

    /** خطوة لقدّام أو لورا في تقدّم الهدف */
    public function step(Request $request, Goal $goal): RedirectResponse
    {
        $data = $request->validate(['action' => ['required', 'in:inc,dec']]);

        $progress = max(0, min($goal->target, $goal->progress + ($data['action'] === 'inc' ? 1 : -1)));

        $goal->update(['progress' => $progress, 'is_done' => $progress >= $goal->target]);

        return back();
    }

    public function destroy(Goal $goal): RedirectResponse
    {
        $goal->delete();

        return back()->with('status', 'الهدف اتمسح.');
    }
}
