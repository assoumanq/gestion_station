<?php

Namespace App\Livewire ;

use App\Models\Pompe ;
use App\Models\Vente;
use App\Models\Caisse;
use App\Models\Shift;
use App\Models\Employe;
use Carbon\Carbon;
use Livewire\Component ;
use Livewire\WithPagination ;
use Illuminate\Validation\Rule ;

class VenteTable extends Component
{
    Use WithPagination ;

    public $pompe_id ;
    public $employe_id ;
   
    public $messageErreur ;
    public $quantite ;
    public $montant ;
    public $date_vente ;
    public $index_ouverture ;
    public $index_fermeture ;

    public $showModal = false ;
    public $isEdit = false ;
    public $venteId ;

    public $search = '' ;
    public $perPage = 5 ;

    protected $paginationTheme = 'tailwind' ;

    protected function rules()
    {
        return [
            'pompe_id' => 'required|exists:pompes,id',
            'employe_id' => 'required|exists:employes,id',
            'date_vente' => 'required|date',
            'index_ouverture' => [
            'required',
                'integer',
                'min:0',
                function ($attribute, $value, $fail) {
                    $lastVente = Vente::where('pompe_id', $this->pompe_id)
                        ->orderBy('date_vente', 'desc')
                        ->orderBy('id', 'desc')
                        ->first() ;
                    if (!$this->isEdit && $lastVente && $value!=$lastVente->index_fermeture) {
                        $fail("L'index d'ouverture doit être égal à la dernière fermeture enregistrée ({$lastVente->index_fermeture}).") ;
                    }
                }
            ],
            'index_fermeture' => 'required|integer|min:0|gt:index_ouverture',
        ] ;
    }

    public function updatedPompeId($value)
    {
        if ( !$this->isEdit) {
           
            $lastVente = Vente::where('pompe_id', $value)
                ->orderBy('date_vente', 'desc')
                ->orderBy('id', 'desc')
                ->first() ;

            $this->index_ouverture = $lastVente ? $lastVente->index_fermeture : 0 ;
            
        }
    }

    public function openModal($id = null)
    {
        $this->resetValidation() ;
        $this->reset(['pompe_id', 'employe_id','montant','quantite', 'date_vente', 'index_ouverture', 'index_fermeture', 'venteId']) ;
        $this->showModal = true ;
        $this->isEdit = false ;

        if ($id) {
            $vente = Vente::findOrFail($id) ;
            $this->fill($vente->only(['pompe_id','employe_id','montant', 'quantite', 'date_vente', 'index_ouverture', 'index_fermeture'])) ;
            $this->venteId = $vente->id ;
            $this->isEdit = true ;
        } else {
            $this->date_vente = now()->format('Y-m-d') ;
            if($this->pompe_id){
                $this->updatedPompeId($this->pompe_id);
            }
        }
    }
    
    


    
    public function save()
    {
       
        
        
        $this->validate() ;
        
        $pompe=Pompe::with('cuve')->findOrFail($this->pompe_id);
        if($pompe->statut!=='active'){
            $this->addError('pompe_id','Impossible d effectuer une vente avec une pompe inactive');
            return;
        }
$quantite=$this->index_fermeture - $this->index_ouverture;
$prixLitre=$pompe->prix_litre;
$montant=$quantite*$prixLitre;

if($this->isEdit && $this->venteId){
    $vente=Vente::findOrFail($this->venteId);
    $ancienneQuantite=$vente->quantite;
    $diff=$quantite - $ancienneQuantite;
    if($diff > 0 && $diff> $pompe->cuve->stock_actuel){
        $this->addError('index_fermeture',"Stock insuffisant: il ne reste que {
        $pompe->cuve->stock_actuel} litres dans la cuve");
        return;
    }
}else{
    if($quantite > $pompe->cuve->stock_actuel){
        $this->addError('index_fermeture',"Stock insuffisant: il ne reste que {
            $pompe->cuve->stock_actuel} litres dans la cuve");
            return;
    }
}
        $data = [
            'pompe_id' => $this->pompe_id,
            'employe_id' => $this->employe_id,
            'date_vente' => $this->date_vente,
            'index_ouverture' => $this->index_ouverture,
            'index_fermeture' => $this->index_fermeture,
            'quantite' => $quantite,
            'montant' => $montant,
        ] ;

        if ($this->isEdit && $this->venteId) {
            Vente::findOrFail($this->venteId);
            $ancienneQuantite=$vente->quantite;
            $diff=$quantite - $ancienneQuantite;
            $vente->update($data);
            $pompe->cuve->stock_actuel -=$diff;
            $pompe->cuve->save();
            Session()->flash('message', 'Vente mise à jour avec succès.') ;
        } else {
            Vente::create($data) ;
            $pompe->cuve->stock_actuel -=$quantite;
            $pompe->cuve->save();
            Caisse::addMouvement('Vente Carburant',$montant,'entree',now());
            session()->flash('message', 'Vente créée avec succès.') ;
        }

        $this->showModal = false ;
        $this->reset(['pompe_id', 'quantite','montant', 'date_vente', 'index_ouverture', 'index_fermeture', 'venteId', 'isEdit']) ;
        $this->resetPage() ;
    }

    public function delete($id)
    {
       
        $vente= Vente::findOrFail($id);
       
        \App\Models\Caisse::addMouvement("Annulation vente id: $id",
        $vente->montant,
    'sortie',
    now());
    $pompe=Pompe::with('cuve')->find($vente->pompe_id);
    if($pompe &&$pompe->cuve)
    {
        $pompe->cuve->stock_actuel +=$vente->quantite;
        $pompe->cuve->save();

    }
    $vente->delete();
        session()->flash('message', 'Vente supprimée.') ;
        $this->resetPage() ;
    }

   


    Public function updatingSearch()
    {
        $this->resetPage() ;
    }

    Public function updatedPerPage()
    {
        $this->resetPage() ;
    }

    Public function render()
    {
        $query = Vente::with('pompe') ;

        if ($this->search) {
            $query->whereHas('pompe', function ($q) {
                $q->where('nom', 'like', '%' . $this->search .'%') ;
            })->orWhere('date_vente', 'like', '%' . $this->search . '%') ;
        }

        $ventes = $query->orderBy('date_vente', 'desc')->paginate($this->perPage) ;

        return view('livewire.vente-table', [
            'ventes' => $ventes,
            'pompes' => Pompe::all(),
           'employes' => Employe::where('poste', 'pompiste')->get(),

        ]) ;
    }
}
