<?php

namespace Webkul\SocialLogin\Http\Controllers;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Event;
use Laravel\Socialite\Facades\Socialite;
use Webkul\SocialLogin\Repositories\CustomerSocialAccountRepository;

class LoginController extends Controller
{
    use DispatchesJobs, ValidatesRequests;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(protected CustomerSocialAccountRepository $customerSocialAccountRepository) {}

    /**
     * Redirects to the social provider
     *
     * @param  string  $provider
     * @return Response
     */
    public function redirectToProvider($provider)
    {
        try {
            return Socialite::driver($provider)->redirect('shop.customers.account.profile.index');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());

            return redirect()->route('shop.customer.session.index');
        }
    }

    /**
     * Handles callback
     *
     * @param  string  $provider
     * @return Response
     */
    public function handleProviderCallback($provider)
    {
        try {
            $user = Socialite::driver($provider)->user();
        } catch (\Exception $e) {
            // Cancelled on the provider screen or the state expired: say so on the login page.
            session()->flash('customer_login_social_error', $provider);

            return redirect()->route('shop.customer.session.index');
        }

        $customer = $this->customerSocialAccountRepository->findOrCreateCustomer($user, $provider);

        auth()->guard('customer')->login($customer, true);

        Event::dispatch('customer.after.login', $customer);

        // The shop and the admin share the session, and opening /admin/login stores
        // url.intended = /admin/dashboard. Using redirect()->intended() here sent customers
        // to the admin (and then to /admin/login), so only shop URLs are honoured.
        $target = $this->safeIntendedUrl(session()->pull('url.intended'))
            ?? route('shop.customers.account.profile.index');

        // Back through the login page so the mascot plays its "success" clip before
        // leaving (see Shop SessionController::index and components/auth/shell).
        session()->flash('customer_login_success_redirect', $target);

        // Provider and Google/GitHub photo for the welcome panel (shown once, not stored).
        $avatar = (string) $user->getAvatar();

        session()->flash('customer_login_social', [
            'provider' => $provider,
            'avatar'   => preg_match('#^https://#i', $avatar) ? $avatar : null,
        ]);

        return redirect()->route('shop.customer.session.index');
    }

    /**
     * Return the intended URL only when it is a storefront URL on this site.
     */
    protected function safeIntendedUrl(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        $appHost = parse_url(config('app.url'), PHP_URL_HOST);

        $host = parse_url($url, PHP_URL_HOST);

        $path = '/'.ltrim((string) parse_url($url, PHP_URL_PATH), '/');

        $adminPrefix = '/'.trim(config('app.admin_url', 'admin'), '/');

        if (
            ($host && $host !== $appHost)
            || $path === $adminPrefix
            || str_starts_with($path, $adminPrefix.'/')
            || str_starts_with($path, '/customer/login')
        ) {
            return null;
        }

        return $url;
    }
}
