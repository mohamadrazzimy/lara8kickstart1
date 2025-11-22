<?php

namespace App\Listeners;

use App\Events\TodoUpdated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use DateTime;
use Illuminate\Support\Facades\Log;


class LogTodoUpdated
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  \App\Events\TodoUpdated  $event
     * @return void
     */
    public function handle(TodoUpdated $event)
    {
        $request = $event->request;

        // Convert request object to a string representation
        $requestData = json_encode($request->all());

        $dt = new DateTime(); // Create a new instance of DateTime

        // Store request data to log
        Log::info('Todo updated: ' . $requestData . ' at '. $dt->format('Y-m-d H:i:s'));

        // Handle the event and perform necessary actions
    }

}
