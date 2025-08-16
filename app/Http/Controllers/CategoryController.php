<?php
namespace App\Http\Controllers;

use App\Models\Annance;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Page d'accueil avec recherche sur les catégories
    public function home(Request $request)
    {
        $query = $request->input('search');
        $categories = Category::query();

        if ($query) {
            $categories->where('title', 'like', "%{$query}%");
        }

        $categories = $categories->get();

        return view('home', compact('categories'));
    }

    // Afficher toutes les catégories
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    // Afficher une catégorie et ses produits associés
    public function show(Category $category)
    {
        // Charger les produits de la catégorie
        $products = Product::where('category_id', $category->id)->get();

        // Transmettre $category et $products à la vue
        return view('categories.show', compact('category', 'products'));
    }



    // Fonction about que tu as ajoutée
    public function about()
    {
        return view('about');
    }
}
