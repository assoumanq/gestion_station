<?php

namespace App\Livewire;

use App\Models\FactureClient;
use Livewire\Component;
use Livewire\WithPagination;

class FactureTable extends Component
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
        $factures = FactureClient::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('created_at', 'asc')
            ->paginate($this->perPage);

        return view('livewire.facture-table', [
            'factures' => $factures,
        ]);
    }
}
