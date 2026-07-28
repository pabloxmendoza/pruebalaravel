<?php

use App\Http\Controllers\Dashboard\PostController;
use Illuminate\Support\Facades\Route;

/*Route::get('/', function () {
    return view('welcome');
});*/

// Route::get('/', [PostController::class, 'index']);
// Route::get('/post/create', [PostController::class, 'create']);
// Route::get('/post/{post}', [PostController::class, 'edit']);

// Route::get('/post/delete/{category}', [PostController::class, 'destroy']);

route::resource('post', PostController::class);

