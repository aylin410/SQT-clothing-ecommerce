<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\StoreAnalytics;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(StoreAnalytics $analytics): View
    {
        return view('admin.dashboard', $analytics->dashboard());
    }
}
