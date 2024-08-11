<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Structure;
use App\Models\Categorie;
use App\Models\Mission;
use App\Models\User;
use App\Models\certificat;
use App\Models\Benevole;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\Benevoles;
use App\models\Pointage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Jobs\ImportExcelJob;
use App\Notifications\message;
class ChargeStructurController extends Controller
{

    public function add_structure_view(){

        return View("chargé_structure.add_structure_view");
    }
    // Afficher la liste des structures d'accueil
    public function index()
    {
        $benevoles = User::where('role_id',4)->count();
        $missionsaccepte = Mission::where('statut','ACCEPTEE')->count();
        $missionsrefusee = Mission::where('statut','REFUSEE')->count();
        $missionsattente = Mission::where('statut','EN ATTENTE')->count();
        $missions = Mission::all()->count();

        $structures = Structure::all()->count();
        $missionsrecent = Mission::where('statut','EN ATTENTE')
        ->take(5)
        ->get();

        $Mission=Mission::where('statut','TERMINEE')->orderBy('id','desc')->get();




        return view('chargé_structure.Dashboard',compact(
            'benevoles','structures','missions','missionsrefusee','missionsaccepte',
            'missionsattente','missionsrecent',
            'Mission'
    ));

    }

    public function editer_benevole($id)
    {

        $acteur=User::where('id',$id)->first();

        return view('chargé_structure.editer_benevole', compact('acteur'));
    }



    public function edit_benevole(Request $request,$id)
    {

        $acteur=User::where('id',$id)->first();
        $request->validate([
            'nom' => 'required',
            'prenoms' => 'required',
            'email' => 'required|email|unique:users,email,' . $acteur->id,
            'contact' => 'required',
        ]);

        $acteur->update($request->all());
        return redirect('/liste_benevole_structure')->with('success', 'Acteur mis à jour avec succès');

    }



    public function import_benevole(Request $request){


        $benevoles = Benevole::paginate(100);
        return view('OSCN.Benevoles.import_benevole',compact('benevoles'));
    }

    public function importer_benevole(Request $request)
   {
    // $request->validate([
    //     'fichier' => 'required|mimes:xls,xlsx'
    // ]);
            $path = $request->file('fichier')->store('imports', 'public');

            $absolutePath = storage_path('app/public/'. $path);

        ImportExcelJob::dispatch($absolutePath);
        return redirect('/import_benevole')->with('success', 'Fichier bien envoyé '.$absolutePath);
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

        $Mission=Mission::where('statut','EN ATTENTE')->orderBy('id','desc')->get();
        return view('chargé_structure.Liste_mission_attente',compact('Mission'));

    }

    public function liste_mission_en_cours(){

        $Mission=Mission::where('statut','EN COURS')->orderBy('id','desc')->get();

        return view('chargé_structure.Liste_mission_encours',compact('Mission'));

    }


    public function liste_mission_terminer(){

        $Mission=Mission::where('statut','TERMINEE')->orderBy('id','desc')->get();

        return view('chargé_structure.liste_mission_terminer',compact('Mission'));

    }

    public function mission_lancer(){

        $now = Carbon::now()->startOfDay();
        $threeDaysFromNow =  $now->copy()->subDays(3);        ;
        $missions = Mission::where('statut', 'ACCEPTEE')
            ->orderBy('id', 'desc')
            ->get();

        foreach ($missions as $mission) {
            $dateDeDebutMoinsTroisJours = Carbon::parse($mission->date_debut)->subDays(3);
            $dateDeDebut = Carbon::parse($mission->date_debut)->startOfDay();

            if ($now->between($dateDeDebutMoinsTroisJours, $dateDeDebut)) {


                // Mettre à jour le statut de la mission
                $mission->statut = 'LANCEE';
                $mission->save();
                $user=Auth::user();

                $user->notify(new message(

                    "Attention ! Démarrage de la mission de  ".$mission->structure->nom." dans 72h. Lancez-là",
                    "bi bi-exclamation-diamond",
                    "text-warning",
                    "/mission_lancer"
                    ));



            }

        }
        $missions = Mission::where('statut', 'LANCEE')
        ->orderBy('id', 'desc')
        ->get();


        return view('chargé_structure.Liste_mission_lancer',compact('missions'));
    }

    public function liste_mission_refuser(){

        $Mission=Mission::where('statut','REFUSEE')->orderBy('id','desc')->get();

        return view('chargé_structure.liste_mission_refuser',compact('Mission'));

    }

