<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('index');

Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'home'])->name('home');
Route::resource('posts', App\Http\Controllers\PostController::class);
Route::resource('comments', App\Http\Controllers\CommentsController::class)->only(['store', 'destroy']);
Route::get('users', [App\Http\Controllers\UserController::class, 'index'])->name('users.index');
Route::post('users/{user}/role', [App\Http\Controllers\UserController::class, 'updateRole'])->name('users.updateRole');
Route::get('comments', [App\Http\Controllers\CommentsController::class, 'index'])->name('comments.index');
