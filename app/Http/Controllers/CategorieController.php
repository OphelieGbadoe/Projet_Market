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
    try {
        // Find the category or fail if not found
        $categorie = Categorie::findOrFail($id);

        // $categorie->name = $request->input('name');
        // $categorie->comment = $request->input('comment');

        // Validate incoming request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'comment' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Validation for image upload
            
        ]);


        
        // If a new photo is uploaded, process and save it
        if ($request->hasFile('photo')) {
            $imagePath = $request->file('photo')->store('public/imagesuser'); // Store the image in 'public/categories'
            $categorie->photo = $imagePath; // Update the photo path in the category
        }

        // Update the category's name and comment
        $categorie->name = $validatedData['name'];
        $categorie->comment = $validatedData['comment'];

        // Save the updated category to the database
        $categorie->save();

        // Return success response with the updated category data
        return response()->json([
            'success' => true,
            'message' => 'Catégorie mise à jour avec succès!',
            'categorie' => $categorie, // You can return the updated category data here
        ]);
    } catch (\Exception $e) {
        // If there is an error, log it and return an error response
        // \Log::error('Error updating category: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de l\'ajout: ' . $e->getMessage(),
        ], 500);
    }
}

}