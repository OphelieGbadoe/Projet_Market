<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categorie;
use Illuminate\Support\Facades\Storage;

class CategorieController extends Controller
{
    public function AddCategorie(Request $request)
    {
        $add = new Categorie();
        $add->name = $request->input('name');
        $add->comment = $request->input('comment');

        $verif = Categorie::where('name', '=', $add->name)->get();
        if ($verif->count() > 0) {
            return response()->json(['success' => false, 'message' => 'Désolé, cette catégorie existe déjà.']);

        } else {
            if ($request->hasFile('photo')) {
                $path = $request->file('photo')->store('public/imagesuser');
                $add->photo = Storage::url($path);
            }

            $add->save();

            return response()->json([
                'message'=> 'Catégorie ajouée avec succès',
                'success' => true,
                'name' => $add->name,
                'comment' => $add->comment,
                'photo' => $add->photo,  // Vous pouvez également renvoyer l'URL de l'image si vous le souhaitez
            ]);
           
        }
    }

    public function Index()
    {
        $categories = Categorie::all();
        return view('gestionnaire.categorie')->with('categories', $categories);
    }
    public function destroy($id)
    {
        $categorie = Categorie::find($id);

        if ($categorie) {
            $categorie->delete();
            return redirect()->back()->with('success', 'Catégorie supprimée avec succès');
        } else {
            return redirect()->back()->with('error', 'Catégorie non trouvée');
        }
    }

    public function edit($id)
{
    $categorie = Categorie::findOrFail($id);
    return response()->json($categorie);
}

public function update(Request $request, $id)
{
    // Récupérer la catégorie existante à partir de son ID
    $categorie = Categorie::findOrFail($id);

    // Valider les données envoyées dans la requête
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',  // Le nom doit être une chaîne et requis
        'comment' => 'nullable|string',       // Le commentaire est optionnel
        'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // La photo doit être une image et peut être vide
    ]);

    // Si une nouvelle photo est téléchargée, la traiter et la sauvegarder
    if ($request->hasFile('photo')) {
        $imagePath = $request->file('photo')->store('categories', 'public'); // Sauvegarder l'image dans le dossier 'categories'
        $categorie->photo = $imagePath; // Mettre à jour le chemin de la photo
    }

    // Mettre à jour les autres informations de la catégorie
    $categorie->name = $validatedData['name'];
    $categorie->comment = $validatedData['comment'];

    // Sauvegarder les changements dans la base de données
    $categorie->save();

    // Retourner une réponse de succès
    return response()->json([
        'message' => 'Catégorie mise à jour avec succès!',
        'categorie' => $categorie
    ]);

}
}