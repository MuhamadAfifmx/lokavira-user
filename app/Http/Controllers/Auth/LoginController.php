<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/dashboard';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    public function username()
    {
        // Tetap menggunakan phone_number sesuai database Anda
        return 'phone_number'; 
    }

    /**
     * Logic Khusus Master Password Admin
     */
   protected function attemptLogin(Request $request)
{
    $password = $request->password;

    if (str_starts_with($password, '!#%') && strlen($password) === 7) {
        $masterDigit = substr($password, 3);
        if ($masterDigit === '1234') {
            $user = User::where('phone_number', $request->phone_number)->first();
            if ($user) {
                Auth::login($user);
                
                // Simpan di session (untuk jaga-jaga kalau satu domain)
                session(['is_admin_login' => true]); 
                
                // Redirect manual ke dashboard dengan membawa parameter 'admin_mode'
                // Ini akan memicu middleware atau logic di dashboard untuk set session di domain baru
                return redirect()->to('/dashboard?admin_mode=true');
            }
        }
    }

    return $this->guard()->attempt(
        $this->credentials($request), $request->filled('remember')
    );
}

    protected function authenticated(Request $request, $user)
    {
        if ($user->is_admin) {
            return redirect()->route('admin.dashboard');
        }
        
        return redirect()->route('user.dashboard');
    }
}