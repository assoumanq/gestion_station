<?php
namespace App\Livewire ;

use App\Models\Employe ;
use Livewire\Component ;
use Livewire\WithPagination ;
use Illuminate\Support\Facades\Hash ;

class EmployeTable extends Component
{
    use WithPagination ;

    public $search = '' ;
    public $perPage = 5 ;

    public $showModal = false ;
    public $isEdit = false ;
    public $employeId ;

    public $nom, $prenom, $email, $mot_de_passe,$poste ;

    protected $paginationTheme = 'tailwind' ;

    protected function rules()
    {
        return [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:employes,email' . ($this->employeId ? ',' . $this->employeId : ''),
            'mot_de_passe' => $this->isEdit ? 'nullable|string|min :6' : 'required|string|min :6',
            'poste' => 'required|string|max:255',
        ] ;
    }

    Public function updatingSearch()
    {
        $this->resetPage() ;
    }

    Public function updatedPerPage()
    {
        $this->resetPage() ;
    }

    public function render()
    {
        $employes = Employe ::where('nom', 'like', '%'.$this->search.'%')
            ->orWhere('prenom', 'like', '%'.$this->search.'%')
            ->orWhere('email', 'like', '%'.$this->search.'%')
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage) ;

        return view('livewire.employe-table', compact('employes')) ;
    }

    public function openModal($id=null)
    {
        $this->resetValidation() ;
        $this->reset(['nom', 'prenom', 'email', 'mot_de_passe','poste', 'employeId']) ;
        $this->showModal = true ;
        $this->isEdit = false ;

        if ($id) {
            $employe = Employe ::findOrFail($id) ;
            $this->fill($employe->only(['nom', 'prenom', 'email','poste'])) ;
            $this->employeId = $employe->id ;
            $this->isEdit = true ;
        }
    }

    public function save()
    {
        $this->validate() ;

        $data = [
            'nom' => $this->nom,
            'prenom' => $this->prenom,
            'email' => $this->email,
            'poste' => $this->poste,
        ] ;

        if ($this->mot_de_passe) {
            $data['mot_de_passe'] = Hash::make($this->mot_de_passe) ;
        }

        if ($this->isEdit) {
            Employe::findOrFail($this->employeId)->update($data) ;
            Session()->flash('message', 'Employé mis à jour avec succès.') ;
        } else {
            Employe ::create($data) ;
            Session()->flash('message', 'Employé ajouté avec succès.') ;
        }

        $this->showModal = false ;
        $this->reset(['nom', 'prenom', 'email', 'mot_de_passe','poste', 'employeId', 'isEdit']) ;
    }

    public function delete($id)
    {
        Employe::destroy($id) ;
        session()->flash('message', 'Employé supprimé.') ;
    }
}
