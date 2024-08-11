<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Structure;
use App\Models\Mission;
use App\Models\Categorie;
use App\Models\Role;
use App\Models\Region;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsersExport;

class AdminController extends Controller
{


    public function export()
    {
        return Excel::download(new UsersExport, 'users.xlsx');
    }

    // Afficher la liste des acteurs
    public function index()
    {

        $benevoles =20000+User::where('role_id',4)->count();
        $enroleurs =User::where('role_id',3)->count();
        $acteurs = User::all()->count();
        $structures = User::where('role_id',7)->count();
        $missions = Mission::all()->count();


        return view('OSCN.Dashboard',compact(
            'benevoles','structures','missions','acteurs','enroleurs',
        )
);

    }

    public function ListeUser(){

        $acteurs = User::whereIn('role_id', [1, 2,6])->get();
        return view('OSCN.Acteurs.Liste_acteur', compact('acteurs'));

    }
    public function parametrer_enroler () {

        $acteurs = User::whereIn('role_id', [3])->get();

        return view('OSCN.Enroleurs.parametrer_enroler',compact('acteurs'));
    }
    // Formulaire de création d'un acteur
    public function create()
    {
        $roles = Role::whereIn('id', [1, 2, 3, 6])->get();;

        return view('OSCN.Acteurs.Ajout_acteur',compact('roles'));
    }

    // Enregistrer un nouvel acteur
    public function store(Request $request)
    {
        // Validation et création de l'utilisateur
        $request->validate([
            'nom' => 'required',
            'prenoms' => 'required',
            'email' => 'required|email|unique:users,email',
            'contact' => 'required',
            'role_id' => 'required|integer',
            'password' => 'required|string|min:6|confirmed',

        ]);

        $user=User::create([
             'role_id'=>$request->post('role_id'),
             'password'=>Hash::make($request->post('password')),
             'nom'=>$request->post('nom'),
             'prenoms'=>$request->post('prenoms'),
             'email'=>$request->post('email'),
             'contact'=>$request->post('contact')
        ]
        );


        return redirect('/Ajoute_acteurView')->with('success', 'Acteur ajouté avec succès');

    }

    // Formulaire de modification d'un acteur
    public function edit($id)
    {
        $roles = Role::whereIn('id', [1, 2, 3, 6])->get();;

        $acteur=User::where('id',$id)->first();

        return view('OSCN.Acteurs.Edit_acteur', compact('acteur','roles'));
    }

    // Mettre à jour un acteur
    public function update(Request $request, $id)
    {
        // Validation et mise à jour de l'utilisateur
        $acteur=User::where('id',$id)->first();
        $request->validate([
            'nom' => 'required',
            'prenoms' => 'required',
            'email' => 'required|email|unique:users,email,' . $acteur->id,
            'contact' => 'required',
            'role_id' => 'required|integer',
        ]);

        $acteur->update($request->all());
        return redirect('/Liste_acteur')->with('success', 'Acteur mis à jour avec succès');

    }

    // Supprimer un acteur
    public function destroy($id)
    {
        $acteur=User::where('id',$id)->first();
        $acteur->delete();
        return redirect()->back()->with('success', 'supprimé avec succès');

    }

    // Envoyer les attestations
    public function envoiAttestations()
    {
        // Logique pour envoyer les attestations
    }

    // Consulter les statistiques générales
    public function statistiques()
    {
        // Logique pour consulter les statistiques
    }

    public function ajoutbenevoleVipview(){

        $categories=Categorie::all();
        return view('OSCN.Benevoles.Ajout_benevole_vip',compact('categories'));
    }

