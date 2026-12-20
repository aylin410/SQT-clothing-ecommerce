<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('admin.auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();

        if (! Auth::guard('admin')->attempt($credentials, false)) {
            return back()->withErrors([
                'email' => 'These credentials do not match an administrator account.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        if (Auth::guard('admin')->user()?->isAdmin() !== true) {
            Auth::guard('admin')->logout();

            return back()->withErrors([
                'email' => 'These credentials do not match an administrator account.',
            ])->onlyInput('email');
        }

        return redirect()->intended(route('admin.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
