<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\StoreAnalytics;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __invoke(Request $request, StoreAnalytics $analytics): View
    {
        $fromInput = $request->query('from');
        $toInput = $request->query('to');

        $from = is_string($fromInput) && $fromInput !== ''
            ? Carbon::parse($fromInput)->startOfDay()
            : now()->subDays(29)->startOfDay();
        $to = is_string($toInput) && $toInput !== ''
            ? Carbon::parse($toInput)->endOfDay()
            : now()->endOfDay();

        if ($from->gt($to)) {
            [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
        }

        return view('admin.reports', [
            ...$analytics->reports($from, $to),
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
        ]);
    }
}
