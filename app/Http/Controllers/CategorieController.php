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
                $path = $request->file('photo')->store('public/imagescategorie');
                $add->photo = Storage::url($path);
            }

            $add->save();

            return response()->json([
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

    

}
