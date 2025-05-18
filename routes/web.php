<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\VendeurController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ArticleController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//    return view('auth.login');
//  });

//  Route::get('/dashboard', function () {
//   return view('dashboard');
//  })->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->middleware(['auth', 'verified'])->name('admin.dashboard');
Route::get('/admin/users', [AdminController::class, 'index'])->name('admin.users');
Route::get('/admin/update', [AdminController::class, 'Update_Users'])->name('admin.addUsers');
Route::get('/vendeur/historique', [VendeurController::class, 'histo'])->name('vendeur.historique');
Route::get('/admin/ventes', [AdminController::class, 'ventes'])->name('admin.ventes');
Route::get('/vendeur/facture/{id}', [VendeurController::class, 'fact'])->name('vendeur.facture');
Route::get('/vendeur/dashboard', [VendeurController::class, 'dashboard'])->name('vendeur.dashboard');
// Route::get('/article', [ArticleController::class, 'show'])->name('show_art');
Route::get('categorie', [CategorieController::class, 'Index'])->name('categorie');
Route::get('article', [ArticleController::class, 'Index'])->name('article');
// Route::get('categorie', [CategorieController::class, 'Index'])->name('categorie');
Route::get('/categorie/{id}/edit', [CategorieController::class, 'edit'])->name('categorie.edit');
Route::get('/user/{id}/edit', [AdminController::class, 'edit'])->name('user.edit');
// Route pour mettre à jour une catégorie
Route::put('/categorie/{id}', [CategorieController::class, 'update'])->name('categorie.update');
Route::put('/article/{id}', [ArticleController::class, 'update'])->name('categorie.update');
Route::put('/user/{id}', [AdminController::class, 'update'])->name('user.update');

Route::post('/categorie', [CategorieController::class, 'AddCategorie'])->name('addCategorie');
Route::post('/article', [ArticleController::class, 'AddArticle'])->name('addArticle');
Route::post('/vendeur/dashboard', [VendeurController::class, 'vente'])->name('vente');
Route::post('/check-stock', [VendeurController::class, 'checkStock'])->name('check.stock');


Route::delete('/categorie/{id}', [CategorieController::class, 'destroy'])->name('categorie.destroy');
Route::delete('/article/{id}', [ArticleController::class, 'destroy'])->name('article.destroy');
Route::delete('/admin/users/{id}', [AdminController::class, 'Suppression'])->name('user.delete');

Route::get('/api/dernier-numero-facture/{annee}', [VendeurController::class, 'dernierNumero']);


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



require __DIR__ . '/auth.php';
