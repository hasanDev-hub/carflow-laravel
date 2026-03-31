<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create()
    {
        if(user('role') == 1 && user('is_customer') == 0 && user('is_agent') == 0){
            return redirect()->intended(RouteServiceProvider::ADMINHOME);
        }elseif(user('role') == 2 && user('is_customer') == 1 && user('is_agent') == 0){
            return redirect()->intended(RouteServiceProvider::CUSTOMERHOME);
        }elseif(user('role') == 2 && user('is_agent') == 1){
            return redirect()->intended(RouteServiceProvider::AGENTHOME);
        }else{
            return view('auth.login');
        }
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request)
    {
        // $secretKey = get_settings('recaptcha_secretkey');
        // $response = $_POST['g-recaptcha-response'];

        // $url = "https://www.google.com/recaptcha/api/siteverify?secret={$secretKey}&response={$response}";
        // $result = json_decode(file_get_contents($url), true);

        $user = User::where('email', $request->email)->first();
        if(!$user){
            Toastr::error(get_phrase('User Not Register yet'), get_phrase('Alert'));
            return redirect()->back();
        }
        if (get_settings('recaptcha_status') == 0) {
        
            if($user->role != 1 && $user->archive == 0 || $user->archive == 2){
                Toastr::error(get_phrase('Please contact with site owner'), get_phrase('Alert'));
                return redirect()->back();
            }
            $request->authenticate();
            $request->session()->regenerate();
            Toastr::success(get_phrase('Welcome '.user('name')), get_phrase('Success'));
            if(user('role') == 1 && user('is_customer') == 0 && user('is_agent') == 0){
                return redirect()->intended(RouteServiceProvider::ADMINHOME);
            }elseif(user('role') == 2 && user('is_customer') == 1 && user('is_agent') == 0){
                return redirect()->intended(RouteServiceProvider::CUSTOMERHOME);
            }elseif(user('role') == 2 && user('is_agent') == 1){
                return redirect()->intended(RouteServiceProvider::AGENTHOME);
            }
        }else {
            Toastr::error(get_phrase('Invalid capture'), get_phrase('Alert'));
            return redirect()->back();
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
