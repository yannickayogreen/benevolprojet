<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Structure;
use App\Models\Mission;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Afficher la liste des acteurs
    public function index()
    {
        return view('OSCN.Dashboard');

    }

    public function ListeUser(){

        $acteurs = User::where('role_id', '!=', 1)->get();
        return view('OSCN.Acteurs.Liste_acteur', compact('acteurs'));

    }
    // Formulaire de création d'un acteur
    public function create()
    {
        $roles = Role::all();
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
        ]);

        User::create([


             'role_id'=>$request->post('role_id'),
             'password'=>Hash::make('12345678'),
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
        $roles = Role::all();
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
        return redirect('/Liste_acteur')->with('success', 'Acteur supprimé avec succès');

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
}
