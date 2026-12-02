<?php

namespace Webkul\Admin\Http\Controllers\User;

use Illuminate\Contracts\Auth\PasswordBroker;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;
use Webkul\Admin\Http\Controllers\Controller;

class ForgetPasswordController extends Controller
{
    /**
     * Requests allowed per IP address in the window below.
     */
    protected const MAX_ATTEMPTS_PER_IP = 5;

    protected const DECAY_SECONDS = 900;

    /**
     * Show the form for creating a new resource.
     *
     * @return View
     */
    public function create()
    {
        if (auth()->guard('admin')->check()) {
            return redirect()->route('admin.dashboard.index');
        }

        if (strpos(url()->previous(), 'admin') !== false) {
            $intendedUrl = url()->previous();
        } else {
            $intendedUrl = route('admin.dashboard.index');
        }

        session()->put('url.intended', $intendedUrl);

        return view('admin::users.forget-password.create', [
            'sentTo' => session('admin_reset_sent_to'),
        ]);
    }

    /**
     * Send the reset link.
     *
     * An email that is not an admin is rejected with a validation error (the broker
     * looks it up first, so nothing is created or sent for it). The per-IP limit
     * keeps the form from being used to test many addresses.
     *
     * @return Response
     */
    public function store()
    {
        $this->validate(request(), [
            'email' => 'required|email',
        ]);

        $email = (string) request('email');

        $key = 'admin-forget-password:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS_PER_IP)) {
            $minutes = (int) ceil(RateLimiter::availableIn($key) / 60);

            return $this->failed(trans('admin::app.users.forget-password.create.too-many', ['minutes' => $minutes]), 429);
        }

        RateLimiter::hit($key, self::DECAY_SECONDS);

        try {
            $status = $this->broker()->sendResetLink(['email' => $email]);
        } catch (\Throwable $e) {
            Log::error('Admin password reset email could not be sent.', [
                'email' => $email,
                'error' => $e->getMessage(),
            ]);

            return $this->failed(trans('admin::app.users.forget-password.create.send-failed'), 500);
        }

        if ($status === Password::INVALID_USER) {
            return $this->failed(trans('admin::app.users.forget-password.create.not-found'), 422, 'email');
        }

        // RESET_THROTTLED: a link already went out < 60 s ago; show the same "check your email".
        if ($status !== Password::RESET_LINK_SENT) {
            Log::info('Admin password reset not sent.', ['email' => $email, 'status' => $status]);
        }

        $masked = $this->maskEmail($email);

        if (request()->expectsJson()) {
            return new JsonResponse(['sent_to' => $masked]);
        }

        session()->flash('admin_reset_sent_to', $masked);

        return redirect()->route('admin.forget_password.create');
    }

    /**
     * Error answer for the AJAX form or the classic POST.
     */
    protected function failed(string $message, int $status, ?string $field = null)
    {
        if (request()->expectsJson()) {
            return new JsonResponse(array_filter([
                'message' => $message,
                'errors'  => $field ? [$field => [$message]] : null,
            ]), $status);
        }

        $back = redirect()->route('admin.forget_password.create')->withInput(request(['email']));

        if ($field) {
            return $back->withErrors([$field => $message]);
        }

        session()->flash('error', $message);

        return $back;
    }

    /**
     * "jose.davila@gmail.com" -> "jo*****@gmail.com"
     */
    protected function maskEmail(string $email): string
    {
        [$user, $domain] = array_pad(explode('@', $email, 2), 2, '');

        $visible = mb_substr($user, 0, min(2, max(1, mb_strlen($user) - 1)));

        // Fixed number of stars: the length of the address is not revealed either.
        return $visible.'*****@'.$domain;
    }

    /**
     * Get the broker to be used during password reset.
     *
     * @return PasswordBroker
     */
    public function broker()
    {
        return Password::broker('admins');
    }
}
