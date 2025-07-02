<?php

namespace App\Livewire;

use App\Models\CompteEmploye;
use Livewire\Component;
use Livewire\WithPagination;

class CompteEmployeTable extends Component
{
    use WithPagination;


    public $search = '';
    public $perPage = 5;

    public $showModal = false;
    public $isEdit = false;
    public $compteId;
    public $employe_id,$solde,$motif,$created_at;
   

    protected $paginationTheme = 'tailwind';

    public function rules(){  
    
       
        return[
            'employe_id'=>'required|exists:employes,id',
            'solde'=>'required|integer|min:0',
          'motif'=>'required|string|',
          
            'created_at' => 'required|date',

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


    public function openModal($id = null)
    {
        $this->resetValidation();
        $this->reset(['employe_id', 'solde', 'motif', 'created_at','compteId']);
        $this->showModal = true;
        $this->isEdit = false;

        if ($id) {
            $compte = CompteEmploye::findOrFail($id);
            $this->fill($compte->only(['employe_id', 'solde', 'motif', 'created_at']));
            $this->compteId = $compte->id;
            $this->isEdit = true;
        }
    }

    public function save()
    {
        $this->validate();

        $data = [
            'employe_id' => $this->employe_id,
            'solde' => $this->solde,
            'motif' => $this->motif,
            'created_at' => $this->created_at,
            
        ];

        if ($this->isEdit) {
            CompteEmploye::findOrFail($this->compteId)->update($data);
            session()->flash('message', 'Compte mis à jour avec succès.');
        } else {
            CompteEmploye::create($data);
            session()->flash('message', 'Compte créé avec succès.');
        }

        $this->showModal = false;
        $this->reset(['employe_id', 'solde', 'motif', 'created_at', 'compteId', 'isEdit']);
    }

    public function delete($id)
    {
        CompteEmploye::destroy($id);
        session()->flash('message', 'Produit supprimé.');
    }


    public function render()
    {    $comptes=CompteEmploye::with('employe')->latest()->
        whereHas('employe',fn($q)=>$q->where('nom','like','%'
    . $this->search . '%'))
    ->orderByDesc('created_at')
    ->paginate($this->perPage);
    $employes=\App\Models\Employe::orderBy('nom')->get();

        return view('livewire.compte-employe-table', ['comptes'=>$comptes,
        'employes'=>$employes,
    ]);

        
    }
}
   