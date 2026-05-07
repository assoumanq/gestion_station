<?php
namespace App\Livewire ;

use Livewire\Component ;
use App\Models\FactureFournisseur ;
use App\Models\PaiementFournisseur ;
use App\Models\Fournisseur ;
use App\Models\Product;
use App\Models\Depense;
use App\Models\CategorieDepense;
use App\Models\Caisse;
use App\Models\Stock;
use Livewire\WithPagination;
use Illuminate\Support\Str;
use Carbon\Carbon ;

class FactureFournisseurComponent extends Component
{



    use WithPagination;
    public $search = '';
    public $perPage = 5;
    public $products=[];
    public $suggestions=[];
    public $product_selectionne_id=null;
    public $facture;
    public $formVisible= false;
      public $isEdit = false;
   
    public $fournisseur_id ;
    public $date_facture ;
    public $numero_facture ;
    public $montant_ht = 0 ;
    public $montant_tva = 0 ;
    public $montant_ttc = 0 ;
    public $description='';
    public $quantite=1;
    public $prix_unitaire=0;
    public $statut = 'brouillon' ;
    public $lignes = [] ;
   
    public $montant_paiement ;
    public $mode_paiement ;
    public $date_paiement ;


    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }
    
    public function mount($id = null)
    {
        $this->description='';
        $this->quantite=1;
        $this->prix_unitaire=0;   
            $this->products=Product::all()->toArray();
        
        
        if($id){
            $this->facture=FactureFournisseur::with('lignes','paiements')->findOrFail($id);
            $this->fournisseur_id=$this->facture->fournisseur_id;
            $this->date_facture=$this->facture->date_facture;
            $this->numero_facture=$this->facture->numero;
            $this->montant_ht=$this->facture->montant_ht;
            $this->montant_tva=$this->facture->montant_tva;
            $this->montant_ttc=$this->facture->montant_ttc;
            $this->statut=$this->facture->statut;
            $this->lignes=$this->facture->lignes->toArray();
           
            $this->formVisible = true;
        }else{
            $this->facture=null;
            $this->date_facture=Carbon::now()->format('Y-m-d');
            $this->numero_facture='FAC-' . now()->year . '-' . str_pad(FactureFournisseur::count() + 1,3, '0', STR_PAD_LEFT);
            $this->formVisible = false;
        }
    }

    public function selectionnerProduit($productId)
{
    $product = Product::find($productId) ;
    if ($product) {
        $this->product_selectionne_id = $product->id ;
        $this->description = $product->nom ;
        $this->prix_unitaire = $product->prix_vente ; // ou prix_vente si tu veux
    }
}

    public function afficherFormulaire()
{
    $this->resetExcept(['factures','formVisible']);
    $this->formVisible = true;
    $this->facture=null;
    $this->date_facture=Carbon::now()->format('Y-m-d');
    $this->numero_facture='FAC-' . now()->year . '-' . 
    str_pad(FactureFournisseur::count() + 1,3, '0',STR_PAD_LEFT);
}

    public function addLigne()
    {
        $this->validate([
            'description'=>'required|string',
            'quantite'=>'required|numeric|min:1',
            'prix_unitaire'=>'required|numeric|min:0.01',
        ]);
       
        
        $montant_ht = $this->quantite * $this->prix_unitaire ;
        $montant_tva = $montant_ht * 0.2 ;
        $montant_ttc = $montant_ht + $montant_tva ;

        $this->lignes[] = [
            'product_id'=>$this->product_selectionne_id,
            'description' => $this->description,
            'quantite' => $this->quantite,
            'prix_unitaire' => $this->prix_unitaire,
            'montant_ht' => $montant_ht,
            'montant_tva' => $montant_tva,
            'montant_ttc' => $montant_ttc
        ] ;
$this->reset(['description','quantite','prix_unitaire']);
        // Recalculer le total
        $this->recalculerTotaux() ;
    }

    public function removeLigne($index)
    {
        unset($this->lignes[$index]) ;
        $this->lignes=array_values($this->lignes);
        $this->recalculerTotaux() ;
    }

    public function recalculerTotaux()
    {
        $this->montant_ht = array_sum(array_column($this->lignes, 'montant_ht')) ;
        $this->montant_tva = array_sum(array_column($this->lignes, 'montant_tva')) ;
        $this->montant_ttc = array_sum(array_column($this->lignes, 'montant_ttc')) ;
    }

    Public function enregistrerFacture()
    {
        $this->validate([
            'fournisseur_id' => 'required',
        ]) ;

        $facture = FactureFournisseur ::create([
            'fournisseur_id' => $this->fournisseur_id,
            'numero' => $this->numero_facture,
            'date_facture' => $this->date_facture,
            'montant_ht' => $this->montant_ht,
            'montant_tva' => $this->montant_tva,
            'montant_ttc' => $this->montant_ttc,
            'statut' => $this->statut,
        ]) ;

        foreach ($this->lignes as $ligne) {
            $facture->lignes()->create($ligne) ;
        }

        session()->flash('message', 'Facture créée avec succès !') ;
        return redirect()->to('/factures-fournisseur/' . $facture->id) ; // Recharge avec l’ID pour activer le mode paiement
    }

    Public function effectuerPaiement()
    {
        $this->validate([
            'montant_paiement' => 'required|numeric|min :0.01',
            'mode_paiement' => 'required|string',
            'date_paiement' => 'required|date',
        ]) ;

        if ( !$this->facture) {
            session()->flash('error', 'Aucune facture chargée.') ;
            return ;
        }

        PaiementFournisseur::create([
            'facture_fournisseur_id' => $this->facture->id,
            'montant' => $this->montant_paiement,
            'mode_paiement' => $this->mode_paiement,
            'date_paiement' => Carbon ::parse($this->date_paiement),
        ]) ;

        $categorie = \App\Models\CategorieDepense::firstOrCreate(['nom' => 'Achat fournisseur']) ;

\App\Models\Depense::create([
    'description' => 'Paiement facture fournisseur N°' . $this->facture->numero,
    'categorie_id' => $categorie->id,
    'montant' => $this->montant_paiement,
    'date_depense' => $this->date_paiement,
]) ;

\App\Models\Caisse::addMouvement(
    'Paiement facture fournisseur N°' . $this->facture->numero,
    $this->montant_paiement,
    'sortie',
    $this->date_paiement
) ;


        $this->facture->refresh() ;
        if($this->facture->resteAPayer()==0)
        {
            $this->facture->statut='payée';
            $this->facture->save();
            foreach($this->facture->lignes as $ligne)
            {
               
                if(!empty($ligne->product_id))
                {
                   $stock=\App\Models\Stock::where('product_id',$ligne->product_id)->first();
                   if($stock)
                   {
                    $stock->quantite +=$ligne->quantite;
                    $stock->save();

                   }else{
                    \App\Models\Stock::create([
                        'product_id'=>$ligne->product_id,
                        'quantite'=>$ligne->quantite,
                    ]);
                   }
                }
            }
        }
        $this->facture->mettreAJourStatut() ;

        $this->reset(['montant_paiement', 'mode_paiement', 'date_paiement']) ;
        session()->flash('message', 'Paiement effectué avec succès !') ;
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
    public function getMontantPayeProperty()
    {
        return $this->facture ? $this->facture->montantPaye() : 0;
    }
    public function getResteAPayerProperty()
    {
        return $this->facture ? $this->facture->resteAPayer() : 0;
    }
public function updatedDescription($value)
{
    $this->suggestions=Product::where('nom','like','%' . $value . '%')
    ->limit(5)
    ->get()
    ->map(function($product)
    {
        return[
            'id'=>$product->id,
            'nom'=>$product->nom,
            'prix_vente'=>$product->prix_vente,
        ];
    })
    ->toArray();
}
    public function getSuggestionsProperty()
    {
        return collect($this->products)->filter(function($product)
        {
            return Str::contains(Str::lower($product['nom']),
            Str::lower($this->description));
        })
        ->take(10)
        ->values();
    }
    public function render()
    {
        $factures = FactureFournisseur::with('fournisseur')
        ->whereHas('fournisseur',
        function($query)
             {
                
                    $query->where('nom', 'like', '%' . $this->search . '%');
                })
                        ->orWhere('numero', 'like', '%' . $this->search . '%')
                        ->latest()
                        ->paginate($this->perPage);
                
        
            
            

        return view('livewire.facture-fournisseur-component', [
            'fournisseurs' => Fournisseur::all(),
            'factures'=>$factures,
            'montant_paye'=>$this->facture ? $this->facture->montantPaye() : 0,
            'reste_a_payer'=>$this->facture ? $this->facture->resteAPayer() : 0,
          
        ]) ;
    }
   
}