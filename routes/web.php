<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\postController;

Route::get('/', function () {
    return view('welcome');
});

// Define a route for the post method in postController
Route::get('/post/{name}/{last_name}',[postController::class,'post']);