<?php

use App\Http\Controllers\StructureController;
use Illuminate\Support\Facades\Route;

// Route::match(['get','post'],'/structure/login',[StructureController::class,'login'])->name('structure.login');
// Route::match(['get','post'],'/structure/forgot_password',[StructureController::class,'forgot_password'])->name('structure.forgot_password');
// Route::match(['get','post'],'/structure/reset_password/{token?}',[StructureController::class,'reset_password'])->name('structure.reset_password');

Route::get('/structure/missions/index',[StructureController::class,'index'])->name('structure.missions.index');
Route::match(['get', 'post'], '/structure/missions/create', [StructureController::class,'create'])->name('structure.missions.create');
Route::get('/structure/missions/show/{mission}',[StructureController::class,'show'])->name('structure.missions.show');
Route::get('/structure/missions/choose/{mission}/{user}',[StructureController::class,'choose'])->name('structure.missions.choose');

Route::get('/', function () {
    return view('structure.missions.index');
});
