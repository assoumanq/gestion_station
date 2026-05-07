<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Employe;
use App\Models\Caisse;
use App\Models\Warehouse;
use App\Models\VenteProduit;
use App\Models\MouvementStock;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;

class VenteProduitTable extends Component
{
    use WithPagination;


    public $search = '';
    public $perPage = 5;
public $messageErreur ;
    public $showModal = false;
    public $isEdit = false;
    public $venteId;
    public $product_id,$warehouse_id,$employe_id,$quantite,$montant,$date_vente;

    protected $paginationTheme = 'tailwind';

   public function rules(){  
    
       
        return[
            'product_id'=>'required|exists:products,id',
            'warehouse_id'=>'required|exists:warehouses,id',
            'employe_id'=>'required|exists:employes,id',
            'quantite'=>'required|integer|min:0',
          
            'date_vente' => 'required|date',

        ];

       
    }

    Public function updated($property)
    {
        if (in_array($property, ['product_id', 'quantite'])) {
            $this->calculerMontant() ;
        }
    }

    Public function calculerMontant()
    {
        if ($this->product_id && $this->quantite) {
            $product = Product::find($this->product_id) ;
            if ($product) {
                $this->montant = $this->quantite * $product->prix_vente ;
            }
        }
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
$ventes=VenteProduit::with(['product','warehouse','employe'])->paginate($this->perPage);
        $mouvements=MouvementStock::latest()->take(10)->get();

        return view('livewire.vente-produit-table', [
            'ventes'=>$ventes,
            'products'=>Product::all(),
            'warehouses'=>Warehouse::all(),
           'employes' => Employe::where('poste', 'caissier')->get(),
            'mouvements'=>$mouvements
        ]);
    }

    public function openModal($id = null)
    {
        $this->resetValidation();
        $this->reset(['product_id', 'warehouse_id','employe_id' ,'quantite','montant','date_vente', 'venteId']);
        $this->showModal = true;
        $this->isEdit = false;

        if ($id) {
            $vente = VenteProduit::findOrFail($id);
            $this->fill($vente->only(['product_id', 'warehouse_id','employe_id' ,'quantite','montant','date_vente']));
            $this->venteId = $vente->id;
            $this->isEdit = true;
        }
    }

    public function save()
    {
        $this->validate($this->rules()) ;
    
        $product = Product ::find($this->product_id) ;
        if ($product) {
            $this->montant = $this->quantite * $product->prix_vente ;
        }
    
        $stock = \App\Models\Stock::where('product_id', $this->product_id)
            ->where('warehouse_id', $this->warehouse_id)
            ->first() ;
    
        if ( !$stock) {
            $this->addError('warehouse_id', "Ce produit n'est pas disponible dans l'entrepot selectionné") ;
             
            return ;
        }
    
        if ($this->isEdit && $this->venteId) {
            $vente = VenteProduit ::findOrFail($this->venteId) ;
            $ancienneQuantite = $vente->quantite ;
            $diff = $this->quantite - $ancienneQuantite ;
    
            if ($diff > 0 && $diff > $stock->quantite) {
                $this->addError('quantite', "Stock insuffisant : il ne reste que {$stock->quantite} unités");

                return ;
            }
    
            $data = [
                'product_id' => $this->product_id,
                'warehouse_id' => $this->warehouse_id,
                'employe_id' => $this->employe_id,
                'quantite' => $this->quantite,
                'montant'=> $this->montant,
                'date_vente' => $this->date_vente,
            ] ;
    
            $vente->update($data) ;
    
            if ($diff != 0) {
                $stock->quantite -= $diff ;
                $stock->save() ;
    
                MouvementStock ::create([
                    'product_id' => $this->product_id,
                    'warehouse_id' => $this->warehouse_id,
                    'quantite' => abs($diff),
                    'type' => $diff > 0 ? 'sortie' : 'entree',
                    'motif' => 'Modification vente de produit ID :' . $vente->id,
                ]) ;
            }
    
            Session()->flash('message', 'Vente mise à jour avec succès.') ;
        } else {
            if ($this->quantite > $stock->quantite) {
                $this->addError('quantite', "Stock insuffisant : il ne reste que {$stock->quantite} unités") ;
                return ;
            }
    
            $data = [
                'product_id' => $this->product_id,
                'warehouse_id' => $this->warehouse_id,
                'employe_id' => $this->employe_id,
                'quantite' => $this->quantite,
                'montant'=> $this->montant,
                'date_vente' => $this->date_vente,
            ] ;
    
            $vente = VenteProduit ::create($data) ;
    
            $stock->quantite -= $this->quantite ;
            $stock->save() ;
    
            MouvementStock ::create([
                'product_id' => $this->product_id,
                'warehouse_id' => $this->warehouse_id,
                'quantite' => $this->quantite,
                'type' => 'sortie',
                'motif' => 'Vente de produit',
            ]) ;
    
            Caisse::addMouvement('Vente Produit', $this->montant, 'entree', now()) ;
    
            Session()->flash('message', 'Vente ajoutée avec succès.') ;
        }
    
        $this->showModal = false ;
        $this->reset(['product_id', 'warehouse_id', 'employe_id', 'quantite', 'montant', 'date_vente','venteId', 'isEdit']) ;
    }
    

    public function delete ($id)
    {
       $vente= VenteProduit::findOrFail($id);
       
       \App\Models\Caisse::addMouvement("Annulation vente id: $id",
       $vente->montant,
   'sortie',
   now());
$stock=\App\Models\Stock::where('product_id',$vente->product_id)
->where('warehouse_id',$vente->warehouse_id)
->first();
if($stock){
    $stock->quantite+=$vente->quantite;
    $stock->save();

    MouvementStock::create([
        'product_id'=>$vente->product_id,
        'warehouse_id'=>$vente->warehouse_id,
        'quantite'=>$vente->quantite,
        'type'=>'entree',
        'motif'=>'Annulation vente produit ID:' . $id,

    ]);
}

   $vente->delete();
        session()->flash('message', 'Vente supprimée.');
    }
}
