<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;


use Laravel\Sanctum\Sanctum;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Support\Facades\Gate;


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
        Sanctum::usePersonalAccessTokenModel(PersonalAccessToken::class);

        Gate::define('nguyenlieu', function ($user) {
            return $user->hasRole('Nguyên liệu') || $user->roless->pluck('name')->contains('Nguyên liệu');
        });

        Gate::define('canvat', function ($user) {
            return $user->hasRole('Cán vắt') || $user->roless->pluck('name')->contains('Cán vắt');
        });

        Gate::define('hat', function ($user) {
            return $user->hasRole('Gia công hạt') || $user->roless->pluck('name')->contains('Gia công hạt');
        });

        Gate::define('nhiet', function ($user) {
            return $user->hasRole('Gia công nhiệt') || $user->roless->pluck('name')->contains('Gia công nhiệt');
        });

        Gate::define('ep', function ($user) {
            return $user->hasRole('Ép kiện') || $user->roless->pluck('name')->contains('Ép kiện');
        });

        Gate::define('donggoi', function ($user) {
            return $user->hasRole('Đóng gói') || $user->roless->pluck('name')->contains('Đóng gói');
        });

        Gate::define('khoBHCK', function ($user) {
            return $user->hasRole('Kho BHCK') || $user->roless->pluck('name')->contains('Kho BHCK');
        });

        Gate::define('admin', function ($user) {
            return $user->hasRole('Admin') || $user->roless->pluck('name')->contains('Admin');
        });

        Gate::define('6t', function ($user) {
            return $user->hasRole('ca trưởng 6T') || $user->roless->pluck('name')->contains('ca trưởng 6T');
        });

        Gate::define('3t', function ($user) {
            return $user->hasRole('ca trưởng 3T') || $user->roless->pluck('name')->contains('ca trưởng 3T');
        });

        Gate::define('DRC', function ($user) {
            return $user->hasRole('DRC') || $user->roless->pluck('name')->contains('DRC');
        });

        Gate::define('khoCRCK2', function ($user) {
            return $user->hasRole('Kho CRCK2') || $user->roless->pluck('name')->contains('Kho CRCK2');
        });

        Gate::define('contractBHCK', function ($user) {
            return $user->hasRole('Hợp đồng BHCK') || $user->roless->pluck('name')->contains('Hợp đồng BHCK');
        });

        Gate::define('contractCRCK2', function ($user) {
            return $user->hasRole('Hợp đồng CRCK2') || $user->roless->pluck('name')->contains('Hợp đồng CRCK2');
        });

        Gate::define('customer', function ($user) {
            return $user->hasRole('customer') || $user->roless->pluck('name')->contains('customer');
        });
    }
}
