<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Models\Notification;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'firstname' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'integer', 'unique:'.User::class],
            'gender' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Créer l'utilisateur
        $user = User::create([
            'photo' => '',
            'name' => $request->name,
            'firstname' => $request->firstname,
            'gender' => $request->gender,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'password' => Hash::make($request->password),
        ]);

        // // Vérifier si un fichier photo a été téléchargé
        if ($request->hasFile('photo')) {
        //     // Stocker l'image
         $path = $request->file('photo')->store('public/imagesuser');
        //     // Ajouter l'URL de l'image à l'utilisateur
          $user->photo = Storage::url($path);
         $user->save(); // Sauvegarder les changements

          // Vérifier si un nouvel utilisateur s'est inscrit
if ($user) {
    Notification::create([
        'message' => " {$user->name} s'est inscrit.",
    ]);
}
      }


        // Déclencher l'événement "Registered"
        event(new Registered($user));

     
        
        // Rediriger vers la page d'accueil
        return redirect(RouteServiceProvider::AUTRE);
    }
}
 

