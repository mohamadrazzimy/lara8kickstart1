<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CheckTitleContainsPHP
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle($request, Closure $next)
    {
        $title = $request->input('task');

        if ($request->isMethod('post')) {
           $title = $request->input('task');

           if (!str_contains($title, 'PHP')) {
               Log::warning("Title does not contain 'PHP': $title");
           }
       }
        return $next($request);
    }

    public function terminate($request, $response)
    {
        // Perform additional actions after the response has been sent
        // For example, you can log a message
        Log::info('Terminable middleware executed');
    }


}
