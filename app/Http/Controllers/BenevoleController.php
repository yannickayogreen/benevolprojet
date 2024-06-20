<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class BenevoleController extends Controller
{
    //




    public function index()
    {
        // Vous pouvez ajouter des données supplémentaires à passer à la vue

        return view('benevole.Dashboard');
    }


    public function profile()
    {
        // Vous pouvez ajouter des données supplémentaires à passer à la vue

        $user = Auth::user();
        return view('benevole.Profile', compact('user'));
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
            'competences' => 'nullable|array',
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
        $user->competences = json_encode($request->post('competences'));
        $user->piece = $request->post('piece');
        $user->num_piece = $request->post('num_piece');
        $user->lieu_residence = $request->post('lieu_residence');
        $user->situation_pro = $request->post('situation_pro');
        $user->save();
        return redirect()->back()->with('success', 'Profile updated successfully.');
    }



    public function consultermission()
    {
        return view('benevole.consultermission');
    }



    public function boitereception()
    {


        return view('benevole.boitereception');
    }
}
