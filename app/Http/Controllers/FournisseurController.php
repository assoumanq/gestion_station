<?php

namespace App\Http\Controllers;
use App\Models\Fournisseur;
use Illuminate\Http\Request;

class FournisseurController extends Controller
{
    
    public function index()
    {
        $fournisseurs = Fournisseur ::all() ;
        return view('fournisseurs.index', compact('fournisseurs')) ;
    }

    /**
     * Afficher le formulaire de création d’un utilisateur.
     */
    public function create()
    {
        
        return view('fournisseurs.create') ;
    }

    /**
     * Enregistrer un nouvel utilisateur dans la base de données.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max :255',
            'prenom' => 'required|string|max :255',
            'email'=> 'required|email|unique :fournisseurs,email',
            'telephone' => 'required|regex:/^[0-9]+$/|min:8|max:20',
            'adresse' => 'nullable|string|max :255',
            'nif' => 'required|unique:fournisseurs',
        ]) ;

       Fournisseur::create($request->all());

        return redirect()->route('fournisseurs.index')->with('success', 'Fournisseur créé avec succès !') ;
    }

    /**
     * Afficher les détails d’un utilisateur.
     */
    public function show($id)
    {
    $fournisseur= Fournisseur::findOrFail($id) ;
        return view('fournisseurs.show', compact('fournisseur')) ;
    }

    /**
     * Afficher le formulaire d’édition d’un utilisateur.
     */
    public function edit(Fournisseur $fournisseur)
    {
        
        return view('fournisseurs.edit', compact('fournisseur')) ;
    }

    /**
     * Mettre à jour les informations d’un utilisateur.
     */
    public function update(Request $request, Fournisseur $fournisseur)
    {
        $request->validate([
            'nom' => 'required|string|max :255',
            'prenom' => 'required|string|max :255',
            'email'=> 'required|email|unique :fournisseurs,email',
            'telephone' => 'required|regex:/^[0-9]+$/|min:8|max:20',
            'adresse' => 'nullable|string|max :255',
            'nif' => 'required|unique:fournisseurs',
        ]) ;

       $fournisseurs->update($request->all());
        return redirect()->route('fournisseurs.index')->with('success', 'Fournisseur mis à jour avec succès !') ;
    }

    /**
     * Supprimer un utilisateur.
     */
   
        public function destroy(Fournisseur $fournisseur)
        {
            $fournisseur->delete() ;
            return redirect()->route('fournisseurs.index')->with('success', 'Fournisseur supprimé avec succès') ;
        }
    
}
