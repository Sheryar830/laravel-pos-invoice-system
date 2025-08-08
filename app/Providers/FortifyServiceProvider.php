<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Contracts\LoginResponse;

class FortifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(LoginResponse::class, function () {
            return new class implements LoginResponse {
                public function toResponse($request)
                {
                    $user = $request->user();

                    $target = ((int) $user->role === 1)
                        ? route('dashboard')        // admin
                        : route('user.dashboard');  // normal user

                    // IMPORTANT: don't use intended() here
                    return redirect()->to($target);
                    // or: return redirect($target);
                }
            };
        });
    }

    public function boot(): void {}
}