    public function Ajoute_benevoleVip(Request $request){
        $request->validate([
            'nom' => 'required',
            'prenoms' => 'required',
            'email' => 'required|email|unique:users,email',
            'contact' => 'required',
            'password' => 'required|string|min:6|confirmed',

        ]);

      $user= User::create([
             'role_id'=>'8',
             'password'=>$request->post('password'),
             'nom'=>$request->post('nom'),
             'prenoms'=>$request->post('prenoms'),
             'email'=>$request->post('email'),
             'contact'=>$request->post('contact')
        ]);

        foreach ($request->post('categories', []) as $categorie) {
            $user->categories()->attach($categorie);
        }
        return redirect('/Ajoute_benevoleVip_view')->with('success', 'Acteur ajouté avec succès');

}



public function listebenevoleVipview(){

    $benevoles = User::where('role_id',['4','8'])->get();

    return view('OSCN.Benevoles.Liste_benevole',compact('benevoles'));

}

public function viewdetailbenevole($id){

    $user =User::find($id);

    return view('OSCN.Benevoles.viewdetailbenevole',compact('user'));

}

public function editerbenevoleVipview($id){

    $acteur=User::where('id',$id)->first();

    return view('OSCN.Benevoles.Edit_benevole',compact('acteur'));


}

public function update_benevole(Request $request,$id) {


    $acteur=User::where('id',$id)->first();
    $request->validate([
        'nom' => 'required',
        'prenoms' => 'required',
        'email' => 'required|email|unique:users,email,' . $acteur->id,
        'contact' => 'required',
    ]);
    $acteur->update($request->all());


    return redirect('/Liste_benevoleVip_view')->with('success', 'Bénevole mis à jour avec succès');




}


public function deletebenevoleVipview($id){
    $acteur=User::where('id',$id)->first();
    $acteur->delete();
    return redirect()->back()->with('success', 'Bénevole supprimé avec succès');


}

public function Liste_mission_vip(){
    $missions = Mission::where('type_mission','VIP')->get();
    return view('OSCN.Missions.Liste_mission',compact('missions'));
}


public function detail_mission_vip($id){

    $mission=Mission::where('id',$id)->first();

    return view('OSCN.Missions.detail',compact('mission'));
}
public function ajouter_mission_vip_view(){
    $categories=Categorie::all();
    return view('OSCN.missions.ajout_mission',compact('categories'));

}

public function ajouter_mission_vip(Request $request){

    $request->validate([
        'titre' =>'required',
        'description' =>'required',
        'date_debut' =>'required',
        'date_fin' =>'required',
        'lieu' =>'required',
        'effectif' =>'required',
        'categories' =>'required|array',
    ]);
    $titre=$request->input('titre');
    $description=$request->input('description');
    $lieu=$request->input('lieu');
    $date_debut=$request->input('date_debut');
    $date_fin=$request->input('date_fin');
    $effectif=$request->input('effectif');
    $type_mission="VIP";
    $conditions=$request->input('options', []);
    $categories=$request->input('categories', []);

    $mission=Mission::create([
        'titre'=>$titre,
        'description'=>$description,
        'lieu'=>$lieu,
        'date_debut'=>$date_debut,
        'date_fin'=>$date_fin,
        'effectif'=>$effectif,
        'type_mission'=>$type_mission,
        'conditions'=>$conditions,

    ]);

    foreach($categories as $categorie){
        $categorie=Categorie::find($categorie);
        $categorie->missions()->attach($mission->id);
    }

}

public function parametrer_mission_vip_view(){

    $missions = Mission::where('type_mission','VIP')->get();
    return view('OSCN.missions.parametre_view',compact('missions'));
}

public function editer_mission_vip($id){

    $mission=Mission::where('id',$id)->first();
    $categories=Categorie::all();


    return view('OSCN.missions.editer_mission',compact('mission','categories'));

}

public function update_mission_vip(Request $request,$mission){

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
    $conditions=$request->post('conditions', []);

    $categories=$request->post('categories', []);
$mission=Mission::where('id',$mission)->first();

    $mission->update([
        'titre'=>$titre,
        'description'=>$description,
        'lieu'=>$lieu,
        'date_debut'=>$date_debut,
        'date_fin'=>$date_fin,
        'effectif'=>$effectif,
        'conditions'=>$conditions
    ]);



// Détacher toutes les anciennes catégories
    $mission->categories()->detach();

    // Attacher les nouvelles catégories
    foreach($categories as $categorieId){
        $categorie = Categorie::find($categorieId);
        $categorie->missions()->attach($mission->id);
    }

    return redirect('/parametrer_mission_vip_view')->with('success', 'Mission modifié.');
}

public function liste_structure_admin(){

    $structures=Structure::all();

    return view ('OSCN.Structures.Liste_Structures',compact('structures'));


}




