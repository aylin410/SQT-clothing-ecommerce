<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class PreviewController extends Controller
{
    public function orders(): View
    {
        return view('admin.orders');
    }

    public function customers(): View
    {
        return view('admin.customers');
    }

    public function reports(): View
    {
        return view('admin.reports');
    }

    public function settings(): View
    {
        return view('admin.settings');
    }
}
