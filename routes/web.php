<?php

use App\Http\Controllers\BasicController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\Post\CreateController;
use App\Http\Controllers\Post\DeleteController;
use App\Http\Controllers\Post\EditController;
use App\Http\Controllers\Post\IndexController;
use App\Http\Controllers\Admin\Post\IndexController as AdminIndexController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
//use App\Http\Controllers\Admin\Post\IndexController;
use App\Http\Controllers\Post\ShowController;
use App\Http\Controllers\Post\StoreController;
use App\Http\Controllers\Post\UpdateController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/post/{id}/{name}', function ($id, $name) {
//     return "result 1: $id, res2: $name ";
// });

Route::get('/', [HomeController::class, 'index'])->middleware('auth')->name('home');
// Маршруты, доступные только для гостей (неавторизованных)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm']);
    Route::post('/login', [LoginController::class, 'login']);
    // другие гостевые роуты...
});

// Маршрут для выхода (только для авторизованных)
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth');




Route::get('/about', [BasicController::class, 'about'])->name('about');
Route::get('/contact', [BasicController::class, 'contact'])->name('contact');
// Route::post('/contact/123', function () {
//     //dd(Request::all());
//     return redirect('/contact')->withInput();
// })->name('contact.post');
Route::post('/contact', [BasicController::class, 'submit'])->name('contact.post');



    // Route::get('/posts', [PostController::class, 'index'])->name('posts');
    // Route::get('/posts/create', [PostController::class, 'create'])->name('posts.one.create');
    // Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    // Route::get('/posts/{id}', [PostController::class, 'show'])->name('posts.one');
    // Route::get('/posts/{id}/edit', [PostController::class, 'edit'])->name('posts.one.edit');
    // Route::get('/posts/{id}/delete', [PostController::class, 'delete'])->name('posts.one.delete');
    // Route::post('/posts/{id}/edit', [PostController::class, 'update'])->name('posts.edit');
Route::group(['namespace' => 'App\Http\Controllers\Post'], function(){
    Route::get('/posts', IndexController::class)->name('posts');
     Route::get('/posts/create', CreateController::class)->name('posts.one.create');
     Route::post('/posts', StoreController::class)->name('posts.store');
     Route::get('/posts/{id}', ShowController::class)->name('posts.one');
     Route::get('/posts/{id}/edit', EditController::class)->name('posts.one.edit');
     Route::get('/posts/{id}/delete', DeleteController::class)->name('posts.one.delete');
     Route::post('/posts/{id}/edit', UpdateController::class)->name('posts.edit');

});




Route::group(['namespace' => 'App\Http\Controllers\Admin', 'prefix' => 'admin', 'middleware' => 'admin'], function(){

    Route::group(['namespace' => 'Post'], function(){
        Route::get('/post', AdminIndexController::class)->name('admin.post.index');
    });

});




Route::get('/comments/autocreate', [CommentController::class, 'autocreate'])->name('comments.autocreate');
Route::get('/comments', [CommentController::class, 'index'])->name('comments');
Route::get('/comments/{id}/delete', [CommentController::class, 'delete'])->name('comments.one.delete');
Route::get('/comments/{id}/restore', [CommentController::class, 'restore'])->name('comments.one.restore');
Route::get('/comments/first_or_create', [CommentController::class, 'firstOrCreate'])->name('comments.one.firstorcreate');
Route::get('/comments/update_or_create', [CommentController::class, 'updateOrCreate'])->name('comments.one.opdateorcreate');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
