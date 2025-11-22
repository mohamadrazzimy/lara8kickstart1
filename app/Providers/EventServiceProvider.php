<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Listeners\EventSubscriber;
use Illuminate\Contracts\Events\Dispatcher;



class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
    ];

    /**
     * Determine if events and listeners should be automatically discovered.
     *
     * @return bool
     */
    /* this function is not needed because we
       are using EventSubscriber
    public function shouldDiscoverEvents()
    {
        return true;
    }
    */



    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        Event::subscribe(EventSubscriber::class);
    }
}
