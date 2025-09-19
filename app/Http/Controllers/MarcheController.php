<?php

namespace App\Http\Controllers;

use App\Models\Marche;
use App\Models\Ville;
use Illuminate\Http\Request;

class MarcheController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $marches = Marche::with('ville')->get();
        return view('marches.index', compact('marches'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $villes = Ville::all();
        return view('marches.create', compact('villes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom_marche' => 'required|string|max:255',
            'description' => 'required|string',
            'capacite' => 'required|integer',
            'adresse' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'ville_id' => 'required|exists:villes,id'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $data['image'] = 'images/' . $imageName;
        }

        Marche::create($data);

        return redirect()->route('marches.index')
            ->with('success', 'Marché créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $marche = Marche::with('ville', 'emplacements.typeEmplacement')->findOrFail($id);
        return view('marches.show', compact('marche'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $marche = Marche::findOrFail($id);
        $villes = Ville::all();
        return view('marches.edit', compact('marche', 'villes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        
        $marche = Marche::findOrFail($id);
        
        $request->validate([
            'nom_marche' => 'required|string|max:255',
            'description' => 'required|string',
            'capacite' => 'required|integer',
            'adresse' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'ville_id' => 'required|exists:villes,id'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($marche->image && file_exists(public_path($marche->image))) {
                unlink(public_path($marche->image));
            }
            
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $data['image'] = 'images/' . $imageName;
        }

        $marche->update($data);

        return redirect()->route('marches.index')
            ->with('success', 'Marché mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
                $marche = Marche::findOrFail($id);
        
        // Supprimer l'image si elle existe
        if ($marche->image && file_exists(public_path($marche->image))) {
            unlink(public_path($marche->image));
        }
        
        $marche->delete();

        return redirect()->route('marches.index')
            ->with('success', 'Marché supprimé avec succès.');

    }
}
