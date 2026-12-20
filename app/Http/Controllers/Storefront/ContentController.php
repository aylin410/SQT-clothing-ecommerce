<?php

namespace App\Http\Controllers\Storefront;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Storefront\StoreContactMessageRequest;
use App\Models\ContactMessage;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function about(): View
    {
        return view('storefront.content.about', [
            'settings' => StoreSetting::current(),
        ]);
    }

    public function contact(): View
    {
        $user = auth()->user();
        $customer = $user?->role === UserRole::Customer ? $user : null;

        return view('storefront.content.contact', [
            'settings' => StoreSetting::current(),
            'name' => old('name', $customer?->name ?? ''),
            'email' => old('email', $customer?->email ?? ''),
        ]);
    }

    public function storeContact(StoreContactMessageRequest $request): RedirectResponse
    {
        $user = $request->user();

        ContactMessage::query()->create([
            'user_id' => $user?->role === UserRole::Customer ? $user->id : null,
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'subject' => $request->validated('subject'),
            'body' => $request->validated('message'),
        ]);

        return redirect()
            ->route('contact')
            ->with('status', 'Your message has been saved. The store team can read it in the admin Messages section. No email was sent.');
    }

    public function faq(): View
    {
        return view('storefront.content.faq', [
            'settings' => StoreSetting::current(),
        ]);
    }

    public function shipping(): View
    {
        return view('storefront.content.shipping', [
            'settings' => StoreSetting::current(),
        ]);
    }

    public function privacy(): View
    {
        return view('storefront.content.privacy', [
            'settings' => StoreSetting::current(),
        ]);
    }
}
