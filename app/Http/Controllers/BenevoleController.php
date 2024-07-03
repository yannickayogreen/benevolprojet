<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Categorie;
use App\Models\Mission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class BenevoleController extends Controller
{
    //

public function pointage(){


    $user = Auth::user();
    $missions = $user->missions()->wherePivot('chef', true)->get();

    return view('benevole.pointage',compact('missions'));
}


public function pointage_show($mission){

    $mission = Mission::where('id',$mission)->first();

    return view('benevole.missions.pointage_show', compact('mission'));
}

    public function index()
    {
        // Vous pouvez ajouter des données supplémentaires à passer à la vue

        return view('benevole.Dashboard');
    }


    public function profile()
    {
        // Vous pouvez ajouter des données supplémentaires à passer à la vue
        $categories=Categorie::all();
        $user = Auth::user();
        return view('benevole.Profile', compact('user','categories'));
    }




    public function updateProfile(Request $request)
    {
        $request->validate([
            'nom' => 'string|max:255',
            'prenoms' => 'string|max:255',
            'contact' => 'string|max:255',
            'email' => 'string|email|max:255',
            'lieu_naissance' => 'string|max:255',
            'sexe' => 'string|in:Masculin,Feminin',
            'nationnalite' => 'string|in:Oui,Non',
            'scolarise' => 'string|in:Oui,Non',
            'handicap' => 'string|in:Oui,Non',
            'piece' => 'string|in:CNI,Attestation d’identité,Extrait de Naissance,Passport',
            'num_piece' => 'string|max:255',
            'lieu_residence' => 'string|max:255',
            'situation_pro' => 'string|in:Travailleur,Etudiant,Elève',

        ]);
        /** @var \App\Models\User $user **/
        $user = Auth::user();
        $user->nom = $request->post('nom');
        $user->prenoms = $request->post('prenoms');
        $user->contact = $request->post('contact');
        $user->email = $request->post('email');
        $user->lieu_naissance = $request->post('lieu_naissance');
        $user->sexe = $request->post('sexe');
        $user->nationnalite = $request->post('nationnalite');
        $user->scolarise = $request->post('scolarise');
        $user->handicap = $request->post('handicap');
        $user->piece = $request->post('piece');
        $user->num_piece = $request->post('num_piece');
        $user->lieu_residence = $request->post('lieu_residence');
        $user->situation_pro = $request->post('situation_pro');
        foreach(Categorie::all() as $categorie){
            if($user->categories->contains('nom',$categorie->nom)){
                $user->categories()->detach($categorie->id);
            }
        }
        foreach($request->post('categories',[]) as $categorie){
            $user->categories()->attach($categorie);
        }
        $user->save();
        return redirect()->back()->with('success', 'Modifier profile avec succès.');
    }



    public function consultermission()
    {

        $mission=Mission::where('statut','accepté')->get();
        return view('benevole.consultermission',compact('mission'));
    }
    public function missions_dispo(){
        $missions=[];
        /** @var \App\Models\User $user **/
        $user=Auth::user();
        $categories=$user->categories;
        foreach(Mission::where('statut','ACCEPTEE')->orderBy('id','desc')->get() as $mission){
            if(!$user->missions()->wherePivot('statut','REFUSEE')->exists() && !$user->missions()->wherePivot('statut','ACCEPTEE')->exists()){
                foreach($categories as $categorie){
                    if($mission->categories->contains('nom',$categorie->nom)){
                        $missions[]=$mission;
                        break;
                    }
                }
            }
        }
        return view('benevole.missions.missions_dispo',compact('missions','user'));
    }
    public function postuler($id){
        /** @var \App\Models\User $user **/
        $user=Auth::user();
        $user->missions()->attach(Mission::find($id));
        $user->missions()->updateExistingPivot($id,['statut'=>'EN COURS']);
        return redirect()->back()->with('success', 'Mission postulée');
    }
    public function depostuler($id){
        /** @var \App\Models\User $user **/
        $user=Auth::user();
        $user->missions()->detach(Mission::find($id));
        return redirect()->back()->with('success', 'Mission dépostulée');
    }
    public function missions_postule(){
        $user=Auth::user();
        $missions=$user->missions->where('statut','ACCEPTEE')->sortBy('id');
        return view('benevole.missions.postulee',compact('missions'));
    }
    public function en_cours(){
        $user=Auth::user();
        $missions=$user->missions->where('statut','EN COURS')->sortBy('id');
        return view('benevole.missions.en_cours',compact('missions'));
    }
    public function missions_terminees(){
        $user=Auth::user();
        $missions=$user->missions->where('statut','TERMINEE')->sortBy('id');
        return view('benevole.missions.missions_terminees',compact('missions'));
    }
    public function missions_refusees(){
        /** @var \App\Models\User $user **/
        $user=Auth::user();
        $missions=$user->missions()->wherePivot('statut','REFUSE')->orderBy('id','desc')->get();
        return view('benevole.missions.missions_refusees',compact('missions'));
    }
    public function show_mission($id){
        /** @var \App\Models\User $user **/
        $user=Auth::user();
        $page=['benevole_mission','all'];
        $mission=Mission::find($id);
        return view('benevole.missions.show_mission',compact('mission','page','user'));
    }



    public function boitereception()
    {


        return view('benevole.boitereception');
    }
    public function updatePassword(Request $request)
    {
        // Validation des champs
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        // Vérification du mot de passe actuel
        if (!Hash::check($request->post('current_password'), Auth::user()->password)) {
            return redirect()->back()->withError(" l'ancien mot de passe est incorrect");

        }

        // Mise à jour du mot de passe
        /** @var \App\Models\User $user **/
        $user=Auth::user();
        $user->update(['password' => Hash::make($request->newPassword)]);

        return redirect()->back()->with('success', 'Votre mot de passe a été mis à jour avec succès.');

    }
}
