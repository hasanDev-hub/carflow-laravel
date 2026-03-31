<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {

        Config(['mail.mailers.smtp.transport' => get_settings('smtp_protocol')]);
        Config(['mail.mailers.smtp.host' => get_settings('smtp_host')]);
        Config(['mail.mailers.smtp.port' => get_settings('smtp_port')]);
        Config(['mail.mailers.smtp.encryption' => get_settings('smtp_crypto')]);
        Config(['mail.mailers.smtp.username' => get_settings('smtp_user')]);
        Config(['mail.mailers.smtp.password' => get_settings('smtp_pass')]);
        Config(['mail.from.address' =>get_settings('smtp_from_email')]);
        Config(['mail.from.name' => get_settings('system_title')]);

        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status == Password::RESET_LINK_SENT
                    ? back()->with('status', __($status))
                    : back()->withInput($request->only('email'))
                            ->withErrors(['email' => __($status)]);
    }
}
