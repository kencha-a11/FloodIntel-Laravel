<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthWebController extends Controller
{
    /**
     * Display the login page.
     */
    public function loginPage()
    {
        return view('auth.login');
    }

    /**
     * Authenticate the user.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors([
                    'email' => 'Invalid email or password.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = Auth::user();

        $allowedRoles = [
            'field_reporter',
            'bdrrmo_officer',
            'mdrrmo_officer',
            'administrator',
        ];

        // Reject inactive or unsupported accounts.
        if (
            ! $user->is_active ||
            ! in_array($user->role, $allowedRoles, true)
        ) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Your account is inactive or unauthorized.',
            ])->onlyInput('email');
        }

        return redirect()->to($this->dashboardRoute($user->role));
    }

    /**
     * Determine the landing page based on user role.
     */
    private function dashboardRoute(string $role): string
    {
        return match ($role) {
            'field_reporter' => route('field-reports.index'),
            'bdrrmo_officer' => route('bdrrmo.dashboard'),
            'mdrrmo_officer',
            'administrator' => route('mdrrmo.index'),
            default => route('login'),
        };
    }

    /**
     * Log out the authenticated user.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
