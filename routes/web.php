<?php

use App\Http\Controllers\Blog\BlogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Dashboard\PermissionController;
use App\Http\Controllers\Dashboard\PostController;
use App\Http\Controllers\Dashboard\RoleController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\User\ProfileController;
use Illuminate\Support\Facades\Route;


/*Route::get('/', function () {
    return view('welcome');
});*/

// Route::get('/', [PostController::class, 'index']);
// Route::get('/post/create', [PostController::class, 'create']);
// Route::get('/post/{post}', [PostController::class, 'edit']);

// Route::get('/post/delete/{category}', [PostController::class, 'destroy']);

Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

route::resource('post', PostController::class);
route::resource('category', CategoryController::class);
route::resource('user', UserController::class);
route::resource('permission', PermissionController::class);
route::resource('role', RoleController::class);
// route::resource('profile', ProfileController::class);

Route::group(['prefix' => 'blog'], function() {
    Route::get('/', [BlogController::class, 'index'])->name('blog.index');;
    Route::get('/{post}', [BlogController::class, 'show'])->name('blog.index');
});

