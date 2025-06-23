<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class UserTable extends Component
{
    use WithPagination;


    public $search = '';
    public $perPage = 5;

    public $showModal = false;
    public $isEdit = false;
    public $userId;
public $roles=[];
public $role;
    public $name, $email, $password,$password_confirmation;

    protected $paginationTheme = 'tailwind';

    protected function rules() {
        $emailRule = 'required|email|unique:users,email';
        if($this->isEdit && $this->userId){
            $emailRule='required|email|unique:users,email,' . $this->userId;
        }
        return[
            'name'=>'required|string|max:255',
            'email'=>$emailRule,
            'password'=>$this->isEdit ? 
            'nullable|string|min:8|confirmed' :
            'required|string|min:8|confirmed',
            'role'=>'required|exists:roles,name',
        ];
    }
    
    public function updatingSearch()
    {
        $this->resetPage();
    }
    public function mount()
    {
        $this->roles=Role::all();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }


   
    public function render()
    {
        $users = User::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        return view('livewire.user-table', [
            'users' => $users,
            
        ]);
    }

    public function openModal($id = null)
    {
        $this->resetValidation();
        $this->reset(['name', 'email', 'password', 'role', 'userId']);
        $this->showModal = true;
        $this->isEdit = false;

        if ($id) {
            $user = User::findOrFail($id);
            $this->fill($user->only(['name', 'email']));
            $this->role=$user->getRoleNames()->first();
            $this->userId = $user->id;
            $this->isEdit = true;
        }
    }

    public function save()
    {
        $this->validate($this->rules());

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            
            
        ];

        if($this->password){
            $data['password'] = bcrypt($this->password);
        }
        if ($this->isEdit) {
            $user=User::findOrFail($this->userId);
            $user->update($data);
            $user->syncRoles($this->role);
            session()->flash('message', 'Utilisateur mis à jour avec succès.');
        } else {
           $user=User::create($data);
            $user->assignRole($this->role);
            session()->flash('message', 'Utilisateur créé avec succès.');
        }

        $this->showModal = false;
        $this->reset(['name', 'email', 'password', 'role', 'userId', 'isEdit']);
    }

    public function delete($id)
    {
        User::destroy($id);
        session()->flash('message', 'Utilisateur supprimé.');
    }
}
