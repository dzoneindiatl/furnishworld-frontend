<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Model\Admin;
use Illuminate\Support\Facades\Auth;
Use Redirect;
Use Route,DB,App,Config;
Use Session;


class AuthCustomer
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {   
        if (!Auth::guard('customer')->check()) {

            if (
                $request->isMethod('GET') &&
                !$request->ajax() &&
                !$request->expectsJson()
            ) {
                $intendedUrl = $request->session()->get('url.intended');

                if (
                    $request->routeIs('front-product.checkoutBag') ||
                    !str_contains($intendedUrl ?? '', '/checkout')
                ) {
                    $request->session()->put('url.intended', $request->fullUrl());
                }
            }

            return redirect()->route('front-user.login');
        }

        $user = Auth::guard('customer')->user();

        if ($user->user_role_id != 4) {
            Auth::guard('customer')->logout();

            return redirect()->route('front-user.login')
                ->with('error', trans('Invalid Access'));
        }

        if ($user->is_deleted == 1 || $user->is_active == 0) {
            Auth::guard('customer')->logout();

            return redirect()->route('front-user.login')
                ->with('error', 'Your account has been deactivated. Please contact admin.');
        }

        if (Session::has('applocale')) {
            $applocale = Session::get('applocale');
        } else {
            $applocale = Config::get('app.fallback_locale');
        }

        App::setLocale($applocale);

        return $next($request);
    }
}
