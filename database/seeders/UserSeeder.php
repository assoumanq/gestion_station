<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'voir dashboard',
            'gerer utilisaateurs',
            'voir ventes',
            'creer vente',
            'gerer stock',
        ];
        foreach($permissions as $permission)
        {
            Permission::firstOrCreate(['name'=>$permission]);
        }
        $roles = [
            'admin'=>['voir dashboard',
            'gerer utilisaateurs',
            'voir ventes',
            'creer vente',
            'gerer stock'],
            'gerant'=>['voir dashboard',
            'voir ventes',
            'creer vente',
            'gerer stock'],
            'caissier'=>['voir dashboard','creer vente'],
            'pompiste'=>['creer vente'],
        ];
        foreach($roles as $role => $permission)
        {
            $roleModel = Role::firstOrCreate(['name'=>$role]);
            $roleModel->syncPermissions($permission);
        }
        $users = [[ 
            'name'=>'Samir Abdoulaye',
            'email'=>'samir@gmail.com',
            'password'=> Hash::make('samir1234'),
            'role'=>'admin'
        ],
        [
            'name'=>'Ali Issa',
            'email'=>'ali@gmail.com',
            'password'=> Hash::make('ali1234'),
            'role'=>'gerant'
        ],
        [
            'name'=>'Abdoul Karim',
            'email'=>'abdoul@gmail.com',
            'password'=> Hash::make('abdoul1234'),
            'role'=>'caissier'
        ],
        [
            'name'=>'Idi Harouna',
            'email'=>'idi@gmail.com',
            'password'=> Hash::make('idi1234'),
            'role'=>'pompiste'
        ]
        ];
        foreach($users as $data){
            $user = User::create([
                'name'=>$data['name'],
                'email'=>$data['email'],
                'password'=>$data['password'],
            ]);
           $user->assignRole($data['role']);
        }
    }
}