<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Categorie;
use App\Models\Mission;
use App\Models\Pointage;
use App\Models\certificat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;
use App\Notifications\message;

class BenevoleController extends Controller
{
    //

    public function mesnotification(){

        return view('benevole.mesnotifis');
    }
    public function mesattestations(){

        $mesattestations=certificat::where("user_id",Auth::user()->id)->get();

        return view('benevole.mesattestations',compact('mesattestations'));
    }
    public function generatePdf($id)
    {

        $outputPath = storage_path('app/public/certificat.pdf');

        $mission=Mission::find($id);

        $user=Auth::user();

        $nom=$user->nom;
        $prenom=$user->prenoms;
        $titre=$mission->titre;
        $structure=$mission->structure->nom;

        $process = new Process(['node', base_path('node_scripts/generatePdf.js'), $outputPath,$nom,$prenom,$titre,$structure]);
        $process->run();

        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }

        return response()->download($outputPath);
    }


    public function show($id)
    {

        $pointage = Pointage::find($id);

        $missionId=$pointage->mission_id;

        $userIds = is_array($pointage->users_id) ? $pointage->users_id : json_decode($pointage->users_id, true);


        $benevoles = User::whereIn('id', $userIds)->get();



        return view('benevole.missions.liste_pointage', compact('pointage','benevoles'));
    }



    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'benevole' => 'required|array',
            'benevole.*' => 'exists:users,id',
        ]);

        $missionId = $request->mission_id; // Assurez-vous que vous passez l'ID de la mission dans votre formulaire
        $date = $request->date;


        $benevoleId=$request->input('benevole', []);

            Pointage::create([
                'mission_id' => $missionId,
                'users_id' => $benevoleId,
                'date_pointage' => $date,
            ]);


        return redirect()->back()->with('success', 'Pointage enregistré avec succès');

    }
public function pointage(){


    $user = Auth::user();
    $missions = $user->missions()->wherePivot('chef', true)->where('user_id',$user->id)->get();

    return view('benevole.pointage',compact('missions'));
}


public function pointage_show($mission){

    $pointages = Pointage::where('mission_id',$mission)->get();

    // Regroupe les pointages par date et mission

    $mission = Mission::where('id',$mission)->first();
    $benevoles=$mission->acceptedUsers;
    $count=$mission->acceptedUsers->count();



    return view('benevole.missions.pointage_show', compact('mission','benevoles','pointages','count'));
}

    public function index()
    {
        // Vous pouvez ajouter des données supplémentaires à passer à la vue

        $user=Auth::user();
        $missions=[];
        $categories=$user->categories;


        foreach(Mission::where('statut','ACCEPTEE')->orderBy('id','desc')->get() as $mission){



            if(!$user->missions1()->wherePivot('statut','REFUSEE')->exists() && !$user->missions1()->wherePivot('statut','ACCEPTEE')->exists()){


                foreach($categories as $categorie){

                    if($mission->categories->contains('nom',$categorie->nom)){
                        $missions[]=$mission;
                        break;
                    }
                }
            }
        }

        $benevoles =20000+User::where('role_id',4)->count();
        $user=Auth::user();
        $missionsacceptee = $user->missions()->wherePivot('statut', 'ACCEPTEE')->count();
        $structures = User::where('role_id',7)->count();
        $mission = Mission::all()->count();


        return view('benevole.Dashboard',compact('benevoles','mission','missions','missionsacceptee'));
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

            'photo' => 'image|mimes:jpeg,png,jpg,gif|max:2048',


        ]);
        /** @var \App\Models\User $user **/
        $user = Auth::user();

        if ($request->hasFile('photo')) {
            // Delete old profile photo if exists
            if ($user->photo) {
                Storage::delete($user->photo);
            }

            // Store the new profile photo
            $path = $request->file('photo')->store('profile_photos', 'public');

            // Update user's profile photo path in the database
            $user->photo = $path;
            $user->save();
        }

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

        $mission=Mission::where('statut','ACCEPTEE')->get();
        return view('benevole.consultermission',compact('mission'));
    }

    public function missions_dispo(){
        $missions=[];
        /** @var \App\Models\User $user **/
        $user=Auth::user();
        $categories=$user->categories;



//$missions=Mission::where('statut','ACCEPTEE')->orderBy('id','desc')->get();



foreach(Mission::where('statut','ACCEPTEE')->orderBy('id','desc')->get() as $mission){



    if(!$user->missions1()->wherePivot('statut','REFUSEE')->exists() && !$user->missions1()->wherePivot('statut','ACCEPTEE')->exists()){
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


        $mission = Mission::find($id);
        $admin=User::where('structure_id',$mission->structure->id)->first();



        $admin->notify(new message(
          "Un(e) bénévole s’est inscrit(e) à votre mission ".$mission->titre,
          "bi bi-person-fill-add",
          "text-success",
          "/mission_lancer"
  ));


        return redirect('/missions/disponibles')->with('success', 'Mission postulée');
    }
    public function depostuler($id){
        /** @var \App\Models\User $user **/
        $user=Auth::user();
        $user->missions()->detach(Mission::find($id));

        $mission = Mission::find($id);
        $admin=User::where('structure_id',$mission->structure->id)->first();

        $admin->notify(new message(
          "Un(e) bénévole s’est retiré(e) à votre mission ".$mission->titre,
          "bi bi-person-fill-dash",
          "text-danger",
          "/mission_lancer"

        ));
        return redirect('/missions/disponibles')->with('success', 'Mission dépostulée');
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
            'ancien_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        // Vérification du mot de passe actuel
        if (!Hash::check($request->post('ancien_password'), Auth::user()->password)) {
            return redirect()->back()->with("errors"," l'ancien mot de passe est incorrect");

        }

        // Mise à jour du mot de passe
        /** @var \App\Models\User $user **/
        $user=Auth::user();
        $user->update(['password' => Hash::make($request->password)]);

        return redirect()->back()->with('success', 'Votre mot de passe a été mis à jour avec succès.');

    }

    public function rapport_chef_equipe(Request $request, Mission $mission){

        $request->validate([
            'report_file' => 'required|file|mimes:pdf,doc,docx|max:2048', // Validation du fichier
        ]);


        $path = $request->file('report_file')->store('rapport', 'public');




        $mission->rapport_chef_equipe=$path;
        $mission->save();
         return redirect()->back()->with('success','Rapport envoyé avec succès');
    }

    public function template_structure(){

        return response()->download(public_path('FICHE_OSCN.pdf'));

    }
}
