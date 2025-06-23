<?php

namespace App\Livewire;

use App\Models\Warehouse;
use Livewire\Component;
use Livewire\WithPagination;

class WarehouseTable extends Component
{
    use WithPagination;


    public $search = '';
    public $perPage = 5;

    public $showModal = false;
    public $isEdit = false;
    public $wareHouseId;

    public $nom, $emplacement;

    protected $paginationTheme = 'tailwind';

    protected $rules = [
        'nom' => 'required|string|max:255',
        'emplacement' => 'required|string|max:255',
        
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }


    public function render()
    {
        $search = request('search', '');
        $perPage = request('perPage', 5);

        $wareHouses = WareHouse::query()
            ->when($search, fn($q) =>
            $q->where('nom', 'like', '%' . $search . '%'))
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return view('livewire.warehouse-table', compact('wareHouses'));
    }

    public function openModal($id = null)
    {
        $this->resetValidation();
        $this->reset(['nom', 'emplacement', 'wareHouseId']);
        $this->showModal = true;
        $this->isEdit = false;

        if ($id) {
            $wareHouse = WareHouse::findOrFail($id);
            $this->fill($wareHouse->only(['nom', 'emplacement']));
            $this->wareHouseId = $wareHouse->id;
            $this->isEdit = true;
        }
    }

    public function save()
    {
        $this->validate();

        $data = [
            'nom' => $this->nom,
            'emplacement' => $this->emplacement,
            
        ];

        if ($this->isEdit) {
           WareHouse::findOrFail($this->wareHouseId)->update($data);
            session()->flash('message', 'Entrepot mis à jour avec succès.');
        } else {
            WareHouse::create($data);
            session()->flash('message', 'Entrepot créé avec succès.');
        }

        $this->showModal = false;
        $this->reset(['nom', 'emplacement', 'wareHouseId', 'isEdit']);
    }

    public function delete($id)
    {
        WareHouse::destroy($id);
        session()->flash('message', 'Entrepot supprimé.');
    }
}
