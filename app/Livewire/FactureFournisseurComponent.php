<?php
namespace App\Livewire ;

use Livewire\Component ;
use App\Models\FactureFournisseur ;
use App\Models\PaiementFournisseur ;
use App\Models\Fournisseur ;
use Carbon\Carbon ;

class FactureFournisseurComponent extends Component
{
    public $facture;
    public $formVisible= false;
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
    
    public function mount($id = null)
    {
        $this->description='';
        $this->quantite=1;
        $this->prix_unitaire=0;
        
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

        $this->facture->refresh() ;
        if($this->facture->resteAPayer()==0)
        {
            $this->facture->statut='payée';
            $this->facture->save();
        }
        $this->facture->mettreAJourStatut() ;

        $this->reset(['montant_paiement', 'mode_paiement', 'date_paiement']) ;
        session()->flash('message', 'Paiement effectué avec succès !') ;
    }
    public function getMontantPayeProperty()
    {
        return $this->facture ? $this->facture->montantPaye() : 0;
    }
    public function getResteAPayerProperty()
    {
        return $this->facture ? $this->facture->resteAPayer() : 0;
    }
    
    public function render()
    {
        $this->factures = FactureFournisseur::with('fournisseur')->latest()->get();
        return view('livewire.facture-fournisseur-component', [
            'fournisseurs' => Fournisseur ::all(),
            'montant_paye'=>$this->facture ? $this->facture->montantPaye() : 0,
            'reste_a_payer'=>$this->facture ? $this->facture->resteAPayer() : 0,
          
        ]) ;
    }
   
}