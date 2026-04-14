<?php

namespace App\Providers;

use App\Events\ParcelStatusUpdated;
use App\Listeners\LogParcelStatus;
use App\Listeners\SendParcelStatusEmail;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\Paginator;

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
        //
        Schema::defaultStringLength(191);
        Paginator::useTailwind();
        
        Event::listen(ParcelStatusUpdated::class, LogParcelStatus::class);
        Event::listen(ParcelStatusUpdated::class, SendParcelStatusEmail::class);
    
    }
}
