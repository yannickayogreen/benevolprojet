<?php

use App\Http\Controllers\StructureController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BenevoleController;
use App\Http\Controllers\AdministrateurController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ChargeStructurController;
use App\Models\User;


// Route::match(['get','post'],'/structure/login',[StructureController::class,'login'])->name('structure.login');
// Route::match(['get','post'],'/structure/forgot_password',[StructureController::class,'forgot_password'])->name('structure.forgot_password');
// Route::match(['get','post'],'/structure/reset_password/{token?}',[StructureController::class,'reset_password'])->name('structure.reset_password');

Route::get('/structure/dashboard',[StructureController::class,'index'])->name('structure.dashboard');
Route::get('/structure/profile',[StructureController::class,'profile'])->name('structure.profile');
Route::get('/structure/missions/acceptee',[StructureController::class,'index_missions_acceptée'])->name('structure.missions.acceptee');
Route::get('/structure/missions/refusee',[StructureController::class,'index_missions_refusée'])->name('structure.missions.refusee');
Route::get('/structure/missions/terminee',[StructureController::class,'index_missions_terminee'])->name('structure.missions.terminee');
Route::get('/structure/missions/parametree',[StructureController::class,'index_missions_parametree'])->name('structure.missions.parametree');
Route::get('/structure/missions/editer/{mission}',[StructureController::class,'editer_mission'])->name('structure.missions.editer');
Route::post('/structure/missions/update/{mission}',[StructureController::class,'update_mission'])->name('structure.missions.update');
Route::get('/structure/contact',[StructureController::class,'contact'])->name('structure.contact');


Route::get('/structure/missions/index',[StructureController::class,'index_missions'])->name('structure.missions.index');
Route::match(['get', 'post'], '/structure/missions/create', [StructureController::class,'create_mission'])->name('structure.missions.create');
Route::get('/structure/missions/show/{mission}',[StructureController::class,'show_mission'])->name('structure.missions.show');
Route::get('/structure/missions/choose/{mission}/{user}',[StructureController::class,'choose_chief'])->name('structure.missions.choose');
Route::get('/structure/missions/launch/{mission}',[StructureController::class,'launch_mission'])->name('structure.missions.launch');
Route::get('/structure/missions/stop/{mission}',[StructureController::class,'stop_mission'])->name('structure.missions.stop');
Route::get('/structure/missions/accept/{mission}/{user}',[StructureController::class,'accept_user'])->name('structure.missions.accept_user');
Route::get('/structure/missions/refuse/{mission}/{user}',[StructureController::class,'refuse_user'])->name('structure.missions.refuse_user');
Route::get('/structure/missions/show/{mission}/{user}',[StructureController::class,'show_user'])->name('structure.missions.show_user');
Route::get('/structure/missions/index',[StructureController::class,'index_missions'])->name('structure.missions.index');

Route::get('/', function () {

    return view('Auth.login');


});


Route::get('/create_compte',[AuthController::class,'create_compte']);
Route::get('/create_structure',[AuthController::class,'create_structure']);
Route::get('/BenevoleCocan',[AuthController::class,'Benevole_compte']);
Route::post('/create_benevole',[AuthController::class,'create_benevole']);





Route::post('/inscription',[AuthController::class,'inscription'])->name("inscription");
Route::any('/login',[AuthController::class,'login'])->name("login");
Route::get('/logout',[AuthController::class,'logout'])->name("logout");
Route::get('/forgot-password',[AuthController::class,'forgot_password'])->name('password.request');
Route::post('/forgot-password',[AuthController::class,'forgot_password'])->name("password.email");
Route::get('/reset-password/{token}',[AuthController::class,'reset_password'])->name('password.reset');
Route::post('/reset-password',[AuthController::class,'reset_password'])->name('password.update');



//BENEVOLE


Route::get('/dashboard_benevole', [BenevoleController::class, 'index'])->name('dashboard');
Route::get('/profile_benevole', [BenevoleController::class, 'profile'])->name('profile');
Route::post('/update_profile_benevole', [BenevoleController::class, 'updateProfile'])->name('updte_profile_benevole');
Route::get('/consulter_mission_benevole', [BenevoleController::class, 'consultermission']);
Route::get('/boitereception_mission_benevole', [BenevoleController::class, 'boitereception']);
Route::post('/update_password', [BenevoleController::class, 'updatePassword'])->name('updatePassword');

//Administrateur

//Route::get('/dashboard_administrateur', [AdministrateurController::class, 'index']);

