<?php

namespace App\Livewire;

use App\Models\Cuve;
use Livewire\Component;
use Livewire\WithPagination;

class CuveTable extends Component
{
    use WithPagination;


    public $search = '';
    public $perPage = 5;

    public $showModal = false;
    public $isEdit = false;
    public $cuveId;

    public $nom, $capacite, $stock_actuel;

    protected $paginationTheme = 'tailwind';
    protected function rules() {

    return[
        'nom' => 'required|string|max:255',
        'capacite' => 'required|numeric|min:0',
       'stock_actuel'=>'required|numeric|min:0',
    
    ];
}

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

        $cuves =Cuve::where('nom', 'like', '%' . $this->search . '%')
        ->orderBy('created_at', 'desc')
                
    
           
            ->paginate($perPage);

        return view('livewire.cuve-table', compact('cuves'));
    }

    public function openModal($id = null)
    {
        $this->resetValidation();
        $this->reset(['nom', 'capacite', 'stock_actuel', 'cuveId']);
        $this->showModal = true;
        $this->isEdit = false;

        if ($id) {
            $cuve =Cuve::findOrFail($id);
            $this->fill($cuve->only(['nom', 'capacite', 'stock_actuel']));
            $this->cuveId = $cuve->id;
            $this->isEdit = true;
        }
    }

    public function save()
    {
        $this->validate($this->rules());

        $data = [
            'nom' => $this->nom,
            'capacite' => $this->capacite,
            'stock_actuel' => $this->stock_actuel,
        ];

        if ($this->isEdit) {
            Cuve::findOrFail($this->cuveId)->update($data);
            session()->flash('message', 'Cuve mis à jour avec succès.');
        } else {
            Cuve::create($data);
            session()->flash('message', 'Cuve ajouté avec succès.');
        }

        $this->showModal = false;
        $this->reset(['nom', 'capacite', 'stock_actuel', 'cuveId', 'isEdit']);
    }

    public function delete($id)
    {
        Cuve::destroy($id);
        session()->flash('message', 'Cuve supprimé.');
    }
}
