<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Structure;
use App\Models\Categorie;
use App\Models\Mission;
use App\Models\User;
use Carbon\Carbon;


class ChargeStructurController extends Controller
{
    // Afficher la liste des structures d'accueil
    public function index()
    {

        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();
        $startOfYear = Carbon::now()->startOfYear();

        $missiontoday = Mission::where('statut', 'accepté')
            ->whereDate('created_at', $today)
            ->count();

        $missionmonth = Mission::where('statut', 'accepté')
            ->whereBetween('created_at', [$startOfMonth, Carbon::now()])
            ->count();

        $missionYear = Mission::where('statut', 'accepté')
            ->whereBetween('created_at', [$startOfYear, Carbon::now()])
            ->count();


            $benevoletoday = User::where('role_id','4')
            ->whereDate('created_at', $today)
            ->count();

        $benevolemonth =  User::where('role_id','4')
            ->whereBetween('created_at', [$startOfMonth, Carbon::now()])
            ->count();

        $benevoleYear =  User::where('role_id','4')
            ->whereBetween('created_at', [$startOfYear, Carbon::now()])
            ->count();

            $structuretoday = Structure::whereDate('created_at', $today)
            ->count();

        $structuremonth =  Structure::whereBetween('created_at', [$startOfMonth, Carbon::now()])
            ->count();

        $structureYear =  Structure::whereBetween('created_at', [$startOfYear, Carbon::now()])
            ->count();





        return view('chargé_structure.Dashboard',compact(
            'missiontoday','missionmonth', 'missionYear',
        'benevoletoday','benevolemonth','benevoleYear',
        'structuretoday','benevolemonth','structureYear'
    ));

    }

    // Formulaire de création d'une structure
    public function create()
    {
        return view('charge-structur.structures.create');
    }

    // Enregistrer une nouvelle structure
    public function store(Request $request)
    {
        // Validation et création de la structure
        $request->validate([
            'nom' => 'required',
            'domaine' => 'required',
            'num_enregistrement' => 'required|unique:structures',
            'contacts' => 'required',
            'email' => 'required|email|unique:structures',
            'password' => 'required',
        ]);

        Structure::create($request->all());
        return redirect()->route('charge-structur.structures.index');
    }

    // Formulaire de modification d'une structure
    public function edit(Structure $structure)
    {
        return view('charge-structur.structures.edit', compact('structure'));
    }

    // Mettre à jour une structure
    public function update(Request $request, Structure $structure)
    {
        // Validation et mise à jour de la structure
        $request->validate([
            'nom' => 'required',
            'domaine' => 'required',
            'num_enregistrement' => 'required|unique:structures,num_enregistrement,' . $structure->id,
            'contacts' => 'required',
            'email' => 'required|email|unique:structures,email,' . $structure->id,
        ]);

        $structure->update($request->all());
        return redirect()->route('charge-structur.structures.index');
    }

    // Supprimer une structure
    public function destroy(Structure $structure)
    {
        $structure->delete();
        return redirect()->route('charge-structur.structures.index');
    }

    // Categorie des bénévoles
    public function categoriseBenevoles(Request $request)
    {
        // Logique pour catégoriser les bénévoles
    }

    // Supervise toutes les inscriptions aux missions
    public function inscriptions()
    {
        // Logique pour superviser les inscriptions
    }

    // Consolider les rapports de fin de mission
    public function consolideRapports()
    {
        // Logique pour consolider les rapports
    }



    public function liste_mission(){

        $Mission=Mission::where('statut','en attente')->get();
     return view('chargé_structure.Liste_mission',compact('Mission'));

    }

//categorie
    public function add_catégorie_view(){

        $categories=Categorie::all();
        return view ('chargé_structure.add_catégorie',compact('categories'));
    }

    public function Ajoute_catégorie(Request $request){

        $request->validate([
            'nom' => 'required'
         ]);

         Categorie::create($request->all());


         return redirect()->back()->with('success','Catégorie ajouté avec succès.');
    }


    public function editcategorie($id)
    {
        $categorie = Categorie::find($id);

        return view ('chargé_structure.edit_catégorie',compact('categorie'));
    }

    public function updatecategorie(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        $category = Categorie::find($id);

        if ($category) {
            $category->nom = $request->input('nom');
            $category->save();

            return redirect('/add_catégorie_view')->with('success', 'Categorie modifié avec succès.');
        }

        return redirect('/add_catégorie_view')->with('errors', 'Erreur lors de la modification');


    }

    public function deletecategorie($id)
    {
        $category = Categorie::find($id);

        if ($category) {
            $category->delete();

            return redirect('/add_catégorie_view')->with('success', 'Categorie supprimé avec succès.');
        }

        return redirect('/add_catégorie_view')->with('errors', 'Erreur lors de la suppression');

    }



    //fin categorie



    public function mission_accepte(){

        $Mission=Mission::where("Statut","accepté")->get();
     return view('chargé_structure.Liste_mission_accepte',compact('Mission'));

    }

    public function liste_benevole_structure(){

        $acteurs = User::where('role_id', '=', 4)->get();
     return view('chargé_structure.Liste_benevole',compact('acteurs'));

    }





    public function analyser($id){


        $benevole=User::where('id','4')->get();
        $mission=Mission::where('id',$id)->first();


        return view('chargé_structure.analyser',compact('mission','benevole'));

          }




          public function updateStatus($id,$status)
          {
              // Find the mission by its ID
              $mission = Mission::find($id);

              // Check if the mission exists
              if ($mission) {

                if($status==1){
                    $mission->statut = 'accepté';
                    $mission->save();

                    // Redirect with a success message
                    return redirect()->back()->with('success', 'Mission accepté avec succès.');


                }else{
                    $mission->statut = 'refusé';
                    $mission->save();

                    // Redirect with a success message
                    return redirect()->back()->with('errors', 'Mission refusé avec succès.');


                }
                  // Update the mission status to 'accepted'
                   }

              // Redirect with an error message if the mission doesn't exist
              return redirect()->back()->with('error', 'Mission not found.');
          }



}

