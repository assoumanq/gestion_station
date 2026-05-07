<?php

Namespace Database\Seeders ;

Use Illuminate\Database\Seeder ;
Use App\Models\User ;
Use Illuminate\Support\Facades\Hash ;
Use Spatie\Permission\Models\Role ;
Use Spatie\Permission\Models\Permission ;
Use Stancl\Tenancy\Database\Models\Tenant ;

Class OlaUserSeeder extends Seeder
{
    Public function run() : void
    {
        // Permissions et rôles communs
        $permissionsList = [
        'voir dashboard',
            'gerer utilisateurs',
            'voir ventes',
            'créer vente',
            'gerer stock',
        ] ;

        $rolesList = [
            'admin'   => ['voir dashboard', 'gerer utilisateurs', 'voir ventes', 'créer vente', 'gerer stock'],
            'gerant'  => ['voir dashboard', 'voir ventes', 'créer vente', 'gerer stock'],
            'caissier'=> ['voir dashboard', 'créer vente'],
            'pompiste'=> ['créer vente'],
        ] ;

        // Utilisateurs par défaut
        $usersList = [
            ['name'=>'Samir Abdoulaye','email'=>'samir@gmail.com','password'=>'samir1234','role'=>'admin'],
            ['name'=>'Ali Issa','email'=>'ali@gmail.com','password'=>'ali1234','role'=>'gerant'],
            ['name'=>'Abdoul Karim','email'=>'abdoul@gmail.com','password'=>'abdoul1234','role'=>'caissier'],
            ['name'=>'Idi Harouna','email'=>'idi@gmail.com','password'=>'idi1234','role'=>'pompiste'],
        ] ;

        // Pour chaque tenant
        foreach (Tenant ::all() as $tenant) {
            $tenant->run(function () use ($permissionsList, $rolesList, $usersList) {

                // Créer les permissions
                foreach ($permissionsList as $permission) {
                    Permission ::firstOrCreate(['name' => $permission]) ;
                }

                // Créer les rôles et assigner les permissions
                foreach ($rolesList as $roleName => $permissions) {
                    $role = Role ::firstOrCreate(['name' => $roleName]) ;
                    $role->syncPermissions($permissions) ;
                }

                // Créer les utilisateurs et leur assigner un rôle
                foreach ($usersList as $data) {
                    $user = User ::firstOrCreate(
                        ['email' => $data['email']], // évite doublons
                        [
                            'name' => $data['name'],
                            'password' => Hash ::make($data['password']),
                        ]
                    ) ;
                    if(isset($data['role'])){   
                    $user->assignRole($data['role']) ;
            }
                }
            }) ;
        }

        $this->command->info('Users, roles, and permissions have been seeded for all tenants.') ;
    }
}

