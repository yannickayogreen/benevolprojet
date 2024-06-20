<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Structure;
use App\Models\Mission;
use App\Models\User;

class ChargeStructurController extends Controller
{
    // Afficher la liste des structures d'accueil
    public function index()
    {
        $structures = Structure::all();
        return view('chargé_structure.Dashboard', compact('structures'));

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

  $Mission=Mission::all();
  $benevole=User::where('role_id','4')->get();


  return view('chargé_structure.Liste_mission',compact('Mission','benevole'));

    }

    public function analyser($id){


        $benevole=User::where('id','4')->get();
        $mission=Mission::where('id',$id)->first();


        return view('chargé_structure.analyser',compact('mission','benevole'));

          }


}

