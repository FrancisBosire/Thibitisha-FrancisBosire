<?php
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
//127.0.0.1:8000/test/home
 
Route::get('test/home', function () {
    return view('test.home');
});
 
Route::get('test/about', function () {
    return view('test.about');
});
 
Route::get('test/contact', function () {
    return view('test.contact');
});

// Route::get('roles', function () {
//     return view('roles.index');
// });

Route::get('roles', [RoleController::class, 'index'])->name('roles.index');