Route::get('/dashboard_administrateur', [AdminController::class,'index'])->name('dashboard_administrateur');
Route::get('/Liste_acteur', [AdminController::class,'ListeUser'])->name('liste_acteur');
Route::get('/edit_acteurView/{id}', [AdminController::class,'edit'])->name('edit_acteurView');
Route::any('/edit_acteur/{id}', [AdminController::class,'update']);
Route::any('/delete_acteur/{id}', [AdminController::class,'destroy']);
Route::get('/Ajoute_acteurView', [AdminController::class,'create'])->name('Ajoute_acteurView');
Route::post('/Ajoute_acteur', [AdminController::class,'store']);



Route::get('/admin_statistiques', [AdminController::class, 'statistiques']);
Route::post('admin_envoi-attestations', [AdminController::class, 'envoiAttestations']);


// Routes pour le chargé de structure
Route::resource('charge-structur/structures', ChargeStructurController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
Route::resource('charge-structur/missions', ChargeStructurController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
Route::post('charge-structur/categorise-benevoles', [ChargeStructurController::class, 'categoriseBenevoles']);
Route::get('charge-structur/inscriptions', [ChargeStructurController::class, 'inscriptions']);
Route::post('charge-structur/rapports', [ChargeStructurController::class, 'consolideRapports']);

Route::get('charge-structur/editer_benevole/{id}', [ChargeStructurController::class, 'editer_benevole']);
Route::any('edit_benevole/{id}', [ChargeStructurController::class, 'edit_benevole']);



Route::get('liste_mission_en_attente', [ChargeStructurController::class, 'liste_mission'])->name('mission_en_attente');
Route::get('liste_mission_en_cours', [ChargeStructurController::class, 'liste_mission_en_cours'])->name('mission_en_cours');
Route::get('liste_mission_terminer', [ChargeStructurController::class, 'liste_mission_terminer'])->name('liste_mission_terminer');
Route::get('liste_mission_refuser', [ChargeStructurController::class, 'liste_mission_refuser'])->name('liste_mission_refuser');

Route::get('detail_mission/{id}', [ChargeStructurController::class, 'detail_mission'])->name('detail_mission_structure');


Route::get('mission_accepte', [ChargeStructurController::class, 'mission_accepte'])->name('mission_accepte');
Route::get('liste_benevole_structure', [ChargeStructurController::class, 'liste_benevole_structure'])->name('liste_benevole_structure');
Route::get('add_catégorie_view', [ChargeStructurController::class, 'add_catégorie_view'])->name('add_catégorie_view');

Route::post('Ajoute_catégorie', [ChargeStructurController::class, 'Ajoute_catégorie']);
Route::get('Editer_catégorieview/{id}', [ChargeStructurController::class, 'editcategorie']);

Route::post('Editer_catégorie/{id}', [ChargeStructurController::class, 'updatecategorie']);
Route::any('Supprimer_catégorie/{id}', [ChargeStructurController::class, 'deletecategorie']);
Route::get('/import_benevole',[ChargeStructurController::class,'import_benevole']);
Route::post('/importer_benevole',[ChargeStructurController::class,'importer_benevole']);


Route::get('/update_statut_mission/{id}/{valeur}', [ChargeStructurController::class, 'updateStatus'])->name('missions.accepter');

Route::get('/missions/disponibles', [BenevoleController::class, 'missions_dispo'])->name('missions.disponibles');
Route::get('/missions/show/{id}', [BenevoleController::class, 'show_mission'])->name('missions.show_mission');
Route::get('/missions/postuler/{id}', [BenevoleController::class, 'postuler'])->name('missions.postuler');
Route::get('/missions/depostuler/{id}', [BenevoleController::class, 'depostuler'])->name('missions.depostuler');
Route::get('/missions/postulees', [BenevoleController::class, 'missions_postule'])->name('missions.postulees');
Route::get('/missions/en-cours', [BenevoleController::class, 'en_cours'])->name('missions.en_cours');
Route::get('/missions/terminees', [BenevoleController::class, 'missions_terminees'])->name('missions.terminees');
Route::get('/missions/refusees', [BenevoleController::class, 'missions_refusees'])->name('missions.refusees');
$mesroutes=['mesattestations'];

Route::get('/mesattestations', function(){
    return view('benevole.mesattestations');
});
Route::get('/pointage', function(){
    return view('benevole.pointage');
});
Route::get('/faq', function(){
    return view('benevole.faq');
});
Route::get('/support', function(){
    return view('benevole.support');
});
