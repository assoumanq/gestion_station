<?php
namespace App\Livewire ;

use App\Models\Shift ;
use App\Models\Employe ;
use App\Models\Pompe;
use Livewire\Component ;
use Livewire\WithPagination ;

class ShiftTable extends Component
{
    use WithPagination ;

    public $showModal = false ;
    public $shiftId ;
    public $employe_id, $date, $heure_debut, $heure_fin,$pompe_id;
    public $isEdit = false ;

    protected $rules = [
        'employe_id' => 'required|exists:employes,id',
        'pompe_id' => 'required|exists:pompes,id',
        'date' => 'required|date',
        'heure_debut' => 'required|date_format:H:i',
    'heure_fin' => 'required|date_format:H:i|after:heure_debut',
    ] ;

    public function render()
    {
        return view('livewire.shift-table', [
            'shifts' => Shift::with('employe')->orderByDesc('date')->paginate(10),
            'employes' => Employe::all(),
            'pompes' => Pompe::all(),
        ]) ;
    }
    public function openModal($id=null)
    {
        $this->resetValidation() ;
        $this->reset(['employe_id','pompe_id', 'date', 'heure_debut', 'heure_fin', 'shiftId']) ;
        $this->showModal = true ;
        $this->isEdit = false ;

        if ($id) {
            $shift = Shift ::findOrFail($id) ;
            $this->fill($shift->only(['employe_id','pompe_id', 'date', 'heure_debut', 'heure_fin'])) ;
            $this->shiftId = $shift->id ;
            $this->isEdit = true ;
        }
    }

    public function save()
    {


        $this->validate() ;

        $data = [
            'employe_id' => $this->employe_id,
            'pompe_id' => $this->pompe_id,
            'date' => $this->date,
            'heure_debut' => $this->heure_debut,
            'heure_fin' => $this->heure_fin,
        ] ;

        if ($this->isEdit) {
            Shift ::findOrFail($this->shiftId)->update($data) ;
            Session()->flash('message', 'Shift mis à jour avec succès.') ;
        } else {
            Shift ::create($data) ;
            Session()->flash('message', 'Shift créé avec succès.') ;
        }

        $this->showModal = false ;
        $this->reset(['employe_id','pompe_id', 'date', 'heure_debut', 'heure_fin', 'shiftId', 'isEdit']) ;
    }

    Public function delete($id)
    {
        Shift ::destroy($id) ;
        Session()->flash('message', 'Shift supprimé.') ;
    }
}
