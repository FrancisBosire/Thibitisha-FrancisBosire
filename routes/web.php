<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\InstitutionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PractitionerController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StatusesController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DegreeController;
use App\Http\Controllers\QualificationController;
use App\Http\Controllers\SpecialitiesController;
use App\Http\Controllers\SubSpecialitiesController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VerificationLogController;
use App\Models\VerificationLog;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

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

//Route::resource('roles', RoleController::class);
//Route::resource('practitioners', PractitionerController::class);



// Route::get('testcontact', function () {
//     return view('test.contact');
// });

// Route::get('testabout', function () {
//     return view('test.about');
// });

// Route::get('testhome', function () {
//     return view('test.home');
// });




//------------open routes(acessible without login)-----------------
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

//display login form
Route::get('login',[UserController::class,'login'])->name('login');

//  handling form submission
Route::post('login',[UserController::class,'authenticate'])->name('authenticate');


//---------------closed/protected routes (accessible after login)-----------------
Route::middleware(['auth'])->group(function () {

Route::resource('roles', RoleController::class);
Route::resource('users',UserController::class);
Route::resource('practitioners',PractitionerController::class);
Route::resource('contacts',ContactController::class);
Route::resource('qualifications', QualificationController::class);
Route::resource('statuses',StatusesController::class);
Route::resource('specialities',SpecialitiesController::class);
Route::resource('subspecialities',SubSpecialitiesController::class);
Route::resource('institutions',InstitutionController::class);
Route::resource('settings',SettingController::class);
Route::resource('degrees',DegreeController::class);
Route::post('users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
Route::post('logout',[UserController::class,'logout'])->name('logout');
Route::get('dashboard',[DashboardController::class,'index'])->name('dashboard');
Route::post('/verify', [VerificationLogController::class, 'checkVerification'])->name('verify.check');


});