    public function detail_mission($id){


        $mission = Mission::find($id);



        if($mission->statut=="TERMINEE"){


            $nombrepostulant = $mission->users()->count();
            $acceptedUserCount = $mission->users()->wherePivot('statut', 'ACCEPTEE')->count();
            $refuseUserCount = $mission->users()->wherePivot('statut', 'REFUSEE')->count();


            $totalUsersPresent = Pointage::where('mission_id', $mission->id)
    ->select('users_id', DB::raw('count(*) as total'))
    ->groupBy('users_id')
    ->havingRaw('count(*) > 0')
    ->count();
            return view('chargé_structure.detail_mission',compact('mission','nombrepostulant','acceptedUserCount','refuseUserCount','totalUsersPresent'));

        }


        return view('chargé_structure.detail_mission',compact('mission'));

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

        $Mission=Mission::where("Statut","ACCEPTEE")->get();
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

public function update_repport(Request $request,$id){

 $mission = Mission::find($id);
 $user=User::where('structure_id',$mission->structure->id)->first();


 $mission->date_debut = $request->input('dateReport');

 $mission->statut = 'ACCEPTEE';
 $mission->save();

 $user->notify(new message(
    "Votre mission ".$mission->titre." a été reportée.",
      "bi bi-clock",
      "text-warning",
      "/mission_lancer"

  ));

  return redirect('/liste_mission_en_attente')->with('success', 'Mission reporté avec succès.');




}


          public function updateStatus(Request $request,$id,$status)
          {
              // Find the mission by its ID
              $mission = Mission::find($id);


              $user=User::where('structure_id',$mission->structure->id)->first();


              // Check if the mission exists
              if ($mission) {


                if($status=="1"){
                    $mission->statut = 'ACCEPTEE';
                    $mission->save();

                     if ($user->role_id =="3" ) {

                        $user->notify(new message(

                          "Votre mission ".$mission->titre." a été validée.",
                            "bi bi-check-circle",
                            "text-success",
                            "/enroleur/missions/acceptee",

                        ));

                     }else {


                        $user->notify(new message(
                            "Votre mission ".$mission->titre." a été validée.",
                              "bi bi-check-circle",
                              "text-success",
                              "/structure/missions/acceptee",
                          ));

                        }

                    // Redirect with a success message
                    return redirect('/liste_mission_en_attente')->with('success', 'Mission accepté avec succès.');


                }else{


                    $mission->raison = $request->input('raison');

                    $mission->statut = 'REFUSEE';
                    $mission->save();

                    $user->notify(new message(
                        "Votre mission ".$mission->titre." a  été rejetée. .",
                          "bi bi-x-circle ",
                          "text-danger",
                          "/structure/missions/refusee"

                      ));


                    // Redirect with a success message
                    return redirect('/liste_mission_en_attente')->with('success','Mission refusé avec succès.');


                }
                  // Update the mission status to 'accepted'
                   }

              // Redirect with an error message if the mission doesn't exist
              return redirect()->back()->withErrors('Mission not found.');
          }


          public function evaluate(Request $request, Mission $mission)
{
    $request->validate([
        'mission_rating' => 'required|integer|between:1,5',
        'structure_rating' => 'required|integer|between:1,5',
    ]);

    // Enregistrez les évaluations dans la base de données ou effectuez d'autres actions nécessaires
    $mission->mission_note = $request->input('mission_rating');
    $mission->structure_note= $request->input('structure_rating');
    $mission->save();


    return redirect()->back()->with('success', 'Évaluation soumise avec succès.');
}


public function joindre_rapport(Request $request,Mission $mission){


    $request->validate([
        'report_file' => 'required|file|mimes:pdf,doc,docx|max:2048', // Validation du fichier
    ]);


    $path = $request->file('report_file')->store('rapport', 'public');



    $mission->statut='CLOTUREE';
    $mission->rapport_oscn=$path;
    $mission->save();

    $userIds = Pointage::where('mission_id', $mission->id)
    ->select('users_id', DB::raw('count(*) as total'))
    ->groupBy('users_id')
    ->having('total', '>', 0)
    ->pluck('users_id')->toArray();


    foreach($userIds as $userId){

        $users = User::where('id',$userId)->first();


        $certificat=new certificat();
        $certificat->mission_id=$mission->id;
        $certificat->user_id=$users->id;
        $certificat->save();

         $users->notify(new message(
            "Votre certificat pour la  mission ".$mission->titre." est maintenant disponible.",
              "bi bi-check-circle",
              "text-success",
              "/mesattestations",

          ));

        }



     return redirect()->back()->with('success','Mission cloturée');
}


public function liste_mission_cloturer(){

  $Mission=Mission::where("Statut","CLOTUREE")->get();
        return view('chargé_structure.historique_mission',compact('Mission'));

}


public function template_structure(){

    return response()->download(public_path('FICHE_OSCN.pdf'));

}

}

