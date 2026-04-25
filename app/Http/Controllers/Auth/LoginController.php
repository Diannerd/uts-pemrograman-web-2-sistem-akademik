<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
// Import interface dan class middleware untuk Laravel 12
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class LoginController extends Controller implements HasMiddleware
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Sesuai instruksi soal poin 6, user diarahkan ke Dashboard setelah login. [cite: 109]
     * Ubah dari '/home' menjadi '/dashboard'
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Pengganti __construct() untuk Laravel 12.
     * Mengatur siapa yang boleh mengakses halaman login.
     */
    public static function middleware(): array
    {
        return [
            // User yang sudah login tidak bisa masuk ke halaman login lagi (guest)
            new Middleware('guest', except: ['logout']),
            
            // Hanya user yang sudah login yang bisa melakukan logout (auth)
            new Middleware('auth', only: ['logout']),
        ];
    }
}