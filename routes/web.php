<?php

use App\Http\Controllers\BasicController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/post/{id}/{name}', function ($id, $name) {
//     return "result 1: $id, res2: $name ";
// });

Route::get('/', [BasicController::class, 'index'])->name('home');

Route::get('/about', [BasicController::class, 'about'])->name('about');

Route::get('/contact', [BasicController::class, 'contact'])->name('contact');

// Route::post('/contact/123', function () {
//     //dd(Request::all());
//     return redirect('/contact')->withInput();
// })->name('contact.post');

Route::post('/contact', [BasicController::class, 'submit'])->name('contact.post');

Route::get('/posts', [PostController::class, 'index'])->name('posts');
