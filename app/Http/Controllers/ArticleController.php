<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Categorie;
use App\Models\Notification;

class ArticleController extends Controller
{
    //
    public function show()
    {
                // Récupérer les 5 dernières notifications
    $notifications = Notification::latest()->take(5)->get(); 

    // Retourner la vue et partager les notifications
    return view('gestionnaire.article', compact('notifications'))
           ->with('notifications', $notifications);
   

    }


    public function AddArticle(Request $request)
    {
        $add = new Article();
        
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'quantity' => 'required| integer',
                'unity_price' => 'required|integer',
                'total_price' => 'required|integer',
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

            // Vérifier si la quantité est à 0
if ($add->quantity == 0) {
    Notification::create([
        'message' => "Le stock de l'article '{$add->name}' est épuisé.",
    ]);
}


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
            return redirect()->back()->with('success', 'Article supprimé avec succès');
        } else {
            return redirect()->back()->with('error', 'Article non trouvée');
        }
    }

    public function update(Request $request, $id)
{
    try {
        // chercher la categorie
        $article = Article::findOrFail($id);
        // Valider les infos
        $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'quantity' => 'required| integer',
                'unity_price' => 'required| integer',
                'total_price' => 'required| integer',
                'comment' => 'required|string|max:255',
                'categorie' => 'required|exists:categories,id',
                'statut' => 'required|string|max:255',
        ]);
      

        // modif article

        $article ->name = $validatedData['name'];
         $article ->quantity = $validatedData['quantity'];
         $article ->unity_price = $validatedData['unity_price'];
         $article ->total_price = $validatedData['total_price'];
         $article ->comment = $validatedData['comment'];
         $article->categorie_id = $validatedData['categorie'];
         $article->statut = $validatedData['statut'];

        // enregistrer
        $article->save();

        // Vérifier si la quantité est à 0
if ($article->quantity == 0) {
    Notification::create([
        'message' => "Le stock de l'article '{$article->name}' est épuisé.",
    ]);
}


        // retourner la reponse
        return response()->json([
            'success' => true,
            'message' => 'Article mise à jour avec succès!',
            'categorie' => $article,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de l\'ajout: ' . $e->getMessage(),
        ], 500);
    }
}
}



