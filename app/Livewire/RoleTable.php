<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class RoleTable extends Component
{
    use WithPagination;
    public $search = '';
    public $perPage = 5;

    protected $paginationTheme = 'tailwind'; // ou 'bootstrap' si tu utilises bootstrap

    // Reset pagination lorsqu'on modifie le filtre
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function render()
    {
        $roles = Role::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%');

                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        return view('livewire.role-table', [
            'roles' => $roles,
        ]);
    }
}
