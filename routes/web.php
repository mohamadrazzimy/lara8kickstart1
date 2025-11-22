<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\TodoController;
Route::resource('todos', TodoController::class)
    ->only(['index', 'store', 'update', 'destroy'])
    ->middleware([
        'store' => 'checkTitleContainsPHP',
        'update' => 'checkTitleContainsPHP'
    ]);


use App\Http\Controllers\StoryController;
Route::resource('stories', StoryController::class)->only([
    'index', 'store', 'update', 'destroy'
]);
