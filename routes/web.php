<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Homecontroller;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AnnonceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FavoriteController;
// autres use ...

// Routes publiques
Route::get('/', [Homecontroller::class, 'index'])->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('Contact');
})->name('contact');

Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');

Route::resource('annonces', AnnonceController::class);
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// Favoris (index est privé, store public ?)
// Si l'ajout aux favoris doit être privé aussi, mets-le dans le middleware
Route::post('/favorites', [FavoriteController::class, 'store'])->name('favorites.store');

// Langue
Route::get('/lang/{locale}', function ($locale) {
    $availableLocales = ['fr', 'ar', 'tz', 'en'];
    if (in_array($locale, $availableLocales)) {
        session()->put('locale', $locale);
    }
    return redirect()->back();
})->name('lang.switch');

// Routes privées protégées par auth
Route::middleware(['auth'])->group(function () {

    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Gestion des annonces (create, store, edit, update, destroy)
    Route::get('/annonces/create', [AnnonceController::class, 'create'])->name('annonces.create');
    Route::post('/annonces', [AnnonceController::class, 'store'])->name('annonces.store');
    Route::get('/annonces/{annonce}/edit', [AnnonceController::class, 'edit'])->name('annonces.edit');
    Route::put('/annonces/{annonce}', [AnnonceController::class, 'update'])->name('annonces.update');
    Route::delete('/annonces/{annonce}', [AnnonceController::class, 'destroy'])->name('annonces.destroy');

    // Favoris - liste accessible uniquement aux connectés
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');

    // Mes annonces, enchères, offres
    Route::get('/mes-annonces', [UserController::class, 'annonces'])->name('user.annonces');
    Route::get('/mes-encheres', [UserController::class, 'encheres'])->name('user.encheres');
    Route::get('/mes-offres', [UserController::class, 'offres'])->name('user.offres');
});


// Dashboard (auth + email vérifié)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');



require __DIR__.'/auth.php';
