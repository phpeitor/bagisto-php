<?php

namespace App\Providers;

use Barryvdh\Debugbar\Facades\Debugbar;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\ParallelTesting;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $allowedIPs = array_map('trim', explode(',', config('app.debug_allowed_ips')));

        $allowedIPs = array_filter($allowedIPs);

        if (empty($allowedIPs)) {
            return;
        }

        if (in_array(Request::ip(), $allowedIPs)) {
            Debugbar::enable();
        } else {
            Debugbar::disable();
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // One password policy for customers (sign-up, reset, profile): the same one the
        // strength meter asks for. The forms check it too (rule "strong_password").
        Password::defaults(fn () => Password::min(8)->max(64)->mixedCase()->numbers()->symbols());

        $this->registerShopRateLimiters();

        ParallelTesting::setUpTestDatabase(function (string $database, int $token) {
            Artisan::call('db:seed');
        });
    }

    /**
     * Attempt limits for the public store forms (used as "throttle:<name>" on the routes).
     * The answer keeps the visitor on the form with a readable message instead of a bare
     * 429 page; AJAX calls get the same message as JSON.
     */
    protected function registerShopRateLimiters(): void
    {
        $limits = [
            // name           => [attempts, minutes, form field that shows the message]
            'shop-login'      => [5, 1, 'email'],
            'shop-register'   => [5, 15, 'email'],
            'shop-forgot'     => [5, 15, 'email'],
            'shop-reset'      => [5, 15, 'password'],
            'shop-verify'     => [3, 15, null],
            'shop-contact'    => [3, 10, 'message'],
            'shop-subscribe'  => [5, 10, 'email'],
            'shop-review'     => [5, 10, 'comment'],
        ];

        foreach ($limits as $name => [$attempts, $minutes, $field]) {
            RateLimiter::for($name, function (HttpRequest $request) use ($name, $attempts, $minutes, $field) {
                $by = $name.'|'.$request->ip();

                // Login: also per address, so one IP cannot hammer many accounts and a
                // shared office IP does not lock everybody out after one person's typos.
                if ($name === 'shop-login') {
                    $by .= '|'.mb_strtolower((string) $request->input('email'));
                }

                return Limit::perMinutes($minutes, $attempts)
                    ->by($by)
                    ->response(function (HttpRequest $request, array $headers) use ($field) {
                        $message = trans('shop::app.customers.auth.too-many', [
                            'minutes' => max(1, (int) ceil(($headers['Retry-After'] ?? 60) / 60)),
                        ]);

                        if ($request->expectsJson()) {
                            return response()->json(['message' => $message], 429, $headers);
                        }

                        $back = back()->withInput($request->except(['password', 'password_confirmation', 'new_password']));

                        session()->flash('error', $message);

                        return $field ? $back->withErrors([$field => $message]) : $back;
                    });
            });
        }
    }
}
