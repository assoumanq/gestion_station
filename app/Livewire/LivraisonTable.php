<?php

namespace App\Livewire;

use App\Models\Cuve;
use App\Models\Livraison;
use Livewire\Component;
use Livewire\WithPagination;

class LivraisonTable extends Component
{
    use WithPagination;


    public $search = '';
    public $perPage = 5;

    public $showModal = false;
    public $isEdit = false;
    public $livraisonId;

    public $quantite, $cuve_id, $date_livraison;

    protected $paginationTheme = 'tailwind';
    protected function rules() {

    return[
        'quantite' => 'required|numeric|min:0',
        'cuve_id' => 'required|exists:cuves,id',
       'date_livraison'=>'required|date',
    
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

        $livraisons =Livraison::where('quantite', 'like', '%' . $this->search . '%')
        ->orderBy('created_at', 'desc')
                
            ->paginate($perPage);
$cuves=Cuve::all();
        return view('livewire.livraison-table', compact('livraisons','cuves'));
    }

    public function openModal($id = null)
    {
        $this->resetValidation();
        $this->reset(['quantite', 'cuve_id', 'date_livraison', 'livraisonId']);
        $this->showModal = true;
        $this->isEdit = false;

        if ($id) {
            $livraison =Livraison::findOrFail($id);
            $this->fill($livraison->only(['quantite', 'cuve_id', 'date_livraison']));
            $this->livraisonId = $livraison->id;
            $this->isEdit = true;
        }
    }

    public function save()
    {
        $this->validate($this->rules());

        $data = [
            'quantite' => $this->quantite,
            'cuve_id' => $this->cuve_id,
            'date_livraison' => $this->date_livraison,
        ];

        if ($this->isEdit) {
            Livraison::findOrFail($this->livraisonId)->update($data);
            session()->flash('message', 'Livraison mis à jour avec succès.');
        } else {
            $cuve=Cuve::find($this->cuve_id);
            if($cuve->stock_actuel + $this->quantite > $cuve->capacite){
                $this->addError('quantite', 'Livraison impossible : capacite maximale de la cuve depasée.');
                return;
            }
            $livraison=Livraison::create($data);
            $cuve->stock_actuel +=$this->quantite;
            $cuve->save();
            session()->flash('message', 'Livraison ajouté avec succès.');
        }

        $this->showModal = false;
        $this->reset(['quantite', 'cuve_id', 'date_livraison', 'livraisonId', 'isEdit']);
    }

    public function delete($id)
    {
        Livraison::destroy($id);
        session()->flash('message', 'livraison supprimé.');
    }
}
