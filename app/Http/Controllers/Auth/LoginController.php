<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Default redirect
     */
    protected $redirectTo = '/admin/dashboard';

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Login using Email OR Mobile
     */
    protected function credentials(Request $request)
    {
        $login = $request->input('email');

        $field = filter_var($login, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'mobile';

        return [
            $field => $login,
            'password' => $request->password,
        ];
    }

    /**
     * Redirect user after login
     */
    protected function redirectTo()
    {
        $user = Auth::user();

        if (!$user) {
            Auth::logout();
            return '/login';
        }

        if ($user->hasRole('superadmin')) {
            return '/superadmin/dashboard';
        }

        if ($user->hasRole('admin')) {
            return '/admin/dashboard';
        }

        return '/';
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}