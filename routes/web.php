<?php

use App\Http\Controllers\StructureController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BenevoleController;
use App\Http\Controllers\AdministrateurController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EnroleurController;
use App\Http\Controllers\ChargeStructurController;
use App\Http\Controllers\MinistreController;
use App\Models\User;


// Route::match(['get','post'],'/structure/login',[StructureController::class,'login'])->name('structure.login');
// Route::match(['get','post'],'/structure/forgot_password',[StructureController::class,'forgot_password'])->name('structure.forgot_password');
// Route::match(['get','post'],'/structure/reset_password/{token?}',[StructureController::class,'reset_password'])->name('structure.reset_password');
Route::middleware(['Isconnect'])->group(function () {
Route::get('/structure/dashboard',[StructureController::class,'index'])->name('structure.dashboard');
Route::get('/structure/profile',[StructureController::class,'profile'])->name('structure.profile');
Route::get('/structure/missions/acceptee',[StructureController::class,'index_missions_acceptée'])->name('structure.missions.acceptee');
Route::get('/structure/missions/refusee',[StructureController::class,'index_missions_refusée'])->name('structure.missions.refusee');
Route::get('/structure/missions/terminee',[StructureController::class,'index_missions_terminee'])->name('structure.missions.terminee');
Route::get('/structure/missions/parametree',[StructureController::class,'index_missions_parametree'])->name('structure.missions.parametree');
Route::get('/structure/missions/editer/{mission}',[StructureController::class,'editer_mission'])->name('structure.missions.editer');
Route::post('/structure/missions/update/{mission}',[StructureController::class,'update_mission'])->name('structure.missions.update');
Route::get('/structure/contact',[StructureController::class,'contact'])->name('structure.contact');
Route::get('/structure/contact',[StructureController::class,'contact'])->name('structure.contact');


Route::get('/structure/missions/index',[StructureController::class,'index_missions'])->name('structure.missions.index');
Route::match(['get', 'post'], '/structure/missions/create', [StructureController::class,'create_mission'])->name('structure.missions.create');
Route::get('/structure/missions/show/{mission}',[StructureController::class,'show_mission'])->name('structure.missions.show');
Route::get('/structure/missions/choose/{mission}/{user}',[StructureController::class,'choose_chief'])->name('structure.missions.choose');
Route::get('/structure/missions/launch/{mission}',[StructureController::class,'launch_mission'])->name('structure.missions.launch');
Route::post('/structure/missions/stop/{mission}',[StructureController::class,'stop_mission'])->name('structure.missions.stop');
Route::get('/structure/missions/accept/{mission}/{user}',[StructureController::class,'accept_user'])->name('structure.missions.accept_user');
Route::get('/structure/missions/refuse/{mission}/{user}',[StructureController::class,'refuse_user'])->name('structure.missions.refuse_user');
Route::get('/structure/missions/show/{mission}/{user}',[StructureController::class,'show_user'])->name('structure.missions.show_user');
Route::get('/structure/missions/index',[StructureController::class,'index_missions'])->name('structure.missions.index');

Route::get('/voir_rapport/{id}',[StructureController::class,'voir_rapport'])->name('voir_rapport');
Route::get('/template_structure',[StructureController::class,'template_structure'])->name('template_structure');




//BENEVOLE


Route::get('/dashboard_benevole', [BenevoleController::class, 'index'])->name('dashboard');
Route::get('/profile_benevole', [BenevoleController::class, 'profile'])->name('profile');
Route::post('/update_profile_benevole', [BenevoleController::class, 'updateProfile'])->name('updte_profile_benevole');
Route::get('/consulter_mission_benevole', [BenevoleController::class, 'consultermission']);
Route::get('/boitereception_mission_benevole', [BenevoleController::class, 'boitereception']);
Route::post('/update_password', [BenevoleController::class, 'updatePassword'])->name('updatePassword');

//Administrateur

//Route::get('/dashboard_administrateur', [AdministrateurController::class, 'index']);

Route::get('/parametrer_enroler', [AdminController::class,'parametrer_enroler'])->name('parametrer_enroler');

Route::get('/dashboard_administrateur', [AdminController::class,'index'])->name('dashboard_administrateur');
Route::get('/Liste_acteur', [AdminController::class,'ListeUser'])->name('liste_acteur');
Route::get('/edit_acteurView/{id}', [AdminController::class,'edit'])->name('edit_acteurView');
Route::any('/edit_acteur/{id}', [AdminController::class,'update']);
Route::any('/delete_acteur/{id}', [AdminController::class,'destroy']);
Route::get('/Ajoute_acteurView', [AdminController::class,'create'])->name('Ajoute_acteurView');
Route::post('/Ajoute_acteur', [AdminController::class,'store']);

Route::get('/Ajoute_benevoleVip_view', [AdminController::class,'ajoutbenevoleVipview'])->name('Ajoute_benevoleVip_view');
Route::post('/Ajoute_benevole_vip', [AdminController::class,'Ajoute_benevoleVip'])->name('Ajoute_benevoleVip');
Route::get('/Liste_benevoleVip_view', [AdminController::class,'listebenevoleVipview'])->name('Liste_benevoleVip_view');
Route::get('/editer_benevole/{id}', [AdminController::class,'editerbenevoleVipview'])->name('editer_benevole');
Route::any('/update_benevole/{id}', [AdminController::class,'update_benevole'])->name('update_benevole');

Route::get('/Liste_mission_vip', [AdminController::class,'Liste_mission_vip'])->name('Liste_mission_vip');
Route::any('/detail_mission_vip/{id}', [AdminController::class,'detail_mission_vip'])->name('detail_mission_vip');
Route::get('/ajouter_mission_vip_view', [AdminController::class,'ajouter_mission_vip_view'])->name('ajouter_mission_vip_view');
Route::post('/ajouter_mission_vip', [AdminController::class,'ajouter_mission_vip'])->name('ajouter_mission_vip');
Route::get('/parametrer_mission_vip_view', [AdminController::class,'parametrer_mission_vip_view'])->name('parametrer_mission_vip_view');
Route::post('/add_structrue_post', [AdminController::class,'add_structrue_post'])->name('add_structrue_post');
Route::post('/valide_structure', [AdminController::class,'valide_structure'])->name('valide_structure');
Route::get('/valide_attente', [AdminController::class,'valide_attente'])->name('valide_attente');
Route::get('/detail_attente/{id}', [AdminController::class,'detail_attente'])->name('detail_attente');
Route::get('/valide_structure/{id}/{valeur}', [AdminController::class,'valide_structure'])->name('valide_structure1');
Route::get('/editer_mission_vip/{id}', [AdminController::class,'editer_mission_vip'])->name('editer_mission_vip');
Route::post('/update_mission_vip/{id}', [AdminController::class,'update_mission_vip'])->name('update_mission_vip');
Route::get('/voir_doc/{id}', [AdminController::class,'voir_doc'])->name('voir_doc');

Route::get('/export_benevole', [AdminController::class,'export'])->name('export_benevole');







Route::get('/ajout_enroler', function(){
    return view('OSCN.Enroleurs.add_enroleurs');
});




Route::get('/statistique_benevole', [AdminController::class,'statistique_benevole']);
Route::get('/statistique_missions', [AdminController::class, 'statistique_missions']);
Route::get('/statistique_region_admin_view', [AdminController::class, 'stat_regionview']);
Route::post('/statistique_region_admin', [AdminController::class, 'stat_region']);
Route::get('/viewdetailbenevole/{id}', [AdminController::class, 'viewdetailbenevole']);


Route::get('/parametrer_structure_admin', [AdminController::class,'liste_structure_admin']);

Route::get('/structures/{id}', [AdminController::class, 'show'])->name('structures.show1');
Route::get('/structures/{id}/edit', [AdminController::class, 'edit'])->name('structures.edit1');
Route::put('/structures/{id}', [AdminController::class, 'update'])->name('structures.update1');
Route::delete('/structures/{id}', [AdminController::class, 'destroy'])->name('structures.destroy1');
Route::get('/structures_add', [AdminController::class, 'add_struct']);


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


Route::get('/charge-structur/add_structure_view',[ChargeStructurController::class,'add_structure_view'])->name('structure.add_structure_view');

Route::get('liste_mission_en_attente', [ChargeStructurController::class, 'liste_mission'])->name('mission_en_attente');
Route::get('liste_mission_en_cours', [ChargeStructurController::class, 'liste_mission_en_cours'])->name('mission_en_cours');
Route::get('liste_mission_terminer', [ChargeStructurController::class, 'liste_mission_terminer'])->name('liste_mission_terminer');
Route::get('liste_mission_refuser', [ChargeStructurController::class, 'liste_mission_refuser'])->name('liste_mission_refuser');
Route::get('liste_mission_cloturer', [ChargeStructurController::class, 'liste_mission_cloturer'])->name('liste_mission_cloturer');

Route::post('/missions/{mission}/evaluate', [ChargeStructurController::class, 'evaluate'])->name('structure.missions.evaluate');
Route::get('mission_lancer', [ChargeStructurController::class, 'mission_lancer'])->name('mission_lancer');
Route::post('joindre_rapport/{mission}', [ChargeStructurController::class, 'joindre_rapport'])->name('joindre_rapport');


Route::get('detail_mission/{id}', [ChargeStructurController::class, 'detail_mission'])->name('detail_mission_structure');


Route::get('mission_accepte', [ChargeStructurController::class, 'mission_accepte'])->name('mission_accepte');
Route::get('liste_benevole_structure', [ChargeStructurController::class, 'liste_benevole_structure'])->name('liste_benevole_structure');
Route::get('add_catégorie_view', [ChargeStructurController::class, 'add_catégorie_view'])->name('add_catégorie_view');
Route::get('/template_oscn', [ChargeStructurController::class, 'template_structure'])->name('template_oscn');


Route::post('Ajoute_catégorie', [ChargeStructurController::class, 'Ajoute_catégorie']);
Route::get('Editer_catégorieview/{id}', [ChargeStructurController::class, 'editcategorie']);

Route::post('Editer_catégorie/{id}', [ChargeStructurController::class, 'updatecategorie']);
Route::any('Supprimer_catégorie/{id}', [ChargeStructurController::class, 'deletecategorie']);
Route::get('/import_benevole',[ChargeStructurController::class,'import_benevole']);
Route::post('/importer_benevole',[ChargeStructurController::class,'importer_benevole']);

Route::any('/update_statut_mission/{id}/{valeur}', [ChargeStructurController::class, 'updateStatus'])->name('missions.accepter');
Route::any('/update_repport/{id}', [ChargeStructurController::class, 'update_repport']);


Route::get('/missions/disponibles', [BenevoleController::class, 'missions_dispo'])->name('missions.disponibles');
Route::get('/missions/show/{id}', [BenevoleController::class, 'show_mission'])->name('missions.show_mission');
Route::get('/missions/postuler/{id}', [BenevoleController::class, 'postuler'])->name('missions.postuler');
Route::get('/missions/depostuler/{id}', [BenevoleController::class, 'depostuler'])->name('missions.depostuler');
Route::get('/missions/postulees', [BenevoleController::class, 'missions_postule'])->name('missions.postulees');
Route::get('/missions/en-cours', [BenevoleController::class, 'en_cours'])->name('missions.en_cours');
Route::get('/missions/terminees', [BenevoleController::class, 'missions_terminees'])->name('missions.terminees');
Route::get('/missions/refusees', [BenevoleController::class, 'missions_refusees'])->name('missions.refusees');
Route::get('/pointage', [BenevoleController::class, 'pointage'])->name('pointage');
Route::get('/pointage_show/{id}', [BenevoleController::class, 'pointage_show'])->name('pointage_show');
Route::get('/pointages/{id}', [BenevoleController::class, 'show'])->name('pointages.show');

Route::post('/missions/pointage', [BenevoleController::class, 'store'])->name('missions.pointage.store');
Route::post('/rapport_chef_equipe/{mission}', [BenevoleController::class, 'rapport_chef_equipe'])->name('rapport_chef_equipe');

Route::get('/template_benevole', [BenevoleController::class, 'template_structure'])->name('template_benevole');
Route::get('/generate-pdf/{id}', [BenevoleController::class, 'generatePdf']);
Route::get('/mesattestations', [BenevoleController::class, 'mesattestations']);
Route::get('/mesnotification', [BenevoleController::class, 'mesnotification']);

Route::prefix('enroleur')->group(function () {
    Route::get('/dashboard',[EnroleurController::class,'index'])->name('enroleur.dashboard');
    Route::get('missions', [EnroleurController::class, 'index_missions'])->name('enroleur.missions.index');
    Route::get('missions/acceptee', [EnroleurController::class, 'index_missions_acceptée'])->name('enroleur.missions.acceptée');
    Route::get('missions/refusee', [EnroleurController::class, 'index_missions_refusée'])->name('enroleur.missions.refusée');
    Route::get('missions/terminee', [EnroleurController::class, 'index_missions_terminee'])->name('enroleur.missions.terminee');
    Route::get('missions/parametree', [EnroleurController::class, 'index_missions_parametree'])->name('enroleur.missions.parametree');
    Route::get('missions/{mission}/edit', [EnroleurController::class, 'editer_mission'])->name('enroleur.missions.edit');
    Route::any('missions/{mission}/update', [EnroleurController::class, 'update_mission'])->name('enroleur.missions.update');
    Route::any('missions/create', [EnroleurController::class, 'create_mission'])->name('enroleur.missions.create');
    Route::post('missions', [EnroleurController::class, 'create_mission'])->name('enroleur.missions.store');
    Route::get('missions/{mission}', [EnroleurController::class, 'show_mission'])->name('enroleur.missions.show');
    Route::put('missions/{mission}/launch', [EnroleurController::class, 'launch_mission'])->name('enroleur.missions.launch');
    Route::post('missions/{mission}/stop', [EnroleurController::class, 'stop_mission'])->name('enroleur.missions.stop');
    Route::get('missions/{mission}/user/{user}/chief', [EnroleurController::class, 'choose_chief'])->name('enroleur.missions.choose_chief');
    Route::put('missions/{mission}/user/{user}/accept', [EnroleurController::class, 'accept_user'])->name('enroleur.missions.accept_user');
    Route::put('missions/{mission}/user/{user}/refuse', [EnroleurController::class, 'refuse_user'])->name('enroleur.missions.refuse_user');
    Route::get('missions/{mission}/user/{user}', [EnroleurController::class, 'show_user'])->name('enroleur.missions.show_user');
    Route::get('template', [EnroleurController::class, 'template_structure'])->name('enroleur.template');
    Route::get('/addbenevole', [EnroleurController::class, 'addbenevole'])->name('enroleur.ajoutbenevevole');
    Route::get('/liste_benevoles', [EnroleurController::class, 'liste_benevoles'])->name('enroleur.liste_benevoles');
    Route::get('/show_benevoles/{user}', [EnroleurController::class, 'show_benevoles'])->name('enroleur.show_benevoles');
    Route::get('/edit_benevoles/{user}', [EnroleurController::class, 'edit_benevoles'])->name('enroleur.edit_benevoles');
    Route::any('/update_benevole_enroleur/{id}', [EnroleurController::class, 'update_benevoles'])->name('enroleur.edit_benevole');


});


/**** MINISTRE  */


Route::prefix('ministre')->group(function () {

    Route::get('/dashboard',[MinistreController::class,'index'])->name('ministre.dashboard');
    Route::get('missions', [MinistreController::class, 'index_missions'])->name('ministre.missions.index');
    Route::get('statistique_mission', [MinistreController::class, 'statistiques_missions'])->name('ministre.statistique_mission');
    Route::get('/generale', [MinistreController::class, 'statistiques_generale'])->name('ministre.generale');

    Route::get('/stat_regionview', [MinistreController::class, 'stat_regionview'])->name('ministre.stat_regionview');
    Route::post('/stat_region', [MinistreController::class, 'stat_region'])->name('ministre.stat_region');


});

});
$mesroutes=['mesattestations'];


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




Route::get('/faq', function(){
    return view('benevole.faq');
});
Route::get('/support', function(){
    return view('benevole.support');
});

Route::get('/statistique_360', function(){
    return view('OSCN.Statistiques.statistique');
});




Route::get('/statistique_structure', function(){
    return view('OSCN.Statistiques.structure');
});


Route::get('/faq', function(){
    return view('OSCN.Statistiques.faq');
});


Route::get('/support', function(){
    return view('OSCN.Statistiques.contact');
});
