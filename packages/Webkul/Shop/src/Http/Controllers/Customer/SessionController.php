<?php

namespace Webkul\Shop\Http\Controllers\Customer;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Event;
use Illuminate\View\View;
use Webkul\Shop\Http\Controllers\Controller;
use Webkul\Shop\Http\Requests\Customer\LoginRequest;

class SessionController extends Controller
{
    /**
     * Display the resource.
     *
     * @return RedirectResponse|View
     */
    public function index()
    {
        if (auth()->guard('customer')->check()) {
            // Just signed in with Google/GitHub: show the page once so the mascot
            // celebrates, then the page itself redirects (components/auth/shell).
            if ($successRedirect = session('customer_login_success_redirect')) {
                $social = (array) session('customer_login_social', []);

                return view('shop::customers.sign-in', [
                    'successRedirect' => $successRedirect,
                    'successProvider' => $social['provider'] ?? null,
                    'successAvatar'   => $social['avatar'] ?? null,
                    'successCustomer' => auth()->guard('customer')->user(),
                ]);
            }

            return redirect()->route('shop.home.index');
        }

        return view('shop::customers.sign-in');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function store(LoginRequest $loginRequest)
    {
        $credentials = $loginRequest->only(['email', 'password']);

        $credentials['channel_id'] = core()->getCurrentChannel()->id;

        if (! auth()->guard('customer')->attempt($credentials)) {
            // The animated login page (customers/sign-in) submits via fetch and
            // plays the mascot's "fail" clip itself, so it gets the message as JSON.
            if ($loginRequest->expectsJson()) {
                return new JsonResponse([
                    'message' => trans('shop::app.customers.login-form.invalid-credentials'),
                ], 422);
            }

            session()->flash('error', trans('shop::app.customers.login-form.invalid-credentials'));

            return redirect()->back();
        }

        if (! auth()->guard('customer')->user()->status) {
            auth()->guard('customer')->logout();

            session()->flash('warning', trans('shop::app.customers.login-form.not-activated'));

            return $this->backOrReload($loginRequest);
        }

        if (! auth()->guard('customer')->user()->is_verified) {
            session()->flash('info', trans('shop::app.customers.login-form.verify-first'));

            Cookie::queue(Cookie::make('enable-resend', 'true', 1));

            Cookie::queue(Cookie::make('email-for-resend', $loginRequest->get('email'), 1));

            auth()->guard('customer')->logout();

            return $this->backOrReload($loginRequest);
        }

        /**
         * Event passed to prepare cart after login.
         */
        Event::dispatch('customer.after.login', auth()->guard()->user());

        $redirectTo = core()->getConfigData('customer.settings.login_options.redirected_to_page') == 'account'
            ? route('shop.customers.account.profile.index')
            : route('shop.home.index');

        if ($loginRequest->expectsJson()) {
            return new JsonResponse(['redirect' => $redirectTo]);
        }

        return redirect()->to($redirectTo);
    }

    /**
     * Redirect back, or — for the fetch-based login page — tell it to reload so the
     * flashed message (and the "resend verification" cookies) show up as usual.
     *
     * @return JsonResponse|RedirectResponse
     */
    protected function backOrReload(LoginRequest $loginRequest)
    {
        if ($loginRequest->expectsJson()) {
            return new JsonResponse(['reload' => true], 403);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return Response
     */
    public function destroy()
    {
        $id = auth()->guard('customer')->user()->id;

        auth()->guard('customer')->logout();

        Event::dispatch('customer.after.logout', $id);

        return redirect()->route('shop.home.index');
    }
}
