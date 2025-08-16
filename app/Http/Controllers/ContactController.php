<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    // Afficher la page de contact
    public function index()
    {
        return view('contact');
    }

    // Traiter le formulaire de contact
    public function store(Request $request)
    {
        // Valider les données du formulaire
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        // Tu peux ici envoyer un email, enregistrer en base de données, etc.
        // Exemple simple : juste un retour avec message de succès
        return redirect('/Contact')->with('success', 'Votre message a été envoyé avec succès.');
    }
}
