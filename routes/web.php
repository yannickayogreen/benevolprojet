<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BenevoleController;
use App\Http\Controllers\AdministrateurController;


Route::get('/', function () {

    return view('Auth.login');


});


Route::get('/create_compte', function () {

    return view('Auth.create_compte');


});


Route::post('/inscription',[AuthController::class,'inscription'])->name("inscription");
Route::post('/login',[AuthController::class,'login'])->name("login");



//BENEVOLE


Route::get('/dashboard_benevole', [BenevoleController::class, 'index'])->name('dashboard');
Route::get('/profile_benevole', [BenevoleController::class, 'profile'])->name('profile');
Route::post('/update_profile_benevole', [BenevoleController::class, 'updateProfile'])->name('updte_profile_benevole');
Route::get('/consulter_mission_benevole', [BenevoleController::class, 'consultermission']);
Route::get('/boitereception_mission_benevole', [BenevoleController::class, 'boitereception']);

//Administrateur

Route::get('/dashboard_administrateur', [AdministrateurController::class, 'index']);
