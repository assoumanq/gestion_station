<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Warehouse;
use App\Models\Stock;
use App\Models\MouvementStock;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;

class StockTable extends Component
{
    use WithPagination;


    public $search = '';
    public $perPage = 5;

    public $showModal = false;
    public $isEdit = false;
    public $stockId;
    public $product_id,$warehouse_id,$quantite;

    protected $paginationTheme = 'tailwind';

   public function rules(){  
    $rule=Rule::unique('stocks')->where(function($query)
    {
        return $query->where('warehouse_id',$this->warehouse_id);
    });
    if($this->isEdit && $this->stockId)
    {
        $rule->ignore($this->stockId);
    }
       
        return[
            'product_id'=>['required','exists:products,id', $rule],
            'warehouse_id'=>'required|exists:warehouses,id',
            'quantite'=>'required|integer|min:0',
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
$stocks=Stock::with(['product','warehouse'])->paginate($this->perPage);
        

        return view('livewire.stock-table', [
            'stocks'=>$stocks,
            'products'=>Product::all(),
            'warehouses'=>Warehouse::all()
        ]);
    }

    public function openModal($id = null)
    {
        $this->resetValidation();
        $this->reset(['product_id', 'warehouse_id', 'quantite', 'stockId']);
        $this->showModal = true;
        $this->isEdit = false;

        if ($id) {
            $stock = Stock::findOrFail($id);
            $this->fill($stock->only(['product_id', 'warehouse_id', 'quantite']));
            $this->stockId = $stock->id;
            $this->isEdit = true;
        }
    }

    public function save()
    {
        $this->validate($this->rules());

        $data = [
            'product_id' => $this->product_id ?: null,
            'warehouse_id' => $this->warehouse_id ?: null,
            'quantite' => $this->quantite ?: null,
        ];

        if ($this->isEdit && $this->stockId) {
           $stock=Stock::findOrFail($this->stockId);
            $ancienneQuantite=$stock->quantite;
            $stock->update($data);
            $difference=$this->quantite - $ancienneQuantite;
            if($difference>0)
            {
                MouvementStock::create([
                    'product_id'=>$this->product_id,
                    'warehouse_id'=>$this->warehouse_id,
                    'quantite'=>$difference,
                    'type'=>'entree',
                    'motif'=>'Mise à jour du stock',


                ]);

            }elseif($difference<0)
            {
                MouvementStock::create([
                    'product_id'=>$this->product_id,
                    'warehouse_id'=>$this->warehouse_id,
                    'quantite'=>abs($difference),
                    'type'=>'sortie',
                    'motif'=>'Mise à jour du stock',

                ]);
            }
            session()->flash('message', 'Stock mis à jour avec succès.');
        } else {
            Stock::create($data);
            MouvementStock::create([
                'product_id'=>$this->product_id,
                'warehouse_id'=>$this->warehouse_id,
                'quantite'=>$this->quantite,
                'type'=>'entree',
                'motif'=>'Creation de stock',

            ]);
            session()->flash('message', 'Stock créé avec succès.');
        }

        $this->showModal = false;
        $this->reset(['product_id', 'warehouse_id', 'quantite', 'stockId', 'isEdit']);
    }

    public function delete($id)
    {
        Stock::destroy($id);
        session()->flash('message', 'Produit supprimé.');
    }
}
