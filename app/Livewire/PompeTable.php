<?php

namespace App\Livewire;

use App\Models\Cuve;
use App\Models\Pompe;
use Livewire\Component;
use Livewire\WithPagination;

class PompeTable extends Component
{
    use WithPagination;


    public $search = '';
    public $perPage = 5;

    public $showModal = false;
    public $isEdit = false;
    public $pompeId;

    public $nom, $cuve_id, $statut;

    protected $paginationTheme = 'tailwind';
    protected function rules() {

    return[
        'nom' => 'required|string|max:255',
        'cuve_id' => 'required|exists:cuves,id',
       'statut'=>'required|in:active,inactive',
    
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

        $pompes =Pompe::where('nom', 'like', '%' . $this->search . '%')
        ->orderBy('created_at', 'desc')
                
            ->paginate($perPage);
$cuves=Cuve::all();
        return view('livewire.pompe-table', compact('pompes','cuves'));
    }

    public function openModal($id = null)
    {
        $this->resetValidation();
        $this->reset(['nom', 'cuve_id', 'statut', 'pompeId']);
        $this->showModal = true;
        $this->isEdit = false;

        if ($id) {
            $pompe =Pompe::findOrFail($id);
            $this->fill($pompe->only(['nom', 'cuve_id', 'statut']));
            $this->pompeId = $pompe->id;
            $this->isEdit = true;
        }
    }

    public function save()
    {
        $this->validate($this->rules());

        $data = [
            'nom' => $this->nom,
            'cuve_id' => $this->cuve_id,
            'statut' => $this->statut,
        ];

        if ($this->isEdit) {
            Pompe::findOrFail($this->pompeId)->update($data);
            session()->flash('message', 'Pompe mis à jour avec succès.');
        } else {
            Pompe::create($data);
            session()->flash('message', 'Pompe ajouté avec succès.');
        }

        $this->showModal = false;
        $this->reset(['nom', 'cuve_id', 'statut', 'pompeId', 'isEdit']);
    }

    public function delete($id)
    {
        Pompe::destroy($id);
        session()->flash('message', 'Pompe supprimé.');
    }
}
