<?php

use App\Http\Controllers\RoleController;
use App\Http\Controllers\PractitionerController;
use Illuminate\Support\Facades\Route;

//SYNTAX
//Method, Route name, CallBack/Controller, Action
//get/post

Route::get('/', function () {
    return view('welcome');
});

// Route::get('roles', function () {
//     return view('roles.index');
// });

// Route::get('roles', [RoleController::class, 'index'])->name('roles.index');
// Route::get('roles/create', [RoleController::class, 'create'])->name('roles.create');
// Route::get('roles/store', [RoleController::class, 'store'])->name('roles.store');
// Route::get('roles/edit', [RoleController::class, 'edit'])->name('roles.edit');

Route::resource('roles', RoleController::class);
//Route::resource('practitioners', PractitionerController::class);



Route::get('testcontact', function () {
    return view('test.contact');
});

Route::get('testabout', function () {
    return view('test.about');
});

Route::get('testhome', function () {
    return view('test.home');
});



Route::get('/', function () {
    return view('frontend.home');
});

Route::get('/about', function () {
    return view('frontend.about');
});

Route::get('/verify', function () {
    return view('frontend.verify');
});

Route::get('/mkubwa', function () {
    return view('frontend.admin');
});
