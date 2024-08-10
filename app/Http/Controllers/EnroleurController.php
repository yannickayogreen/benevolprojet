<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Mission;
use App\Models\User;
use App\Models\Structure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Notifications\message;

class EnroleurController extends Controller
{
    public function voir_rapport($id) {
        $structure = Mission::where('id', $id)->first();
        $filePath = $structure->rapport_structure;
        $url = asset('storage/' . $filePath);
        return view('OSCN.Structures.voir_doc', compact('url'));
    }

    public function index(){

        $benevoles = User::where('role_id',4)->count();
        $missionsaccepte = Mission::where('statut','ACCEPTEE')->where('structure_id',Auth::user()->structure_id)->count();
        $missionsrefusee = Mission::where('statut','REFUSEE')->where('structure_id',Auth::user()->structure_id)->count();
        $missions = Mission::where('structure_id',Auth::user()->structure_id)->count();

        $structure = Structure::with(['missions.users'])->find(Auth::user()->structure_id);

        $totalUsers = $structure->missions->flatMap(function ($mission) {
            return $mission->users;
        })->unique('id')->count();

        $users  = $structure->missions->flatMap(function ($mission) {
            return $mission->users()->orderBy('mission_user.created_at', 'desc')->take(5)->get();
        })->unique('id')->sortByDesc('created_at')->take(5);

        $missionsrecent = Mission::where('structure_id', Auth::user()->structure_id)
        ->latest()
        ->take(5)
        ->get();





        return view('structure.Dashboard',compact('benevoles','missions','missionsaccepte','missionsrefusee','totalUsers','users','missionsrecent'));
    }
    public function index_missions() {
        $page = ['mission', 'index'];
        $user = Auth::user();
        $missions = [];
        if ($user->structure->missions !== null) {
            $missions = $user->structure->missions->where('statut', 'EN ATTENTE')
                ->sortByDesc('id');
        }
        return view('Enroleur.missions.index', ['missions' => $missions, 'page' => $page]);
    }

    public function index_missions_acceptée() {
        $page = ['mission', 'index'];
        $user = Auth::user();
        $missions = [];


        if ($user->structure && $user->structure->missions->isNotEmpty()) {
            $missions = $user->structure->missions()
                ->where(function ($query) {
                    $query->where('statut', 'ACCEPTEE')
                        ->orWhere('statut', 'EN COURS');
                })
                ->orderBy('id', 'desc')
                ->get();
        }
        return view('Enroleur.missions.missionAcceptée', ['missions' => $missions, 'page' => $page]);
    }

    public function index_missions_refusée() {
        $page = ['mission', 'index'];
        $user = Auth::user();
        $missions = null;
        if ($user->structure->missions !== null) {
            $missions = $user->structure->missions->where('statut', 'REFUSEE')
                ->sortByDesc('id');
        }
        return view('Enroleur.missions.missionRefusee', ['missions' => $missions, 'page' => $page]);
    }

    public function index_missions_terminee() {
        $page = ['mission', 'index'];
        $user = Auth::user();
        $missions = null;
        if ($user->structure->missions !== null) {
            $missions = $user->structure->missions()
                ->whereIn('statut', ['CLOTUREE', 'TERMINEE'])
                ->orderByDesc('id')
                ->get();
        }
        return view('Enroleur.missions.missionTermine', ['missions' => $missions, 'page' => $page]);
    }

    public function index_missions_parametree() {
        $page = ['mission', 'index'];
        $user = Auth::user();
        $missions = null;
        if ($user->structure->missions !== null) {
            $missions = $user->structure->missions->where('statut', 'EN ATTENTE')
                ->sortByDesc('id');
        }
        return view('Enroleur.missions.parametremission', ['missions' => $missions, 'page' => $page]);
    }

    public function editer_mission(Mission $mission) {
        $page = ['mission', 'index'];
        $categories = Categorie::all();
        $user = Auth::user();
        return view('Enroleur.missions.editermission', ['user' => $user, 'categories' => $categories, 'mission' => $mission, 'page' => $page]);
    }

    public function update_mission(Request $request, Mission $mission) {
        $user = Auth::user();
        $validate = Validator::make($request->all(), [
            'titre' => 'required|max:255',
            'description' => 'required',
            'lieu' => 'required|max:255',
            'date_debut' => 'required',
            'date_fin' => 'required',
            'effectif' => 'required',
            'categories' => 'required|array',
        ]);

        if ($validate->fails()) {
            return redirect()->back()->withErrors($validate->errors())->withInput($request->all());
        }

        $titre = $request->input('titre');
        $description = $request->input('description');
        $lieu = $request->input('lieu');
        $date_debut = $request->input('date_debut');
        $date_fin = $request->input('date_fin');
        $effectif = $request->input('effectif');
        $conditions = $request->post('conditions', []);
        $categories = $request->post('categories', []);

        $mission->update([
            'structure_id' => $user->structure->id,
            'titre' => $titre,
            'description' => $description,
            'lieu' => $lieu,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin,
            'effectif' => $effectif,
            'conditions' => $conditions
        ]);

        $mission->categories()->detach();
        foreach ($categories as $categorieId) {
            $categorie = Categorie::find($categorieId);
            $categorie->missions()->attach($mission->id);
        }

        return redirect('/enroleur/missions/parametree')->with('success', 'mission modifié avec success');
    }

