<?php

namespace App\Livewire;

use App\Models\MouvementStock;
use Livewire\Component;
use Livewire\WithPagination;

class MouvementStockTable extends Component
{
    use WithPagination;


    public $search = '';
    public $perPage = 5;

    public $showModal = false;
    public $isEdit = false;
   
   

    protected $paginationTheme = 'tailwind';


    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }


    public function render()
    {     $query=MouvementStock::with(['product','warehouse']);
        if($this->search){
            $query->whereHas('product',function($q)
            {
                $q->where('nom','like','%' . $this->search . '%');
            })
            ->orWhereHas('warehouse',function ($q)
            {
                $q->where('nom','like','%' . $this->search . '%');
            })
            ->orWhere('type','like','%' . $this->search .'%')
            ->orWhere('motif','like','%' . $this->search .'%');
        }
$mouvements=$query->orderBy('created_at','desc')->paginate($this->perPage);
        return view('livewire.mouvement-stock-table', ['mouvements'=>$mouvements
    ]);

        
    }
}
   