    public function show($id)
    {
        $structure = Structure::findOrFail($id);
        return view('structures.show', compact('structure'));
    }

    public function edit_structure($id)
    {
        $structure = Structure::findOrFail($id);
        return view('OSCN.Structures.edit', compact('structure'));
    }

    public function update_structure(Request $request, $id)
    {
        $structure = Structure::findOrFail($id);
        $structure->update($request->all());
        return redirect()->route('structures.index')->with('success', 'Structure updated successfully');
    }

    public function destroy_structur($id)
    {
        $structure = Structure::findOrFail($id);
        $structure->delete();
        return redirect()->route('structures.index')->with('success', 'Structure deleted successfully');
    }


    public function add_struct(Request $request){

        return view ('OSCN.Structures.ajout_structure');
    }

    public function  add_structrue_post (Request $request){


        $validate=Validator::make($request->all(),[
            'nomstructure' => 'required|string',
            'lien' => 'required|string',
            'domaine' => 'required|string',
            'contactstructure' => 'required|string',
            'num_enregistrement' => 'nullable|file|mimes:pdf',
            'nom' => 'required|string|max:255',
            'prenoms' => 'required|string|max:255',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|max:255',
            'sexe' => 'required|string|in:Masculin,Feminin',
            'contact' => 'required|numeric',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',]);



            $pj_path=null;


            $nomstructure=$request->post('nomstructure');
            $lien=$request->post('lien');
            $domaine=$request->post('domaine');
            $contactstructure=$request->post('contactstructure');
            $nom=$request->post('nom');
            $prenoms=$request->post('prenoms');
            $date_naissance=$request->post('date_naissance');
            $lieu_naissance=$request->post('lieu_naissance');
            $sexe=$request->post('sexe');
            $contact=$request->post('contact');
            $email=$request->post('email');
            $password=$request->post('password');
            $num_enregistrement=$request->file('num_enregistrement');



            if ($num_enregistrement) {
                $pj_path= $num_enregistrement->store('uploads');
            }


            $structure=Structure::create([
                'nom' => $nomstructure,
                'lien' => $lien,
                'domaine' => $domaine,
                'num_enregistrement' => $pj_path,
                'contacts' => $contactstructure,
                'statut' => '0',
            ]);

         $last=Structure::latest('id')->first();
            $user=User::create([
                'role_id'=>7,
                'nom' => $nom,
                'prenoms' => $prenoms,
                'date_naissance' => $date_naissance,
                'lieu_naissance' => $lieu_naissance,
                'sexe' => $sexe,
                'contact' => $contact,
                'email' => $email,
                'password' => bcrypt($password),
                'structure_id' =>$last->id,

            ]);


            return redirect()->back()->with('success', 'Structure ajouté avec succès');

    }


   public function valide_structure($id,$valeur){

    $structure=Structure::where('id',$id)->first();

    $structure->update([
       'statut'=>$valeur
    ]);
    return redirect('/valide_attente')->with('success', 'Statut modifié avec succès');


   }


   public function valide_attente() {

    $structures = Structure::where('statut', 'attente')->get();

    return view('OSCN.Structures.attente', compact('structures'));

}

public function detail_attente($id){

    $structure=Structure::where('id',$id)->first();
    return view('OSCN.Structures.detail_attente',compact('structure'));
}

public function voir_doc($id){
    $structure=Structure::where('id',$id)->first();

    $filePath = $structure->num_enregistrement; // Assure-toi que l'extension correspond à ton document

    $url = asset('storage/'.$filePath);


    return view('OSCN.Structures.voir_doc',compact('url'));
}



public function statistique_missions()
{


    $months = [
        'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin',
        'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'
    ];




    $missionsproposé = array_fill(1, 12, 0);

    $monthData = DB::table('missions')
        ->select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as total_missions'))
        ->where('statut', 'EN ATTENTE')
        ->groupBy(DB::raw('MONTH(created_at)'))
        ->get();

    // Remplacer les valeurs pour les mois qui ont des missions en attente
    foreach ($monthData as $data) {
        $missionsproposé[$data->month] = $data->total_missions;
    }



    $missionsvalidée = array_fill(1, 12, 0);

    $monthData = DB::table('missions')
        ->select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as total_missions'))
        ->where('statut', 'ACCEPTEE')
        ->groupBy(DB::raw('MONTH(created_at)'))
        ->get();

    // Remplacer les valeurs pour les mois qui ont des missions en attente
    foreach ($monthData as $data) {
        $missionsvalidée[$data->month] = $data->total_missions;
    }


    $missionsencours = array_fill(1, 12, 0);

    $monthData = DB::table('missions')
        ->select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as total_missions'))
        ->where('statut', 'EN COURS')
        ->groupBy(DB::raw('MONTH(created_at)'))
        ->get();

    // Remplacer les valeurs pour les mois qui ont des missions en attente
    foreach ($monthData as $data) {
        $missionsencours[$data->month] = $data->total_missions;
    }


    $missionsrefuse = array_fill(1, 12, 0);
    $monthData = DB::table('missions')
        ->select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as total_missions'))
        ->where('statut', 'REFUSEE')
        ->groupBy(DB::raw('MONTH(created_at)'))
        ->get();

    // Remplacer les valeurs pour les mois qui ont des missions en attente
    foreach ($monthData as $data) {
        $missionsrefuse[$data->month] = $data->total_missions;
    }




    $missionsterminée = array_fill(1, 12, 0);
    $monthData = DB::table('missions')
        ->select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as total_missions'))
        ->where('statut', 'TERMINEE')
        ->groupBy(DB::raw('MONTH(created_at)'))
        ->get();

    // Remplacer les valeurs pour les mois qui ont des missions en attente
    foreach ($monthData as $data) {
        $missionsterminée[$data->month] = $data->total_missions;
    }



    $missionscloturee = array_fill(1, 12, 0);
    $monthData = DB::table('missions')
        ->select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as total_missions'))
        ->where('statut', 'CLOTUREE')
        ->groupBy(DB::raw('MONTH(created_at)'))
        ->get();

    // Remplacer les valeurs pour les mois qui ont des missions en attente
    foreach ($monthData as $data) {
        $missionscloturee[$data->month] = $data->total_missions;
    }

    $handicap=DB::table('missions')
    ->select(DB::raw('COUNT(*) as total_missions'))
    ->where('types', 'Oui')
    ->first();

    $nonhandicap=DB::table('missions')
    ->select(DB::raw('COUNT(*) as total_missions'))
    ->where('types', 'Non')
    ->first();


$handicap=$handicap->total_missions;
$nonhandicap=$nonhandicap->total_missions;



$eleve=DB::table('missions')
->select(DB::raw('COUNT(*) as total_missions'))
->whereJsonContains('situation_pro', 'Eleve')
->first();


$etudiant=DB::table('missions')
->select(DB::raw('COUNT(*) as total_missions'))
->whereJsonContains('situation_pro', 'Etudiant')
->first();


$travailleur=DB::table('missions')
->select(DB::raw('COUNT(*) as total_missions'))
->whereJsonContains('situation_pro', 'Travailleur')
->first();

$sansemploi=DB::table('missions')
->select(DB::raw('COUNT(*) as total_missions'))
->whereJsonContains('situation_pro', 'Sans emploi')
->first();

$eleve=$eleve->total_missions;
$etudiant=$etudiant->total_missions;
$travailleur=$travailleur->total_missions;
$sansemploi=$sansemploi->total_missions;



$masculin=DB::table('missions')
->select(DB::raw('COUNT(*) as total_missions'))
->where('sexe', 'Masculin')
->first();

$feminin=DB::table('missions')
->select(DB::raw('COUNT(*) as total_missions'))
->where('sexe', 'Feminin')
->first();

$mixte=DB::table('missions')
->select(DB::raw('COUNT(*) as total_missions'))
->where('sexe', 'Mixte')
->first();


$masculin=$masculin->total_missions;
$feminin=$feminin->total_missions;
$mixte=$mixte->total_missions;



    return view('OSCN.Statistiques.mission',compact('missionsproposé',
    'missionsvalidée','missionsencours','missionsrefuse',
    'missionsterminée','missionscloturee','handicap',
    'nonhandicap','eleve','etudiant','travailleur',
    'sansemploi' ,
    'masculin','feminin','mixte'

));

}


public function statistique_benevole(){

    $userparmois = array_fill(1, 12, 0);

    $monthData = DB::table('users')
        ->select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as total_missions'))
        ->groupBy(DB::raw('MONTH(created_at)'))
        ->get();

    // Remplacer les valeurs pour les mois qui ont des missions en attente
    foreach ($monthData as $data) {
        $userparmois[$data->month] = $data->total_missions;
    }



$hommesanshandicap=DB::table('users')
->select(DB::raw('COUNT(*) as total_missions'))
->where('sexe', 'Masculin')
->where('handicap', 'Non')
->first();
$hommesanshandicap=$hommesanshandicap->total_missions;


$hommeavechandicap=DB::table('users')
->select(DB::raw('COUNT(*) as total_missions'))
->where('sexe', 'Masculin')
->where('handicap', 'Oui')
->first();

$hommeavechandicap=$hommeavechandicap->total_missions;


$femmesanshandicap=DB::table('users')
->select(DB::raw('COUNT(*) as total_missions'))
->where('sexe', 'Feminin')
->where('handicap', 'Non')
->first();
$femmesanshandicap=$femmesanshandicap->total_missions;


$femmeavechandicap=DB::table('users')
->select(DB::raw('COUNT(*) as total_missions'))
->where('sexe', 'Feminin')
->where('handicap', 'Oui')
->first();

$femmeavechandicap=$femmeavechandicap->total_missions;



$eleve=DB::table('users')
->select(DB::raw('COUNT(*) as total_missions'))
->where('situation_pro', 'Elève')
->first();


$etudiant=DB::table('users')
->select(DB::raw('COUNT(*) as total_missions'))
->where('situation_pro', 'Etudiant')
->first();


$travailleur=DB::table('users')
->select(DB::raw('COUNT(*) as total_missions'))
->where('situation_pro', 'Travailleur')
->first();

$sansemploi=DB::table('users')
->select(DB::raw('COUNT(*) as total_missions'))
->where('situation_pro', 'Sans emploi')
->first();


$eleve=$eleve->total_missions;
$etudiant=$etudiant->total_missions;
$travailleur=$travailleur->total_missions;
$sansemploi=$sansemploi->total_missions;


$plateforme=DB::table('users')
->select(DB::raw('COUNT(*) as total_missions'))
->where('type_inscription', 'plateforme')
->first();

$enroleur=DB::table('users')
->select(DB::raw('COUNT(*) as total_missions'))
->where('type_inscription', 'enroleur')
->first();

$total=DB::table('users')
->select(DB::raw('COUNT(*) as total_missions'))
->where('role_id', '4')
->first();




$enroleur=$enroleur->total_missions;
$plateforme=$plateforme->total_missions;
$total=$total->total_missions;


    return view('OSCN.Statistiques.benevoles',compact(
        'userparmois','hommeavechandicap',
        'hommesanshandicap',
        'femmeavechandicap',
        'femmesanshandicap',
        'eleve','etudiant','travailleur',
            'sansemploi',
            'total',
             'plateforme',
              'enroleur',


    ));
}


public function stat_regionview(){
    $regions=Region::all();

    return view ('OSCN.Statistiques.regionview',compact('regions'));
}

public function stat_region(Request $request){



$regionid=$request->post('regionid');
$userparmois = array_fill(1, 12, 0);

$monthData = DB::table('users')
->where('region', $regionid)
    ->select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as total_missions'))

    ->groupBy(DB::raw('MONTH(created_at)'))
    ->get();

// Remplacer les valeurs pour les mois qui ont des missions en attente
foreach ($monthData as $data) {
    $userparmois[$data->month] = $data->total_missions;
}



$hommesanshandicap=DB::table('users')
->where('region', $regionid)
->select(DB::raw('COUNT(*) as total_missions'))
->where('sexe', 'Masculin')
->where('handicap', 'Non')
->first();
$hommesanshandicap=$hommesanshandicap->total_missions;


$hommeavechandicap=DB::table('users')
->where('region', $regionid)
->select(DB::raw('COUNT(*) as total_missions'))
->where('sexe', 'Masculin')
->where('handicap', 'Oui')
->first();

$hommeavechandicap=$hommeavechandicap->total_missions;


$femmesanshandicap=DB::table('users')
->where('region', $regionid)
->select(DB::raw('COUNT(*) as total_missions'))
->where('sexe', 'Feminin')
->where('handicap', 'Non')
->first();
$femmesanshandicap=$femmesanshandicap->total_missions;


$femmeavechandicap=DB::table('users')
->where('region', $regionid)
->select(DB::raw('COUNT(*) as total_missions'))
->where('sexe', 'Feminin')
->where('handicap', 'Oui')
->first();

$femmeavechandicap=$femmeavechandicap->total_missions;



$eleve=DB::table('users')
->where('region', $regionid)
->select(DB::raw('COUNT(*) as total_missions'))
->where('situation_pro', 'Elève')
->first();


$etudiant=DB::table('users')
->where('region', $regionid)
->select(DB::raw('COUNT(*) as total_missions'))
->where('situation_pro', 'Etudiant')
->first();


$travailleur=DB::table('users')
->where('region', $regionid)
->select(DB::raw('COUNT(*) as total_missions'))
->where('situation_pro', 'Travailleur')
->first();

$sansemploi=DB::table('users')
->where('region', $regionid)
->select(DB::raw('COUNT(*) as total_missions'))
->where('situation_pro', 'Sans emploi')
->first();


$eleve=$eleve->total_missions;
$etudiant=$etudiant->total_missions;
$travailleur=$travailleur->total_missions;
$sansemploi=$sansemploi->total_missions;


$plateforme=DB::table('users')
->where('region', $regionid)
->select(DB::raw('COUNT(*) as total_missions'))
->where('type_inscription', 'plateforme')
->first();

$enroleur=DB::table('users')
->where('region', $regionid)
->select(DB::raw('COUNT(*) as total_missions'))
->where('type_inscription', 'enroleur')
->first();

$total=DB::table('users')
->where('region', $regionid)
->select(DB::raw('COUNT(*) as total_missions'))
->where('role_id', '4')
->first();




$enroleur=$enroleur->total_missions;
$plateforme=$plateforme->total_missions;
$total=$total->total_missions;





return view('OSCN.Statistiques.region',compact(

    'userparmois','hommeavechandicap',
    'hommesanshandicap',
    'femmeavechandicap',
    'femmesanshandicap',
    'eleve','etudiant','travailleur',
        'sansemploi',
        'total',
         'plateforme',
          'enroleur',
));
}



}
