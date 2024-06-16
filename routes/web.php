<?php

use App\Http\Controllers\StructureController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BenevoleController;
use App\Http\Controllers\AdministrateurController;
use App\Models\Participation;
use App\Models\User;


// Route::match(['get','post'],'/structure/login',[StructureController::class,'login'])->name('structure.login');
// Route::match(['get','post'],'/structure/forgot_password',[StructureController::class,'forgot_password'])->name('structure.forgot_password');
// Route::match(['get','post'],'/structure/reset_password/{token?}',[StructureController::class,'reset_password'])->name('structure.reset_password');

Route::get('/structure/missions/index',[StructureController::class,'index'])->name('structure.missions.index');
Route::match(['get', 'post'], '/structure/missions/create', [StructureController::class,'create'])->name('structure.missions.create');
Route::get('/structure/missions/show/{mission}',[StructureController::class,'show'])->name('structure.missions.show');
Route::get('/structure/missions/choose/{mission}/{user}',[StructureController::class,'choose'])->name('structure.missions.choose');

Route::get('/', function () {
    $structure=User::find(2)->structure;
    foreach($structure->missions as $mission){
        for($i=0;$i<15;$i++){
            $mission->participations[$i]=Participation::create(['user_id'=>$i+20,'mission_id'=>$mission->id]);
        }
    }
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
