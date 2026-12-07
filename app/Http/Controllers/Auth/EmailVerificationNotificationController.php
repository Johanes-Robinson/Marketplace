<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Send a new email verification notification.
     */
    public function store(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        $request->user()->sendEmailVerificationNotification();

        return back()
            ->with('status', 'verification-link-sent')
            ->with(
                'verification_message',
                app()->environment('local')
                    ? 'Tautan verifikasi baru sudah ditulis ke storage/logs/laravel.log.'
                    : 'Tautan verifikasi baru sudah dikirim ke email Anda.'
            );
    }
}
