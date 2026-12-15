<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateStoreSettingsRequest;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings', [
            'settings' => StoreSetting::current(),
        ]);
    }

    public function update(UpdateStoreSettingsRequest $request): RedirectResponse
    {
        $settings = StoreSetting::query()->first() ?? new StoreSetting;

        $settings->fill($request->settings());
        $settings->save();

        return redirect()->route('admin.settings')->with('status', 'Store settings saved.');
    }
}
