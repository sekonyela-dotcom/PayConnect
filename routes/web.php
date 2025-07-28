<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RolesController;
use App\Models\Roles;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/register', function () {
    return view('auth.register');
})->name('register.form');

Route::post('/register', [UserController::class, 'register'])->name('register');


Route::get('/login', function () {
    return view('auth.login');
})->name('login.form');

Route::post('/login', [UserController::class, 'login'])->name('login');

Route::post('/logout', [UserController::class, 'logout'])->name('logout')->middleware('auth');

// Show form with or without roles
Route::get('/roles', function () {
    return view('roles');
})->name('roles.view')->middleware('auth');


// Add role
Route::post('/roles', [RolesController::class, 'store'])->name('roles');

// Show all roles
Route::get('/roles/show', [RolesController::class, 'showAll'])->name('roles.show');

// Edit & Update
Route::get('/roles/edit/{id}', [RolesController::class, 'edit'])->name('roles.edit');
Route::put('/roles/update/{id}', [RolesController::class, 'update'])->name('roles.update');

// Delete
Route::delete('/roles/delete/{id}', [RolesController::class, 'destroy'])->name('roles.delete');

//Search 
Route::get('/roles/search', [RolesController::class, 'search'])->name('roles.search');

