<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;


class StructureController extends Controller
{
    public function index_mission(){
        $page=['mission','index'];
        //$user=Auth::user();
        $user=Auth::user();
        $missions=null;
        if($user->structure->missions!==null){
            $missions=$user->structure->missions->all();
        }
        return view('structure.missions.index',['missions'=>$missions,'page'=>$page]);
    }
    public function create_mission(Request $request){
        if($request->method() == 'GET'){
            $page=['mission','create'];
            return view('structure.missions.create',['page'=>$page]);
        }
        $user=Auth::user();
        $validate=Validator::make($request->all(),[
            'nom'=>'required|max:50',
            'prenom'=>'required|max:2555',
            'contact'=>'required|max:100',
            'email'=>'required|email|max:50',
            'titre'=>'required|max:255',
            'description'=>'required',
            'lieu'=>'required|max:255',
            'date_debut'=>'required',
            'date_fin'=>'required',
            'effectif'=>'required',
        ]);
        if($validate->fails()){
            return redirect()->back()->withErrors($validate->errors())->withInput($request->all());
        }
        $nom=$request->input('nom');
        $prenom=$request->input('prenom');
        $contact=$request->input('contact');
        $email=$request->input('email');
        $titre=$request->input('titre');
        $description=$request->input('description');
        $lieu=$request->input('lieu');
        $date_debut=$request->input('date_debut');
        $date_fin=$request->input('date_fin');
        $effectif=$request->input('effectif');
        $conditions=$request->input('options', []);
        Mission::create([
            'structure_id'=>$user->structure->id,
            'reference'=>[
                'nom'=>$nom,
                'prenoms'=>$prenom,
                'contact'=>$contact,
                'email'=>$email,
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
        return redirect()->route('structure.missions.index')->with('success','Mission ajoutée avec succès');
    }
    public function show_mission(Mission $mission){
        $page=['mission','show'];
        return view('structure.missions.show',['mission'=>$mission,'page'=>$page]);
    }
    public function choose_chief(Mission $mission, User $user){
        $mission->user_id = $user->id;
        $mission->statut="EN EXECUTION";
        $mission->save();
        return redirect()->back()->with('success','Bénévole-chef choisi');
    }
}
