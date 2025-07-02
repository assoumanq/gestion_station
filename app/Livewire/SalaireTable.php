<?php

namespace App\Livewire;

use App\Models\Employe;
use App\Models\Caisse;
use App\Models\Depense;
use App\Models\Salaire;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon;

class SalaireTable extends Component
{
    use WithPagination;

public $errorMessage=null;
    public $search = '';
    public $perPage = 5;

    public $showModal = false;
    public $isEdit = false;
    public $salaireId;

    public $employe_id, $heure_travaillees, $taux_horaire,$salaire_mensuel,$mois;

    protected $paginationTheme = 'tailwind';
    protected function rules() {

    return[
        'heure_travaillees' => 'required|numeric|min:0',
        'employe_id' => [  'required','exists:employes,id',
        function($attribute,$value,$fail){  
            $query=Salaire::where('employe_id',$value)
            ->whereMonth('mois',\Carbon\Carbon::parse($this->mois)->month)
            ->whereYear('mois',\Carbon\Carbon::parse($this->mois)->year);
            if($this->isEdit && $this->salaireId)
            {
                $query->where('id','!=',$this->salaireId);
            }
            if($query->exists())
            {
                $fail("Cet employe a deja recu un salaire pour ce mois");
            }
        },
    ],
       'taux_horaire'=>'required|numeric|min:0',
       'mois' => 'required|date',
    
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
public function calculerSalaire()
{
    if($this->heure_travaillees && $this->taux_horaire)
    {
        $this->salaire_mensuel=$this->heure_travaillees * $this->taux_horaire;
    }
}

    public function render()
    {
        $search = request('search', '');
        $perPage = request('perPage', 5);

        $salaires =Salaire::with('employe')
        ->latest()
                
            ->paginate($perPage);
        return view('livewire.salaire-table', [   
        'salaires'=>$salaires,
        'employes'=>Employe::all(),
    ]);
    }

    public function openModal($id = null)
    {
        $this->resetValidation();
        $this->reset(['heure_travaillees', 'employe_id', 'taux_horaire','salaire_mensuel','mois', 'salaireId']);
        $this->showModal = true;
        $this->isEdit = false;

        if ($id) {
            $salaire =Salaire::findOrFail($id);
            $this->fill($salaire->only(['heure_travaillees', 'employe_id', 'taux_horaire','salaire_mensuel','mois']));
            $this->salaireId = $salaire->id;
            $this->isEdit = true;
        }
    }

    public function save()
    {
        $this->validate($this->rules());
        $this->calculerSalaire();

        $soldeCaisse=\App\Models\Caisse::getSolde();
        if($this->salaire_mensuel > $soldeCaisse)
        {
            $this->errorMessage='le solde de la caisse est insuffisant pour payer ce salaire';
            return;
        }
$this->errorMessage=null;
        $data = [
            'heure_travaillees' => $this->heure_travaillees,
            'employe_id' => $this->employe_id,
            'taux_horaire' => $this->taux_horaire,
            'salaire_mensuel' => $this->salaire_mensuel,
            'mois' => $this->mois,
        ];

        if ($this->isEdit) {
            Salaire::findOrFail($this->salaireId)->update($data);
            session()->flash('message', 'Salaire mis à jour avec succès.');
        } else {
            Salaire::create($data);
            $categorieSalaireId=\App\Models\CategorieDepense::where('nom','Salaire')->value('id');
            Depense::create([
                'employe_id'=>$this->employe_id,
                'montant'=>$this->salaire_mensuel,
                'date_depense'=>$this->mois,
                'description'=>'Paiement Salaire',
                'categorie_id'=>$categorieSalaireId,
            ]);

            Caisse::addMouvement(

                'Paiement salaire employe id:' . $this->employe_id,
                $this->salaire_mensuel,'sortie',
                $this->mois
            );
            session()->flash('message', 'Salaire ajouté avec succès.');
        }

        $this->showModal = false;
        $this->reset(['heure_travaillees', 'employe_id', 'taux_horaire','salaire_mensuel','mois', 'salaireId', 'isEdit']);
    }

    public function delete($id)
    {
        Salaire::destroy($id);
        session()->flash('message', 'Salaire supprimé.');
    }
}
