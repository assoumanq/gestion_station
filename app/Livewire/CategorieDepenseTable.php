<?php

namespace App\Livewire;

use App\Models\CategorieDepense;
use Livewire\Component;
use Livewire\WithPagination;

class CategorieDepenseTable extends Component
{
    use WithPagination;


    public $search = '';
    public $perPage = 5;

    public $showModal = false;
    public $isEdit = false;
    public $categorieId;

    public $nom;

    protected $paginationTheme = 'tailwind';
public function rules(){
    return [
        'nom' => 'required|string|max:255|unique:categories_depenses,nom,' .$this->categorieId,
        
        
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

        $categories =CategorieDepense::query()
            ->when($search, fn($q) =>
            $q->where('nom', 'like', '%' . $search . '%'))
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return view('livewire.categorie-depense-table', compact('categories'));
    }

    public function openModal($id = null)
    {
        $this->resetValidation();
        $this->reset(['nom', 'categorieId']);
        $this->showModal = true;
        $this->isEdit = false;

        if ($id) {
            $categorie = CategorieDepense::findOrFail($id);
            $this->fill($categorie->only(['nom']));
            $this->categorieId = $categorie->id;
            $this->isEdit = true;
        }
    }

    public function save()
    {
        $this->validate();

        $data = [
            'nom' => $this->nom,
            
            
        ];

        if ($this->isEdit) {
           CategorieDepense::findOrFail($this->categorieId)->update($data);
            session()->flash('message', 'Categorie mis à jour avec succès.');
        } else {
            CategorieDepense::create($data);
            session()->flash('message', 'Categorie créé avec succès.');
        }

        $this->showModal = false;
        $this->reset(['nom', 'categorieId', 'isEdit']);
    }

    public function delete($id)
    {
        CategorieDepense::destroy($id);
        session()->flash('message', 'Categorie supprimée.');
    }
}
