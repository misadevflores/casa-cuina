<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // return view('welcome');
    return redirect('admin');
});

// Route::get('/dashboard', function () {
//     return redirect('/admin/dashboard');
// })->middleware(['auth', 'verified']);
