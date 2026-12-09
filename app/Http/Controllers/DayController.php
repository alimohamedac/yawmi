<?php

namespace App\Http\Controllers;

use App\Services\DayPlanner;
use App\Support\Day;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DayController extends Controller
{
    public function start(Request $request, DayPlanner $planner): RedirectResponse
    {
        $day = Day::fromRequest($request);
        $created = $planner->start($day);

        $message = $created['blocks'] === 0 && $created['checklist'] === 0
            ? 'يومك متجهّز أصلاً.'
            : 'يومك اتجهّز: '.ar_num($created['blocks']).' بلوك في الرسمة و '.ar_num($created['checklist']).' بنود في بداية اليوم.';

        return redirect()->route('dashboard', Day::query($day))->with('status', $message);
    }
}
