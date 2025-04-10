<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Categorie;

class ArticleController extends Controller
{
    //
    public function show()
    {
             
               return view('gestionnaire.article');
    }


    public function AddArticle(Request $request)
    {
        $add = new Article();
        
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'quantity' => 'required| integer',
                'unity_price' => 'required| integer',
                'total_price' => 'required| integer',
                'comment' => 'required|string|max:255',
                'categorie' => 'required|exists:categories,id',
                'statut' => 'required|string|max:255',
            ]);

                
        $verif = Article::where('name', '=', $validatedData['name'])->get();
        if ($verif->count() > 0) {
            return response()->json(['success' => false, 'message' => 'Désolé, cet article est déjà enregistré.']);

        } 
        
            // Update article
            $add ->name = $validatedData['name'];
            $add ->quantity = $validatedData['quantity'];
            $add ->unity_price = $validatedData['unity_price'];
            $add ->total_price = $validatedData['total_price'];
            $add ->comment = $validatedData['comment'];
            $add->categorie_id = $validatedData['categorie'];
            $add->statut = $validatedData['statut'];
    
            // Save the updated category to the database
            try{
            $add->save();

            $categorie = $add->categorie;
            return response()->json([
                'message'=> 'Article ajouté avec succès',
                'success' => true,
                'name' => $add->name,
                'quantity' => $add->quantity,
                'unity_price' => $add->unity_price,
                'total_price' => $add->total_price,
                'comment' => $add->comment,
                'categorie' => $add->categorie_id,
                'statut' => $add->statut,
                'article' => $add,
                'categorie_name' => $categorie ? $categorie->name : 'Non spécifiée', // Nom de la catégorie
            ]);
        }
            catch (\Exception $e) {
                Log::error('Erreur lors de l\'ajout de l\'article : ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de l\'ajout de l\'article.',
                ]);
            }
     

           
        }

        public function Index()
        {
            $articles = Article::with('categorie')->get();
            $categories = Categorie::all();
              return view('gestionnaire.article', compact('articles', 'categories'));
        }
        

        public function destroy($id)
    {
        $article = Article::find($id);

        if ($article) {
            $article->delete();
            return redirect()->back()->with('success', 'Article supprimée avec succès');
        } else {
            return redirect()->back()->with('error', 'Article non trouvée');
        }
    }
}



/* pour pouvoir modifié le champs qty total dans la table categories 
public function update(Request $request, $id)
{
    $article = Article::findOrFail($id);
    $article->update([
        'quantity' => $request->input('quantity'),
        // ... autres champs
    ]);

    // 🔁 Met à jour les infos dans la catégorie
    $categorie = $article->categorie;
    $categorie->articles_qty = $categorie->article()->sum('quantity');
    $categorie->total_price = $categorie->article()->sum('total_price');
    $categorie->save();

    return response()->json(['success' => true, 'message' => 'Article mis à jour']);
}
 */