<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

// default route
Route::get('/', function () {
    return view('welcome');
});

// route return string
Route::get('/test', function(){
    return 'Hello World!';
});

// view route
Route::view('/greeting', 'greeting');

// view route with data
Route::view('/greeting', 'greeting', ['name' => 'Erika Nazwa']);

// route with parameter
Route::get('/greeting/{name}', function($name){
    return view('greeting', ['name' => $name]);
});

// route dengan controller
Route::controller(UserController::class)->group(function () {
    // Route::get('/greeting', 'index'); // tidak pakai parameter
    Route::get('/greeting/{name}', 'index');
});