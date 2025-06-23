<?php

namespace App\Livewire;

use App\Models\Fournisseur;
use Livewire\Component;
use Livewire\WithPagination;

class FournisseurTable extends Component
{
    use WithPagination;


    public $search = '';
    public $perPage = 5;

    public $showModal = false;
    public $isEdit = false;
    public $fournisseurId;

    public $nom, $prenom, $telephone, $adresse,$email,$nif;

    protected $paginationTheme = 'tailwind';
    protected function rules() {
        $emailRule = 'required|email|unique:fournisseurs,email';
        $nifRule = 'required|string|unique:fournisseurs,nif';
        if($this->isEdit && $this->fournisseurId){
            $emailRule='required|email|unique:fournisseurs,email,' . $this->fournisseurId;
            $nifRule='required|string|unique:fournisseurs,nif,' . $this->fournisseurId;
        }

    return[
        'nom' => 'required|string|max :255',
        'prenom' => 'required|string|max :255',
       'email'=>$emailRule,
        'telephone' => 'required|regex:/^[0-9]+$/|min:8|max:20',
        'adresse' => 'nullable|string|max :255',
        'nif' =>$nifRule,
    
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

        $fournisseurs = Fournisseur::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('nom', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                });
    })
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return view('livewire.fournisseur-table', compact('fournisseurs'));
    }

    public function openModal($id = null)
    {
        $this->resetValidation();
        $this->reset(['nom', 'prenom', 'email', 'telephone', 'adresse','nif', 'fournisseurId']);
        $this->showModal = true;
        $this->isEdit = false;

        if ($id) {
            $fournisseur = Fournisseur::findOrFail($id);
            $this->fill($fournisseur->only(['nom', 'prenom', 'email', 'telephone', 'adresse','nif']));
            $this->fournisseurId = $fournisseur->id;
            $this->isEdit = true;
        }
    }

    public function save()
    {
        $this->validate($this->rules());

        $data = [
            'nom' => $this->nom,
            'prenom' => $this->prenom,
            'email' => $this->email,
            'telephone' => $this->telephone,
            'adresse' => $this->adresse,
            'nif' => $this->nif,
        ];

        if ($this->isEdit) {
            Fournisseur::findOrFail($this->fournisseurId)->update($data);
            session()->flash('message', 'Fourniseur mis à jour avec succès.');
        } else {
            Fournisseur::create($data);
            session()->flash('message', 'Fournisseur ajouté avec succès.');
        }

        $this->showModal = false;
        $this->reset(['nom', 'prenom', 'email', 'telephone', 'adresse', 'fournisseurId', 'isEdit']);
    }

    public function delete($id)
    {
        Fournisseur::destroy($id);
        session()->flash('message', 'Fournisseur supprimé.');
    }
}
