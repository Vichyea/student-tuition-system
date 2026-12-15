<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;

class PortalLoginController extends LoginController
{
    // After login, send everyone to /dashboard, which picks the right portal.
    public function redirectPath()
    {
        return route('dashboard', [], false);
    }

    // The Administrator/Student tab must match the account's real role.
    protected function authenticated(Request $request, $user)
    {
        $tab = $request->input('login_as');

        if ($tab && $tab !== $user->role) {
            $this->guard()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login', ['as' => $tab])
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'This account is not ' . ($tab === 'admin' ? 'an administrator' : 'a student') . ' account. Please choose the correct tab.',
                ]);
        }

        return null;
    }
}
