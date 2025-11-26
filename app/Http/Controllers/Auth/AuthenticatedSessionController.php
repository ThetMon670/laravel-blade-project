<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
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
        $request->authenticate();

        $request->session()->regenerate();
        $user = $request->user();
        if($user->role == 'admin')
        {
            return redirect()->intended('/admin/dashboard')
            ->with('success','You successfully login');
        }
        return redirect()->intended(RouteServiceProvider::HOME)
        ->with('success','You successfully login');
    }
    
    /**
     * Destroy an authenticated session.
     */
//     public function logout(Request $request): RedirectResponse
// {
//     Auth::guard('web')->logout();              
//     $request->session()->invalidate();          
//     $request->session()->regenerateToken();

//     return redirect('login')->with('success', 'Successfully logged out');
// }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout(); 
        $request->session()->invalidate();
        $request->session()->regenerateToken(); 
        return redirect('login')->with('success','successfully logout'); 
    }

}