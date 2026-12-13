<?php

namespace App\Providers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('manage-users', fn (User $user): bool => $user->isAdministrator());
        Gate::define('manage-products', fn (User $user): bool => $user->isAdministrator());
        Gate::define('manage-transactions', fn (User $user): bool => $user->isAdministrator());
        Gate::define('manage-deliveries', fn (User $user): bool => $user->isCourier());
        Gate::define('purchase-products', fn (User $user): bool => $user->role === User::ROLE_CUSTOMER);
        Gate::define('view-own-transactions', fn (User $user): bool => $user->role === User::ROLE_CUSTOMER);
        Gate::define('manage-customer-profile', fn (User $user): bool => $user->role === User::ROLE_CUSTOMER);

        View::composer('tahu.partials.site-footer', function (ViewInstance $view): void {
            $view->with(
                'footerProducts',
                Product::query()->orderBy('id')->limit(4)->get(['id', 'name']),
            );
        });
    }
}
