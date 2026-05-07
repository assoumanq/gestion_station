<?php
namespace App\Livewire;

use App\Models\Inventaire;
use App\Models\Cuve;
use App\Models\Livraison;
use App\Models\Vente;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Carbon;

class InventaireTable extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 5;

    public $showModal = false;
    public $isEdit = false;

    public $cuve_id, $date, $stock_reel;
    public $inventaireId;

    protected $paginationTheme = 'tailwind';

    protected $rules = [
        'cuve_id' => 'required|exists:cuves,id',
        'date' => 'required|date',
        'stock_reel' => 'required|numeric|min:0',
    ];

    public function mount()
    {
        $this->date = today()->toDateString();
    }

    public function updatedPerPage() { $this->resetPage(); }
    public function updatingSearch() { $this->resetPage(); }

    public function render()
    {
        $inventaires = Inventaire::with('cuve')
            ->when($this->search, fn($q) =>
                $q->whereHas('cuve', fn($c) =>
                    $c->where('nom', 'like', '%' . $this->search . '%')))
            ->orderBy('date', 'desc')
            ->paginate($this->perPage);

        return view('livewire.inventaire-table', [
            'inventaires' => $inventaires,
            'cuves' => Cuve::all(),
        ]);
    }

    public function openModal($id = null)
    {
        $this->resetValidation();
        $this->reset(['cuve_id', 'stock_reel', 'date', 'inventaireId']);
        $this->showModal = true;
        $this->isEdit = false;

        if ($id) {
            $inv = Inventaire::findOrFail($id);
            $this->fill($inv->only(['cuve_id', 'stock_reel', 'date']));
            $this->inventaireId = $inv->id;
            $this->isEdit = true;
        }
    }

    public function save()
    {
        $this->validate();

        $previous = Inventaire::where('cuve_id', $this->cuve_id)
            ->where('date', '<', $this->date)
            ->orderBy('date', 'desc')
            ->first();

        $stock_initial = $previous ? $previous->stock_reel : 0;

        $entree = Livraison::where('cuve_id', $this->cuve_id)
            ->whereDate('date_livraison', $this->date)
            ->sum('quantite');

        $sortie = DB::table('ventes')
            ->join('pompes', 'ventes.pompe_id', '=', 'pompes.id')
            ->where('pompes.cuve_id', $this->cuve_id)
            ->whereDate('ventes.date_vente', $this->date)
            ->sum('ventes.quantite');

        $stock_theorique = $stock_initial + $entree - $sortie;
        $ecart = $this->stock_reel - $stock_theorique;

        $data = [
            'cuve_id' => $this->cuve_id,
            'date' => $this->date,
            'stock_initial' => $stock_initial,
            'entree' => $entree,
            'sortie' => $sortie,
            'stock_theorique' => $stock_theorique,
            'stock_reel' => $this->stock_reel,
            'ecart' => $ecart,
        ];

        if ($this->isEdit && $this->inventaireId) {
            Inventaire::findOrFail($this->inventaireId)->update($data);
            session()->flash('message', 'Inventaire mis à jour.');
        } else {
            Inventaire::updateOrCreate(
                ['cuve_id' => $this->cuve_id, 'date' => $this->date],
                $data
            );
            session()->flash('message', 'Inventaire enregistré.');
        }

        $this->showModal = false;
    }

    public function delete($id)
    {
        Inventaire::destroy($id);
        session()->flash('message', 'Inventaire supprimé.');
    }
}
