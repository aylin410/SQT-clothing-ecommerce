<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Http\Requests\Storefront\StoreCustomerAddressRequest;
use App\Models\CustomerAddress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AccountAddressController extends Controller
{
    public function index(Request $request): View
    {
        return view('storefront.account.addresses.index', [
            'addresses' => $request->user()->addresses()->orderByDesc('is_default')->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('storefront.account.addresses.form', [
            'address' => new CustomerAddress([
                'country' => 'United States',
            ]),
        ]);
    }

    public function store(StoreCustomerAddressRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();
        $makeDefault = $request->boolean('is_default') || $user->addresses()->doesntExist();

        DB::transaction(function () use ($user, $data, $makeDefault): void {
            if ($makeDefault) {
                $user->addresses()->update(['is_default' => false]);
            }

            $user->addresses()->create([
                ...$data,
                'is_default' => $makeDefault,
            ]);
        });

        return redirect()->route('account.addresses.index')->with('status', 'Address saved.');
    }

    public function edit(Request $request, CustomerAddress $address): View
    {
        $this->authorizeAddress($request, $address);

        return view('storefront.account.addresses.form', [
            'address' => $address,
        ]);
    }

    public function update(StoreCustomerAddressRequest $request, CustomerAddress $address): RedirectResponse
    {
        $this->authorizeAddress($request, $address);
        $data = $request->validated();
        $makeDefault = $request->boolean('is_default') || $address->is_default;

        DB::transaction(function () use ($request, $address, $data, $makeDefault): void {
            if ($makeDefault) {
                $request->user()->addresses()->update(['is_default' => false]);
            }

            $address->update([
                ...$data,
                'is_default' => $makeDefault,
            ]);
        });

        return redirect()->route('account.addresses.index')->with('status', 'Address updated.');
    }

    public function destroy(Request $request, CustomerAddress $address): RedirectResponse
    {
        $this->authorizeAddress($request, $address);
        $wasDefault = $address->is_default;
        $address->delete();

        if ($wasDefault) {
            $next = $request->user()->addresses()->latest()->first();
            $next?->update(['is_default' => true]);
        }

        return redirect()->route('account.addresses.index')->with('status', 'Address removed.');
    }

    public function makeDefault(Request $request, CustomerAddress $address): RedirectResponse
    {
        $this->authorizeAddress($request, $address);

        DB::transaction(function () use ($request, $address): void {
            $request->user()->addresses()->update(['is_default' => false]);
            $address->update(['is_default' => true]);
        });

        return redirect()->route('account.addresses.index')->with('status', 'Default delivery address updated.');
    }

    private function authorizeAddress(Request $request, CustomerAddress $address): void
    {
        abort_unless($address->user_id === $request->user()->id, 404);
    }
}
