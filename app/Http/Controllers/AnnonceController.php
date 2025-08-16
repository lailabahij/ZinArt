<?php

namespace App\Http\Controllers;

use App\Models\Annance;
use App\Models\Annonce;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnonceController extends Controller
{
    public function index()
    {
        $annonces = Annance::latest()->paginate(10);
        return view('annonces.index', compact('annonces'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('annonces.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'price' => 'nullable|numeric',
            'category_id' => 'required|exists:categories,id',
        ]);

        $data = $request->only(['title', 'description', 'price', 'category_id']);
        $data['user_id'] = Auth::id();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('annonces', 'public');
        }

        Annance::create($data);

        return redirect()->route('annonces.index')->with('success', 'Annonce créée avec succès.');
    }

    public function show(Annance $annonce)
    {
        return view('annonces.show', compact('annonce'));
    }

    public function edit(Annance $annonce)
    {
        if (Auth::id() !== $annonce->user_id) {
            abort(403, 'Accès non autorisé.');
        }

        $categories = Category::all();
        return view('annonces.edit', compact('annonce', 'categories'));
    }

    public function update(Request $request, Annance $annonce)
    {
        if (Auth::id() !== $annonce->user_id) {
            abort(403, 'Accès non autorisé.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'price' => 'nullable|numeric',
            'category_id' => 'required|exists:categories,id',
        ]);

        $data = $request->only(['title', 'description', 'price', 'category_id']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('annonces', 'public');
        }

        $annonce->update($data);

        return redirect()->route('annonces.index', $annonce)->with('success', 'Annonce mise à jour avec succès.');
    }

    public function destroy(Annance $annonce)
    {
        if (Auth::id() !== $annonce->user_id) {
            abort(403, 'Accès non autorisé.');
        }

        $annonce->delete();
        return redirect()->route('annonces.index')->with('success', 'Annonce supprimée avec succès.');
    }
}
