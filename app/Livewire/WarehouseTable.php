<?php

namespace App\Livewire;

use App\Models\Warehouse;
use Livewire\Component;
use Livewire\WithPagination;

class WarehouseTable extends Component
{
    use WithPagination;


    public $search = '';
    public $perPage = 5;

    public $showModal = false;
    public $isEdit = false;
    public $productId;

    public $nom, $description, $type, $prix_achat, $prix_vente;

    protected $paginationTheme = 'tailwind';

    protected $rules = [
        'nom' => 'required|string|max:255',
        'description' => 'nullable|string',
        'type' => 'required|in:produit,service',
        'prix_achat' => 'required|numeric|min:0',
        'prix_vente' => 'required|numeric|min:0',
    ];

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

        $products = Product::query()
            ->when($search, fn($q) =>
            $q->where('nom', 'like', '%' . $search . '%'))
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return view('livewire.warehouse-table', compact('products'));
    }

    public function openModal($id = null)
    {
        $this->resetValidation();
        $this->reset(['nom', 'description', 'type', 'prix_achat', 'prix_vente', 'productId']);
        $this->showModal = true;
        $this->isEdit = false;

        if ($id) {
            $product = Product::findOrFail($id);
            $this->fill($product->only(['nom', 'description', 'type', 'prix_achat', 'prix_vente']));
            $this->productId = $product->id;
            $this->isEdit = true;
        }
    }

    public function save()
    {
        $this->validate();

        $data = [
            'nom' => $this->nom,
            'description' => $this->description,
            'type' => $this->type,
            'prix_achat' => $this->prix_achat,
            'prix_vente' => $this->prix_vente,
        ];

        if ($this->isEdit) {
            Product::findOrFail($this->productId)->update($data);
            session()->flash('message', 'Produit mis à jour avec succès.');
        } else {
            Product::create($data);
            session()->flash('message', 'Produit créé avec succès.');
        }

        $this->showModal = false;
        $this->reset(['nom', 'description', 'type', 'prix_achat', 'prix_vente', 'productId', 'isEdit']);
    }

    public function delete($id)
    {
        Product::destroy($id);
        session()->flash('message', 'Produit supprimé.');
    }
}
