<?php

namespace Webkul\Admin\Http\Controllers\User;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Webkul\Admin\Http\Controllers\Controller;

class SessionController extends Controller
{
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

        return view('admin::users.sessions.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store()
    {
        $this->validate(request(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $remember = request('remember');

        if (! auth()->guard('admin')->attempt(request(['email', 'password']), $remember)) {
            // AJAX login (login page with the mascot): message shown inside the card.
            if (request()->expectsJson()) {
                return new JsonResponse(['message' => trans('admin::app.settings.users.login-error')], 422);
            }

            session()->flash('error', trans('admin::app.settings.users.login-error'));

            return redirect()->back();
        }

        if (! auth()->guard('admin')->user()->status) {
            auth()->guard('admin')->logout();

            if (request()->expectsJson()) {
                return new JsonResponse(['message' => trans('admin::app.settings.users.activate-warning')], 403);
            }

            session()->flash('warning', trans('admin::app.settings.users.activate-warning'));

            return redirect()->route('admin.session.create');
        }

        if (! bouncer()->hasPermission('dashboard')) {
            $allPermissions = collect(config('acl'));

            $permissions = auth()->guard('admin')->user()->role->permissions;

            foreach ($permissions as $permission) {
                if (bouncer()->hasPermission($permission)) {
                    $permissionDetails = $allPermissions->firstWhere('key', $permission);

                    // If key is single level (no dots), find the first child entry
                    if (! str_contains($permission, '.')) {
                        $childPermission = $allPermissions->first(function ($item) use ($permission) {
                            return str_starts_with($item['key'], $permission.'.')
                                && substr_count($item['key'], '.') === 1
                                && bouncer()->hasPermission($item['key']);
                        });

                        if ($childPermission) {
                            return $this->loggedIn(route($childPermission['route']));
                        }
                    }

                    return $this->loggedIn(route($permissionDetails['route']));
                }
            }
        }

        if (request()->expectsJson()) {
            return $this->loggedIn(session()->pull('url.intended', route('admin.dashboard.index')));
        }

        return redirect()->intended(route('admin.dashboard.index'));
    }

    /**
     * Successful login: JSON with the target for the AJAX form (the page plays the
     * mascot's "success" clip and then navigates), a normal redirect otherwise.
     */
    protected function loggedIn(string $url)
    {
        if (request()->expectsJson()) {
            return new JsonResponse(['redirect' => $url]);
        }

        return redirect()->to($url);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy()
    {
        auth()->guard('admin')->logout();

        return redirect()->route('admin.session.create');
    }
}
