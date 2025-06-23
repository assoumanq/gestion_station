<?php

namespace App\Livewire;

use App\Models\Client;
use Livewire\Component;
use Livewire\WithPagination;

class ClientTable extends Component
{
    use WithPagination;


    public $search = '';
    public $perPage = 5;

    public $showModal = false;
    public $isEdit = false;
    public $clientId;

    public $nom, $prenom, $telephone, $adresse,$email;

    protected $paginationTheme = 'tailwind';
    protected function rules() {
        $emailRule = 'required|email|unique:clients,email';
        if($this->isEdit && $this->clientId){
            $emailRule='required|email|unique:clients,email,' . $this->clientId;
        }

    return[
        'nom' => 'required|string|max :255',
        'prenom' => 'required|string|max :255',
       'email'=>$emailRule,
        'telephone' => 'required|regex:/^[0-9]+$/|min:8|max:20',
        'adresse' => 'nullable|string|max :255',
    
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

        $clients = Client::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('nom', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                });
    })
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return view('livewire.client-table', compact('clients'));
    }

    public function openModal($id = null)
    {
        $this->resetValidation();
        $this->reset(['nom', 'prenom', 'email', 'telephone', 'adresse', 'clientId']);
        $this->showModal = true;
        $this->isEdit = false;

        if ($id) {
            $client = Client::findOrFail($id);
            $this->fill($client->only(['nom', 'prenom', 'email', 'telephone', 'adresse']));
            $this->clientId = $client->id;
            $this->isEdit = true;
        }
    }

    public function save()
    {
        $this->validate($this->rules());

        $data = [
            'nom' => $this->nom,
            'prenom' => $this->prenom,
            'email' => $this->email,
            'telephone' => $this->telephone,
            'adresse' => $this->adresse,
        ];

        if ($this->isEdit) {
            Client::findOrFail($this->clientId)->update($data);
            session()->flash('message', 'Client mis à jour avec succès.');
        } else {
            Client::create($data);
            session()->flash('message', 'client ajouté avec succès.');
        }

        $this->showModal = false;
        $this->reset(['nom', 'prenom', 'email', 'telephone', 'adresse', 'clientId', 'isEdit']);
    }

    public function delete($id)
    {
        Client::destroy($id);
        session()->flash('message', 'Client supprimé.');
    }
}
