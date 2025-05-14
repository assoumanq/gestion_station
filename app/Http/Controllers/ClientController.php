<?php

namespace App\Http\Controllers;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    
    public function index()
    {
        $clients = Client ::all() ;
        return view('clients.index', compact('clients')) ;
    }

    /**
     * Afficher le formulaire de création d’un utilisateur.
     */
    public function create()
    {
        $clients = Client ::all() ; // Récupérer tous les rôles disponibles
        return view('clients.create', compact('clients')) ;
    }

    /**
     * Enregistrer un nouvel utilisateur dans la base de données.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max :255',
            'prenom' => 'required|string|max :255',
            'email'=> 'required|email|unique :clients,email',
            'telephone' => 'required|regex:/^[0-9]+$/|min:8|max:20',
            'adresse' => 'nullable|string|max :255',
        ]) ;

       Client::create($request->all());

        return redirect()->route('clients.index')->with('success', 'Client créé avec succès !') ;
    }

    /**
     * Afficher les détails d’un utilisateur.
     */
    public function show($id)
    {
        $client= Client ::findOrFail($id) ;
        return view('clients.show', compact('client')) ;
    }

    /**
     * Afficher le formulaire d’édition d’un utilisateur.
     */
    public function edit(Client $client)
    {
        
        return view('clients.edit', compact('client')) ;
    }

    /**
     * Mettre à jour les informations d’un utilisateur.
     */
    public function update(Request $request, Client $client)
    {
        $request->validate([
            'nom' => 'required|string|max :255',
            'prenom' => 'required|string|max :255',
            'email'=> 'required|email|unique :clients,email',
            'telephone' => 'required|regex:/^[0-9]+$/|min:8|max:20',
            'adresse' => 'nullable|string|max :255',
        ]) ;

       $client->update($request->all());
        return redirect()->route('clients.index')->with('success', 'Client mis à jour avec succès !') ;
    }

    /**
     * Supprimer un utilisateur.
     */
   
        public function destroy(Client $client)
        {
            $client->delete() ;
            return redirect()->route('clients.index')->with('success', 'Client supprimé avec succès') ;
        }
    
}
