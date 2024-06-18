<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CategorieMission;

class CategorieMissionController extends Controller
{
    public function index()
    {
        $categorieMissions = CategorieMission::all();
        return view('chargé_structure.categorie_missions.index', compact('categorieMissions'));
    }

    public function create()
    {
        return view('chargé_structure.categorie_missions.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        CategorieMission::create($validatedData);

        return redirect()->route('categorie_missions.index')->with('success', 'Catégorie de mission créée avec succès');
    }

    public function show(CategorieMission $categorieMission)
    {
        return view('chargé_structure.categorie_missions.show', compact('categorieMission'));
    }

    public function edit(CategorieMission $categorieMission)
    {
        return view('chargé_structure.categorie_missions.edit', compact('categorieMission'));
    }

    public function update(Request $request, CategorieMission $categorieMission)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        $categorieMission->update($validatedData);

        return redirect()->route('categorie_missions.index')->with('success', 'Catégorie de mission mise à jour avec succès');
    }

    public function destroy(CategorieMission $categorieMission)
    {
        $categorieMission->delete();

        return redirect()->route('categorie_missions.index')->with('success', 'Catégorie de mission supprimée avec succès');
    }
}
