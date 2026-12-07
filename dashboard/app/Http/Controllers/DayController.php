<?php

namespace App\Http\Controllers;

use App\Services\DayPlanner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;

class DayController extends Controller
{
    public function start(DayPlanner $planner): RedirectResponse
    {
        $created = $planner->start(Carbon::today());

        $message = $created['blocks'] === 0 && $created['checklist'] === 0
            ? 'يومك متجهّز أصلاً.'
            : 'يومك بدأ: '.ar_num($created['blocks']).' بلوك في الرسمة و '.ar_num($created['checklist']).' بنود في بداية اليوم.';

        return redirect()->route('dashboard')->with('status', $message);
    }
}
