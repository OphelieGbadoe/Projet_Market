<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\Article;
use App\Models\Categorie;
use App\Models\facture_articles;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use App\Models\Notification;
use Illuminate\Support\Facades\Log;

class VendeurController extends Controller
{
    //


    public function histo()
    {
        $notifications = Notification::latest()->take(5)->get(); 
        $factures = Facture::All();
        $articles = facture_articles::all();
        return view('vendeur.historique', compact('factures', 'articles', 'notifications')) ->with('notifications', $notifications);;
    }

    public function dashboard()
    {
        $articles = Article::all();
        return view('vendeur.main', compact('articles'));
    }

    public function fact($id)
    {

        $factures = Facture::find($id);
        $articles = $factures->lignes;
        return view('vendeur.facture', compact('articles', 'factures'));
    }



    public function dernierNumero($annee)
{
    $lastFacture = Facture::whereYear('created_at', $annee)
        ->orderByDesc('id')
        ->first();

    $lastNumber = 0;
    if ($lastFacture && preg_match('/FAC-' . $annee . '-(\d+)/', $lastFacture->Numero_facture, $matches)) {
        $lastNumber = (int)$matches[1];
    }

    return response()->json(['dernier' => $lastNumber]);
}





    public function vente(Request $request)
    {
        $year = now()->year;
        $lastFacture = Facture::whereYear('created_at', $year)
            ->orderByDesc('id')
            ->first();

        $lastNumber = 0;
        if ($lastFacture && preg_match('/FAC-' . $year . '-(\d+)/', $lastFacture->Numero_facture, $matches)) {
            $lastNumber = (int)$matches[1];
        }
        $newNumber = $lastNumber + 1;
        $Numero_facture = 'FAC-' . $year . '-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);

        $validatedData = $request->validate([
            'client_name' => 'required|string|max:255',
            'firstname' => 'required|string|max:255',
            'phone' => 'required|integer',
            'email' => 'nullable|email|max:255',
            'user_id' => 'required|exists:users,id',
            'user_name' => 'required|string|max:255',
            'articles_json' => 'required|string',
        ]);

        $articles = json_decode($request->articles_json, true);

        if (!$articles || !is_array($articles)) {
            return redirect()->back()->withErrors(['error' => 'Aucun article valide trouvé.']);
        }

        try {
            DB::beginTransaction();

            // Création de la facture
            $facture = Facture::create([
               'Numero_facture' => $Numero_facture,
                'client_name' => $validatedData['client_name'],
                'firstname' => $validatedData['firstname'],
                'phone' => $validatedData['phone'],
                'email' => $validatedData['email'],
                'user_id' => $validatedData['user_id'],
                'user_name' => $validatedData['user_name'],
            ]);

            foreach ($articles as $articleData) {
                $article = Article::find($articleData['id']);

                if (!$article) {
                    DB::rollBack();
                    return redirect()->back()->withErrors(['error' => "Article ID {$articleData['id']} introuvable."]);
                }


                $article->decrement('quantity', $articleData['quantite']);

                // Recalculer le total_price de l'article
                $article->total_price = $article->quantity * $article->unity_price;
                $article->save();

                // mettre à jour le statut
                if ($article->quantity == 0) {
                    $article->statut = 'En rupture';
                    $article->save();
                }


                // Enregistrement de la ligne de facture
                facture_articles::create([
                    'facture_id' => $facture->id,
                    'article_id' => $article->id,
                    'article_name' => $article->name,
                    'article_quantity' => $articleData['quantite'],
                    'unity_price' => $articleData['prix'],
                    'total_price' => $articleData['total'],
                ]);
            }

            DB::commit();

            return redirect()->route('vendeur.facture', ['id' => $facture->id])
                ->with('success', 'Facture enregistrée avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Erreur lors de l\'ajout : ' . $e->getMessage()]);
        }

        

    }


    public function checkStock(Request $request)
    {
        $article = Article::find($request->id);

        if (!$article) {
            return response()->json(['status' => 'error', 'message' => 'Article introuvable.'], 404);
        }

        if ($article->quantity < $request->quantite) {
            return response()->json([
                'status' => 'error',
                'message' => "Stock insuffisant pour l'article {$article->name} (stock disponible : {$article->quantity})"
            ]);
        }

        return response()->json(['status' => 'success']);
    }
}
