<?php

namespace App\Http\Controllers;

use App\Models\DayBlock;
use App\Support\Day;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** بلوكات رسمة اليوم: إضافة ومسح */
class DayBlockController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:60'],
            'kind' => ['required', Rule::in(array_keys(config('dashboard.block_kinds')))],
            'start' => ['required', 'date_format:H:i'],
            'end' => ['required', 'date_format:H:i'],
        ], [], ['label' => 'اسم البلوك', 'start' => 'من', 'end' => 'لـ']);

        $start = $this->minutes($data['start']);
        $end = $this->minutes($data['end']);

        // ٠٠:٠٠ في النهاية معناها آخر اليوم
        if ($end === 0) {
            $end = 1440;
        }

        if ($end <= $start) {
            return back()->withErrors(['end' => 'وقت النهاية لازم يبقى بعد وقت البداية.'])->withInput();
        }

        DayBlock::create([
            'day' => Day::fromRequest($request)->toDateString(),
            'start_minute' => $start,
            'end_minute' => $end,
            'label' => trim($data['label']),
            'kind' => $data['kind'],
        ]);

        return back()->with('status', 'البلوك اتضاف لرسمة اليوم.');
    }

    public function destroy(DayBlock $block): RedirectResponse
    {
        $block->delete();

        return back()->with('status', 'البلوك اتشال.');
    }

    private function minutes(string $time): int
    {
        [$h, $m] = array_map('intval', explode(':', $time));

        return $h * 60 + $m;
    }
}
