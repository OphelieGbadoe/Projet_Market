<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    //

    public function dashboard()
    {
               return view('admin.main');
    }
  
    public function Show_Users()
    {
               return view('admin.users');
    }
    public function Update_Users()
    {
               return view('admin.addUsers');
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


    public function update(Request $request, $id)
{
    try {
        // Find the category or fail if not found
        $user = User::findOrFail($id);

        $user->name = $request->input('name');
        $user->firstname = $request->input('firstname');
        $user->gender = $request->input('gender');
        $user->email = $request->input('email');
        $user->phone = $request->input('phone');
        $user->address = $request->input('address');
        $user->role = $request->input('role');
        $user->statut = $request->input('statut');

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
            
        ]);


        // Update the category's name and comment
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
        return response()->json([
            'success' => true,
            'message' => 'Utilisateur mise à jour avec succès!',
            'categorie' => $user, // You can return the updated category data here
        ]);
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
