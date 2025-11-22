<?php

namespace App\Listeners;

use Illuminate\Contracts\Events\Dispatcher;

class EventSubscriber
{
    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Contracts\Events\Dispatcher  $events
     * @return void
     */
    public function subscribe(Dispatcher $events)
    {
        $events->listen(
            'App\Events\TodoCreated',
            'App\Listeners\LogTodoCreated'
        );

        $events->listen(
            'App\Events\TodoUpdated',
            'App\Listeners\LogTodoUpdated'
        );

        // Add more event and listener mappings as needed
    }
}
