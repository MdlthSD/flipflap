<?php

use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// CRUD standar Media: index, store, show, update, destroy
// parameters() dipakai agar nama parameter route = {media} (default Laravel: {medium})
Route::apiResource('media', MediaController::class)->parameters(['media' => 'media']);

// Data pengguna (read-only)
Route::get('/users', [UserController::class, 'index']);
Route::get('/users/{user}', [UserController::class, 'show']);

// Custom action di luar CRUD standar: kelola koleksi media pengguna (attach/detach pivot)
Route::get('/users/{user}/collection', [UserController::class, 'collection']);
Route::post('/users/{user}/collection', [UserController::class, 'addToCollection']);
Route::delete('/users/{user}/collection/{media}', [UserController::class, 'removeFromCollection']);
