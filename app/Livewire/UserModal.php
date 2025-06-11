<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Component;

class UserModal extends Component
{
     public $showModal = false;
    public $userId = null;
    public $name, $email, $password;

    protected $listeners = ['openUserModal' => 'openModal', 'editUser' => 'loadUser'];

    public function openModal()
    {
        $this->reset(['name', 'email', 'password', 'userId']);
        $this->showModal = true;
    }

    public function loadUser($id)
    {
        $user = User::findOrFail($id);
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->showModal = true;
    }

    public function save()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($this->userId)],
        ];

        if (!$this->userId) {
            $rules['password'] = 'required|min:6';
        }

        $this->validate($rules);

        $user = $this->userId ? User::findOrFail($this->userId) : new User();
        $user->name = $this->name;
        $user->email = $this->email;

        if ($this->password) {
            $user->password = Hash::make($this->password);
        }

        $user->save();

        session()->flash('success', $this->userId ? 'Utilisateur modifié.' : 'Utilisateur ajouté.');
        $this->showModal = false;
        $this->emit('userSaved');
    }

    public function render()
    {
        return view('livewire.user-modal');
    }
}
