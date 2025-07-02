<?php

namespace App\Livewire;

use App\Models\Depense;
use App\Models\CategorieDepense;
use App\Models\Caisse;
use Livewire\Component;
use Livewire\WithPagination;

class DepenseTable extends Component
{
    use WithPagination;

public $errorMessage=null;
    public $search = '';
    public $perPage = 5;

    public $showModal = false;
    public $isEdit = false;
    public $depenseId;

    public $description, $categorie_id, $montant,$date_depense;

    protected $paginationTheme = 'tailwind';
    protected function rules() {

    return[
       'description' => 'required|string|max:255',
        'categorie_id' => 'required|exists:categories_depenses,id',
       'montant'=>'required|numeric|min:0',
       'date_depense' => 'required|date',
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

       
    
           
        

        return view('livewire.depense-table', [
            'depenses' =>Depense::with('categorie')
            ->where('description','like',"%{$this->search}%")
            ->orderByDesc('date_depense')
            ->paginate($this->perPage),
            'categories'=>CategorieDepense::all(),
                    
        ]);
    }

    public function openModal($id = null)
    {
        $this->resetValidation();
        $this->reset(['description', 'categorie_id', 'montant','date_depense', 'depenseId']);
        $this->showModal = true;
        $this->isEdit = false;

        if ($id) {
            $depense =Depense::findOrFail($id);
            $this->fill($depense->only(['description', 'categorie_id', 'montant','date_depense']));
            $this->depenseId = $depense->id;
            $this->isEdit = true;
        }
    }

    public function save()
    {
        $this->validate($this->rules());
        $soldeCaisse=\App\Models\Caisse::getSolde();
        if($this->montant > $soldeCaisse)
        {
            $this->errorMessage='le solde de la caisse est insuffisant pour cette depense';
            return;
        }
$this->errorMessage=null;

        $data = [
            'description' => $this->description,
            'categorie_id' => $this->categorie_id,
            'montant' => $this->montant,
            'date_depense' => $this->date_depense,
        ];

        if ($this->isEdit) {
            Depense::findOrFail($this->depenseId)->update($data);
            session()->flash('message', 'Depense mis à jour avec succès.');
        } else {
            Depense::create($data);
            Caisse::addMouvement(

                $this->description,
                $this->montant,
                'sortie',
                $this->date_depense
            );
            session()->flash('message', 'Depense ajoutée avec succès.');
        }

        $this->showModal = false;
        $this->reset(['description', 'categorie_id', 'montant','date_depense', 'depenseId', 'isEdit']);
    }

    public function delete($id)
    {
        
        $depense=Depense::findOrFail($id);

        \App\Models\Caisse::addMouvement("Annulation depense id: $id",
    $depense->montant,
'entree',
now());
$depense->delete();
        
        session()->flash('message', 'Depense supprimé.');
    }
}
