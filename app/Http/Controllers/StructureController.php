<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Mission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;


class StructureController extends Controller
{
    public function index_missions(){
        $page=['mission','index'];
        //$user=Auth::user();
        $user=Auth::user();
        $missions=null;
        if($user->structure->missions!==null){
            $missions=$user->structure->missions->sortByDesc('id');
        }
        return view('structure.missions.index',['missions'=>$missions,'page'=>$page]);
    }


    public function index(){
        return view('structure.Dashboard');
    }
    public function create_mission(Request $request){
        if($request->method() == 'GET'){
            $categories=Categorie::all();
            $page=['mission','create'];
            return view('structure.missions.create',compact('categories','page'));
        }
        $user=Auth::user();
        $validate=Validator::make($request->all(),[
            'titre'=>'required|max:255',
            'description'=>'required',
            'lieu'=>'required|max:255',
            'date_debut'=>'required',
            'date_fin'=>'required',
            'effectif'=>'required',
            'categories'=>'required|array',
        ]);
        if($validate->fails()){
            return redirect()->back()->withErrors($validate->errors())->withInput($request->all());
        }
        $titre=$request->input('titre');
        $description=$request->input('description');
        $lieu=$request->input('lieu');
        $date_debut=$request->input('date_debut');
        $date_fin=$request->input('date_fin');
        $effectif=$request->input('effectif');
        $conditions=$request->input('options', []);
        $categories=$request->input('categories', []);
        $mission=Mission::create([
            'structure_id'=>$user->structure->id,
            'reference'=>[

            ],
            'titre'=>$titre,
            'description'=>$description,
            'lieu'=>$lieu,
            'statut'=>'EN ATTENTE',
            'date_debut'=>$date_debut,
            'date_fin'=>$date_fin,
            'effectif'=>$effectif,
            'conditions'=>$conditions
        ]);
        foreach($categories as $categorie){
            $categorie=Categorie::find($categorie);
            $categorie->missions()->attach($mission->id);
        }
        return redirect()->route('structure.missions.index')->with('success','Mission ajoutée avec succès');
    }
    public function show_mission(Mission $mission){

        $page=['mission','show'];


        return view('structure.missions.show',['mission'=>$mission,'page'=>$page]);
    }
    public function launch_mission(Mission $mission){
        $mission->statut='EN COURS';
        $mission->save();
        return view('structure.missions.show',['mission'=>$mission])->with('success','Mission lancée');
    }
    public function stop_mission(Mission $mission){
        $mission->statut='TERMINEE';
        $mission->save();
        return view('structure.missions.show',['mission'=>$mission])->with('success','Mission terminée');
    }
    public function choose_chief(Mission $mission, User $user){
        $mission->users()->updateExistingPivot($user->id,['chef'=>true]);
        return redirect()->back()->with('success','Bénévole-chef choisi');
    }
    public function accept_user(Mission $mission, User $user){
        $mission->users()->updateExistingPivot($user->id,['statut'=>'ACCEPTEE']);
        return redirect()->back()->with('success','Utilisateur accepté');
    }
    public function refuse_user(Mission $mission, User $user){
        $mission->users()->updateExistingPivot($user->id,['statut'=>'REFUSEE']);
        return redirect()->back()->with('success','Utilisateur refusé');
    }
    public function show_user(Mission $mission, User $user){
        return view('structure.missions.show_benevole',compact('mission','user'));
    }
}
