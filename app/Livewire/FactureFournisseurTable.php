<?php

namespace App\Livewire;

use App\Models\FactureFournisseur;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Fournisseur;

class FactureFournisseurTable extends Component
{
    use WithPagination;
    public $search = '';
    public $perPage = 5;
    public $facture;
    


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
    
    public function supprimerFacture($id)
    {
        $facture = FactureFournisseur::find($id);
        if($facture){
            $facture->delete();
           
            session()->flash('message', 'facture supprimer avec succès.') ;
        }else{
            session()->flash('error', 'Facture introuvable.') ;
        }
    }

    public function render()
    {
        $factures = FactureFournisseur::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('created_at', 'asc')
            ->paginate($this->perPage);

        return view('livewire.facture-fournisseur-table', [
            'factures' => $factures,
        ]);
    }
}
