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

        //Verifier si la categorie existe déjà

        $verif = Categorie::where('name', '=', $add->name)->get();
        if ($verif->count() > 0) {
            return response()->json(['success' => false, 'message' => 'Désolé, cette catégorie existe déjà.']);

        } else {
            if ($request->hasFile('photo')) {
                $path = $request->file('photo')->store('public/imagesuser');
                $add->photo = Storage::url($path);
            }

            $add->save();

            // Mise à jour du nombre total d'articles et du prix total pour la catégorie si elle a des articles
           // Vérifier si la catégorie a des articles associés
        if ($add->article()->exists()) {
            // Calculer la somme des quantités et des prix uniquement si des articles existent
            $add->articles_qty = $add->article()->sum('quantity');
            $add->total_price = $add->article()->sum('total_price');
        } else {
            // Si pas d'articles, mettre la somme à 0
            $add->articles_qty = 0;
            $add->total_price = 0;
        }

        // Sauvegarde les valeurs calculées
        $add->save();
            

            return response()->json([
                'message'=> 'Catégorie ajouée avec succès',
                'success' => true,
                'name' => $add->name,
                'comment' => $add->comment,
                'photo' => $add->photo,  
            ]);
           
        }
    }

    public function Index()
    {
        $categories = Categorie::with('article')
        ->withSum('article as total_quantity', 'quantity') // 👈 additionne les quantities
        ->withSum('article as total_price', 'total_price') // 👈 optionnel : somme des prix
        ->get();
        return view('gestionnaire.categorie')->with('categories', $categories);
    }
    public function destroy($id)
    {
        $categorie = Categorie::find($id);

        if ($categorie) {
            $categorie->article()->delete();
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
    try {
        // chercher la categorie
        $categorie = Categorie::findOrFail($id);
        // Valider les infos
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'comment' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        
        // processus pour enregistrer une nouvelle photo si on veut changer celle déjà existante
        if ($request->hasFile('photo')) {
            $imagePath = $request->file('photo')->store('public/imagesuser'); 
            $categorie->photo = $imagePath;
        }

        // modif nom et commentaire
        $categorie->name = $validatedData['name'];
        $categorie->comment = $validatedData['comment'];

        // enregistrer
        $categorie->save();
        // retourner la reponse
        return response()->json([
            'success' => true,
            'message' => 'Catégorie mise à jour avec succès!',
            'categorie' => $categorie,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de l\'ajout: ' . $e->getMessage(),
        ], 500);
    }
}



}

/*
// Mise à jour du nombre total d'articles et du prix total pour la catégorie
$categorie->articles_qty = $categorie->article()->sum('quantity');
$categorie->total_price = $categorie->article()->sum('total_price');
$categorie->save();
*/

