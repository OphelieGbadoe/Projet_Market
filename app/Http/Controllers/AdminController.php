<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Categorie;
use App\Models\Article;
use App\Models\Facture;
use App\Models\facture_articles;
use Illuminate\Http\Request;
use App\Models\Notification;

use Illuminate\Support\Facades\Storage;
class AdminController extends Controller
{
    //

    public function dashboard()
    {
        $userCount = User::count();
        $categorieCount = Categorie::count();
        $factureCount = Facture::count();
        $articleCount =  Article::sum('quantity');

    
        // Passer cette information à la vue
        return view('admin.main', compact('userCount', 'categorieCount','articleCount','factureCount', ));
    }
  
    public function ventes()
    {
        $factures = Facture::All();
        $articles = facture_articles::all();
               return view('admin.vente', compact('factures','articles'));
    }

    public function Show_Users()
    {
               return view('admin.users');
    }
    public function Update_Users(Request $request)
    {
        // Vérifier si un ID d'utilisateur est passé dans la requête
        $user = null;
        if ($request->has('id')) {
            $user = User::findOrFail($request->id);
        }
        return view('admin.addUsers', compact('user'));
    }
    
    public function Index()
        {
            $users = User::all();
            return view('admin.users')->with('users', $users);
        }

       
  

    public function Suppression($id)

        {
            $user = User::find($id);

            if ($user) {
                $user->delete();
                return redirect()->back()->with('success', 'Utilisateur supprimé avec succès');
            } else {
                return redirect()->back()->with('error', 'Utilisateur non trouvé');
            }
        }

        public function edit($id)
        {
            $user = User::findOrFail($id);
            return response()->json($user);
        }


    public function update(Request $request, $id)
{
    try {
        // Find the category or fail if not found
        $user = User::findOrFail($id);
        // Validate incoming request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'firstname' => 'required|string|max:255',
            'gender' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'phone' => 'required| integer',
            'address' => 'nullable|string',
            'role' => 'required|string|max:255',
            'statut' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

         // If a new photo is uploaded, process and save it
         if ($request->hasFile('photo')) {
            $imagePath = $request->file('photo')->store('public/imagesuser'); // Store the image in 'public/categories'
            $user->photo = Storage::url($imagePath); // Update the photo path in the category
        }
        
        // Update the users
        $user->name = $validatedData['name'];
        $user->firstname = $validatedData['firstname'];
        $user->gender = $validatedData['gender'];
        $user->email = $validatedData['email'];
        $user->phone = $validatedData['phone'];
        $user->address = $validatedData['address'];
        $user->role = $validatedData['role'];
        $user->statut = $validatedData['statut'];

        // Save the updated category to the database
        $user->save();

        // Return success response with the updated category data
        return redirect()->route('admin.users');
    } catch (\Exception $e) {
        // If there is an error, log it and return an error response
        // \Log::error('Error updating category: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la mise à jour: ' . $e->getMessage(),
        ], 500);
    }
}

}
