<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('items.index');
})->name('home');
Route::get('/items/create', function () {
    return view('items.create');
});
Route::get('/items/{id}', function ($id) {
    return view('items.show', ['itemId' => $id]);
});

Route::post('/items/{id}/claim', function ($id) {
    return back()->with('status', 'Claim request preview submitted.');
});
Route::get('/my-items', function () {
    return view('items.manage');
});
Route::get('/login', function () {
    return view('auth.login');
});

Route::post('/login', function () {
    return back();
});
Route::get('/register', function () {
    return view('auth.register');
});

Route::post('/register', function () {
    return back();
});