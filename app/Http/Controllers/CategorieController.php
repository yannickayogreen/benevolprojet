<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categorie;

class CategorieController extends Controller
{
    public function index()
    {
        $categories = Categorie::all();
        return view('chargé_structure.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('chargé_structure.categories.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        Categorie::create($validatedData);

        return redirect()->route('categories.index')->with('success', 'Catégorie créée avec succès');
    }

    public function show($id)
    {
        $categorie=Categorie::find($id);
        return view('chargé_structure.categories.show', compact('categorie'));
    }

    public function edit($id)
    {
        $categorie=Categorie::find($id);
        return view('chargé_structure.categories.edit', compact('categorie'));
    }

    public function update(Request $request, $id)
    {
        $categorie=Categorie::find($id);
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        $categorie->update($validatedData);

        return redirect()->route('categories.index')->with('success', 'Catégorie mise à jour avec succès');
    }

    public function destroy($id)
    {
        $categorie=Categorie::find($id);
        $categorie->delete();

        return redirect()->route('categories.index')->with('success', 'Catégorie supprimée avec succès');
    }
}
