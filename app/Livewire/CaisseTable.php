<?php

namespace App\Livewire;

use App\Models\Caisse;
use App\Models\Vente;
use App\Models\VenteProduit;
use App\Models\CompteEmploye;
use Livewire\Component;
use Livewire\WithPagination;

class CaisseTable extends Component
{
    use WithPagination;


    public $search = '';
    public $perPage = 5;

    public $showModal = false;
    public $isEdit = false;
   public $montantDuJour=0;
    public $montantAttendu ;
    public $montantRemis ;
    public $manquant=0 ;
    public $surplus=0;
    

    protected $paginationTheme = 'tailwind';


    public function updatingSearch()
    {
        $this->resetPage();
    }
public function mount()
{
    $this->montantAttendu=Caisse::getSoldeDuJour();
    $this->montantDuJour=$this->montantAttendu;
    $this->manquant=0;
}
    public function updatedPerPage()
    {
        $this->resetPage();
    }
    Public function updatedMontantRemis()
    {
        $this->manquant =max(0,floatVal($this->montantAttendu) - floatVal($this->montantRemis));
    }
    public function openModal()
    {
        $this->montantAttendu = Caisse::getSoldeDuJour();
        $this->montantRemis=null;
        $this->manquant=0;
        $this->showModal=true;
    }
    Public function validerRemise()
    {
        if(!$this->montantRemis || $this->montantRemis <=0)
        {
            session()->flash('error',"Veuillez saisir un montant valide");
            return;
        }

       
        $this->manquant=$this->montantAttendu - $this->montantRemis;
        if ($this->manquant > 0) {

            // Récupérer les ventes du jour (produits)
            $ventes = Vente::whereDate('created_at', now()->toDateString())
                ->selectRaw('employe_id, SUM(montant) as total')
                ->groupBy('employe_id')
                ->get()
                ->keyBy('employe_id') ;
    
            // Récupérer les ventes carburant du jour
            $ventesProduits = VenteProduit::whereDate('created_at', now()->toDateString())
                ->selectRaw('employe_id, SUM(montant) as total')
                ->groupBy('employe_id')
                ->get()
                ->keyBy('employe_id') ;
    
            // Fusionner les totaux
            $totauxParEmploye = [] ;
    
            foreach ($ventes as $id => $vente) {
                $totauxParEmploye[$id] = $vente->total ;
            }
    
            foreach ($ventesProduits as $id => $vente) {
                if (isset($totauxParEmploye[$id])) {
                    $totauxParEmploye[$id] += $vente->total ;
                } else {
                    $totauxParEmploye[$id] = $vente->total ;
                }
            }
    
            $totalGlobal = array_sum($totauxParEmploye) ;
    
            if ($totalGlobal > 0) {
                foreach ($totauxParEmploye as $employeId => $venteEmploye) {
                    $pourcentage = $venteEmploye / $totalGlobal ;
                    $partManquant = round($this->manquant * $pourcentage, 2) ; // réparti proportionnellement
    
                    $compte = CompteEmploye::firstOrCreate(
                        ['employe_id' => $employeId],
                        ['solde' => 0]
                    ) ;
    
                    $compte->solde -= $partManquant ;
                    $compte->motif = "Déduction manquant du "  . now()->format('d/m/Y') ;
                    $compte->save() ;
                }
            }
    
        }    
        
        if($this->manquant > 0)
        {
            Caisse ::addMouvement(
                "Manquant caisse",
                $this->manquant,
                'sortie'
            ) ;
            session()->flash('error', "Manquant détecté : {$this->manquant} fcfa") ;
        }
        elseif($this->manquant<0)
        {
            $this->surplus=abs($this->manquant);
            Caisse::addMouvement("Surplus detecté",
            $this->surplus,
            'info');
            session()->flash('message',"Surplus detecté : {$this->surplus} fcfa !");
            $this->manquant=0;
        }
        else{
            session()->flash('message', "Remise validée avec succès!") ;
        }
    
        $this->montantRemis=null;
        $this->manquant=0;
        $this->montantAttendu=Caisse::getSoldeDuJour();
        $this->showModal=false;
        // Réinitialiser les champs
        
    }
    
    

    public function render()

    {     
        $this->montantAttendu = Caisse::getSoldeDuJour() ;
        

        
        $query=Caisse::query();
        if($this->search){
            $query->where('description','like','%' . $this->search . '%');
            
               
            }
           $caisses=$query->orderBy('date','desc')->orderBy('id','desc')->paginate($this->perPage);
        return view('livewire.caisse-table', ['caisses'=>$caisses,'soldeActuel'=>Caisse::orderBy('date','desc')->orderBy('id','desc')
        ->value('solde')?? 0,
    ]);

        
    }
}
   