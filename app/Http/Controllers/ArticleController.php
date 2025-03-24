<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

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
        $add->name = $request->input('name');
        $add->quantity = $request->input('quantity');
        $add->unity_price = $request->input('unity_price');
        $add->total_price = $request->input('total_price');
        $add->comment = $request->input('comment');
        $add->statut = $request->input('statut');
       

        $verif = Article::where('name', '=', $add->name)->get();
        if ($verif->count() > 0) {
            return response()->json(['success' => false, 'message' => 'Désolé, cet article est déjà enregistré.']);

        } 

            $add->save();

            return response()->json([
                'message'=> 'Article ajouté avec succès',
                'success' => true,
                'name' => $add->name,
                'quantity' => $add->quantity,
                'unity_price' => $add->unity_price,
                'total_price' => $add->total_price,
                'comment' => $add->comment,
                'statut' => $add->statut,
            ]);
           
        }

        public function Index()
        {
            $articles = Article::all();
            return view('gestionnaire.article')->with('articles', $articles);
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
