<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        // Audit log login
        ActivityLog::log(
            'LOGIN',
            'User ' . $user->name . ' logged into the POS system.',
            ['role' => $user->getRoleNames()->first() ?? 'none'],
            $user->id
        );

        // Redirect based on role
        if ($user->hasRole('admin')) {
            return redirect()->intended(route('admin.dashboard'));
        }

        if ($user->hasRole('koki')) {
            return redirect()->intended(route('kds.index'))
                ->with('success', 'Hello Chef ' . $user->name . '! Kitchen Display System is ready.');
        }

        // Staff / Kasir default
        return redirect()->intended(route('pos.index'))
            ->with('success', 'Welcome back, ' . $user->name . '! The cashier system is ready.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if ($user) {
            ActivityLog::log(
                'LOGOUT',
                'User ' . $user->name . ' logged out of the POS system.',
                [],
                $user->id
            );
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('info', 'You have been logged out successfully.');
    }
}
