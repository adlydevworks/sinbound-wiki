<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
{
    $request->authenticate();
    $request->session()->regenerate();

    $user = $request->user();
    $isOwner = $user->is_admin && (
        strtolower($user->email) === 'owner@sinbound.wiki' // <-- ganti ke email lo
        || str_contains(strtolower($user->name), 'adly')
    );

    if ($isOwner) {
        $request->session()->flash('sb_auth_greeting', [
            'type' => 'owner',
            'title' => 'Welcome Sir Adly.',
            'subtitle' => 'All units standing by. The Archive is yours.',
        ]);

        return redirect()->intended(route('admin.entries.index', absolute: false));
    }

    if ($user->is_admin) {
        $request->session()->flash('sb_auth_greeting', [
            'type' => 'admin',
            'title' => 'Welcome Back ' . $user->name,
            'subtitle' => 'Administrator clearance verified.',
        ]);

        return redirect()->intended(route('admin.entries.index', absolute: false));
    }

    $request->session()->flash('sb_auth_greeting', [
        'type' => 'login',
        'title' => 'Welcome Back ' . $user->name,
        'subtitle' => 'Archive session restored.',
    ]);

    return redirect()->intended(route('wiki.home', absolute: false));
}
}

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}