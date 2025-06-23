<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleTable extends Component
{
    use WithPagination;


    public $search = '';
    public $perPage = 5;

    public $showModal = false;
    public $isEdit = false;
    public $roleId;
    public $name;
    public $permissions=[];
    public $selectedPermissions=[];


    protected $paginationTheme = 'tailwind';

    protected function rules() {
        $nameRule = 'required|string|max:255|unique:roles,name';
        if($this->isEdit && $this->roleId){  
        $nameRule = 'required|string|max:255|unique:roles,name,' .
        $this->roleId;
        }
        return[
            
            'name'=>$nameRule,
            'selectedPermissions'=>'array', 
            'selectedPermissions.*'=>'exists:permissions,id', 
        ];
    }
    
    public function updatingSearch()
    {
        $this->resetPage();
    }
    public function mount()
    {
        $this->permissions=Permission::all();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }


   
    public function render()
    {
       $roles=Role::with('permissions')->paginate(10);
        return view('livewire.role-table', [
            'roles' => $roles,
            
        ]);
    }

    public function openModal($id = null)
    {
        $this->resetValidation();
        $this->reset(['name', 'roleId', 'selectedPermissions']);
        $this->showModal = true;
        $this->isEdit = false;

        if ($id) {
            $role =Role::findOrFail($id);
            $this->name = $role->name;
            $this->roleId = $role->id;
            $this->selectedPermissions= $role->permissions->pluck('id')->toArray();
           
            $this->isEdit = true;
        }
    }

    public function save()
    {
        $this->validate();
if($this->isEdit){
    $role=Role::findOrFail($this->roleId);
    $role->update(['name'=>$this->name]);
    $permissionNames=Permission::whereIn('id',$this->selectedPermissions)->pluck('name')->toArray();
    $role->syncPermissions($permissionNames);

            session()->flash('message', 'Role mis à jour avec succès.');
        } else {
           $role=Role::create(['name'=>$this->name]);
            $role->syncPermissions($this->selectedPermissions);
            session()->flash('message', 'Role créé avec succès.');
        }

        $this->showModal = false;
        $this->reset(['name', 'selectedPermissions','roleId', 'isEdit']);
    }

    public function delete($id)
    {
        Role::destroy($id);
        session()->flash('message', 'Role supprimé.');
    }
}
