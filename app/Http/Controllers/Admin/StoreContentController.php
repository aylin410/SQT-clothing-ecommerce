<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateStoreContentRequest;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StoreContentController extends Controller
{
    public function edit(): View
    {
        $settings = StoreSetting::current();

        return view('admin.content.edit', [
            'settings' => $settings,
            'aboutBody' => $settings->resolvedAboutBody(),
            'privacyPolicyBody' => $settings->resolvedPrivacyPolicyBody(),
        ]);
    }

    public function update(UpdateStoreContentRequest $request): RedirectResponse
    {
        $settings = StoreSetting::query()->first() ?? StoreSetting::defaults();
        $settings->fill($request->validated());
        $settings->save();

        return redirect()
            ->route('admin.content.edit')
            ->with('status', 'About and privacy content saved.');
    }
}