    public function create_mission(Request $request) {
        if ($request->method() == 'GET') {
            $categories = Categorie::all();
            $page = ['mission', 'create'];
            return view('Enroleur.missions.create', compact('categories', 'page'));
        }
        $user = Auth::user();
        $validate = Validator::make($request->all(), [
            'titre' => 'required|max:255',
            'description' => 'required',
            'lieu' => 'required|max:255',
            'date_debut' => 'required',
            'date_fin' => 'required',
            'effectif' => 'required',
            'categories' => 'required|array',
        ]);

        if ($validate->fails()) {
            return redirect()->back()->withErrors($validate->errors())->withInput($request->all());
        }

        $titre = $request->input('titre');
        $description = $request->input('description');
        $lieu = $request->input('lieu');
        $date_debut = $request->input('date_debut');
        $date_fin = $request->input('date_fin');
        $effectif = $request->input('effectif');
        $conditions = $request->input('options', []);
        $categories = $request->input('categories', []);
        $types = $request->input('types');
        $sexe = $request->input('sexe');
        $specification_age = $request->input('specification_age', []);
        $situation_pro=$request->input('situation_pro', []);



        $mission = Mission::create([
            'structure_id' => $user->structure->id,
            'reference' => [],
            'titre' => $titre,
            'description' => $description,
            'lieu' => $lieu,
            'statut' => 'EN ATTENTE',
            'date_debut' => $date_debut,
            'situation_pro'=>$situation_pro,
            'date_fin' => $date_fin,
            'effectif' => $effectif,
            'conditions' => $conditions,
            'types' => $types,
            'sexe' => $sexe,
            'specification_age'=>$specification_age
        ]);

        foreach ($categories as $categorie) {
            $categorie = Categorie::find($categorie);
            $categorie->missions()->attach($mission->id);
        }

        $adminnotif = User::where('role_id', ['1'])->get();
        $charge_strtucture = User::where('role_id', '2')->get();
        foreach ($adminnotif as $users) {
            $users->notify(new message(
                $user->structure->nom . " vient de proposer une mission.",
                "bi bi-bank",
                "text-primary",
                "/liste_mission_en_attente"
            ));
        }

        foreach ($charge_strtucture as $users) {
            $users->notify(new message(
                $user->structure->nom . " vient de proposer une mission.",
                "bi bi-bank",
                "text-primary",
                "/liste_mission_en_attente"
            ));
        }

        return redirect()->route('enroleur.missions.index')->with('success', 'Mission ajoutée avec succès');
    }

    public function show_mission(Mission $mission) {
        $page = ['mission', 'show'];
        return view('Enroleur.missions.show', ['mission' => $mission, 'page' => $page]);
    }

    public function launch_mission(Mission $mission) {
        $mission->statut = 'EN COURS';
        $mission->save();
        return redirect()->back()->with('success', 'Mission en cours d\'execution');
    }

    public function stop_mission(Request $request, Mission $mission) {
        $request->validate([
            'report_file' => 'required|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $path = $request->file('report_file')->store('rapport', 'public');
        $mission->statut = 'TERMINEE';
        $mission->rapport_structure = $path;
        $mission->save();

        $charge_strtucture = User::where('role_id', '2')->get();
        foreach ($charge_strtucture as $users) {
            $users->notify(new message(
                "Veuillez clôturer la mission " . $mission->titre,
                "bi bi-door-closed",
                "text-danger",
                "/liste_mission_terminer"
            ));
        }

        return redirect()->back()->with('success', 'Mission terminée');
    }

    public function choose_chief(Mission $mission, User $user) {
        $mission->chef = 1;
        $mission->save();
        $mission->users()->updateExistingPivot($user->id, ['chef' => true]);
        return redirect()->back()->with('success', 'Bénévole-chef choisi');
    }

    public function accept_user(Mission $mission, User $user) {
        $mission->users()->updateExistingPivot($user->id, ['statut' => 'ACCEPTEE']);
        return redirect()->back()->with('success', 'Utilisateur accepté');
    }

    public function refuse_user(Mission $mission, User $user) {
        $mission->users()->updateExistingPivot($user->id, ['statut' => 'REFUSEE']);
        return redirect()->back()->with('success', 'Utilisateur refusé');
    }

    public function show_user(Mission $mission, User $user) {
        return view('Enroleur.missions.show_benevole', compact('mission', 'user'));
    }

    public function template_structure() {
        return response()->download(public_path('FICHE_STRUCTURE_ACCUEIL.pdf'));
    }


    public function addbenevole() {
        $page = ['mission', 'addbenevole'];
        return view('Enroleur.benevole.addbenevole', ['page' => $page]);
    }

    public function liste_benevoles(){

        $user=Auth::user();
        $benevoles=User::where('structure_id',$user->structure_id)->where('type_inscription','enroleur')->get();

        return view('Enroleur.benevole.Liste_benevole',compact('benevoles'));

    }

    public function show_benevoles(User $user){
        return view('Enroleur.benevole.show',compact('user'));
    }

    public function edit_benevoles(User $user){

        return view('Enroleur.benevole.Edit_acteur',compact('user'));
    }

    public function update_benevoles(Request $request,$id){

        $user=User::find($id);

        $request->validate([
            'nom' =>'required|string|max:255',
            'prenoms' =>'required|string|max:255',
            'email' =>'required|string|email|max:255|unique:users,email,'.$user->id,
            'contact' =>'required|string|max:255',
        ]);



        $user->update($request->all());

        return redirect()->route('enroleur.liste_benevoles')->with('success', 'Acteur modifié avec succès');

}
}
