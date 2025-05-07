<?php
namespace App\Http\Controllers ;

use App\Models\User ;
use Illuminate\Http\Request ;
use Spatie\Permission\Models\Role ;

class UserController extends Controller
{
    /**
     * Afficher la liste de tous les utilisateurs.
     */
    public function index()
    {
        $users = User ::all() ;
        return view('users.index', compact('users')) ;
    }

    /**
     * Afficher le formulaire de création d’un utilisateur.
     */
    public function create()
    {
        $roles = Role ::all() ; // Récupérer tous les rôles disponibles
        return view('users.create', compact('roles')) ;
    }

    /**
     * Enregistrer un nouvel utilisateur dans la base de données.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max :255',
            'email'=> 'required|email|unique :users,email',
            'password' => 'required|string|min :8|confirmed',
            'role' => 'required|exists :roles,name',
        ]) ;

        $user = User ::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]) ;

        // Assigner le rôle à l’utilisateur
        $user->assignRole($request->role) ;

        return redirect()->route('users.index')->with('success', 'Utilisateur créé avec succès !') ;
    }

    /**
     * Afficher les détails d’un utilisateur.
     */
    public function show($id)
    {
        $user = User ::findOrFail($id) ;
        return view('users.show', compact('user')) ;
    }

    /**
     * Afficher le formulaire d’édition d’un utilisateur.
     */
    public function edit($id)
    {
        $user = User ::findOrFail($id) ;
        $roles = Role ::all() ; // Récupérer tous les rôles disponibles
        return view('users.edit', compact('user', 'roles')) ;
    }

    /**
     * Mettre à jour les informations d’un utilisateur.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max :255',
            'email' => 'required|email|unique :users,email,' . $id,
            'password' => 'nullable|string|min :8|confirmed',
            'role' => 'required|exists :roles,name',
        ]) ;

        $user = User ::findOrFail($id) ;

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password ? bcrypt($request->password) : $user->password,
        ]) ;

        // Mettre à jour les rôles de l’utilisateur
        $user->syncRoles([$request->role]) ;

        return redirect()->route('users.index')->with('success', 'Utilisateur mis à jour avec succès !') ;
    }

    /**
     * Supprimer un utilisateur.
     */
   
        public function destroy(User $user)
        {
            $user->delete() ;
            return redirect()->route('users.index')->with('success', 'Utilisateur supprimé avec succès') ;
        }
    
}
