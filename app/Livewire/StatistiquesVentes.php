<?php

namespace App\Livewire ;

use Livewire\Component ;
use Illuminate\Support\Facades\DB ;
use Carbon\Carbon ;

class StatistiquesVentes extends Component
{
    public $annee ;
    public $statistiques = [] ;

    public function mount()
    {
        $this->annee = now()->year ;
        $this->chargerStatistiques() ;
    }

    public function updatedAnnee()
    {
        $this->chargerStatistiques() ;
        $this->dispatchBrowserEvent('refreshChart', ['detail'=>$this->chartData]) ;
    }

    public function chargerStatistiques()
    {
        $statistiques = [] ;

        for ($mois = 1 ; $mois <= 12 ; $mois++) {
            $debut = Carbon ::create($this->annee, $mois, 1)->startOfMonth() ;
            $fin = (clone $debut)->endOfMonth() ;

            $totalCarburant = DB::table('ventes')
                ->whereBetween('date_vente', [$debut, $fin])
                ->sum('montant') ;

            $totalProduits = DB::table('vente_produits')
                ->whereBetween('date_vente', [$debut, $fin])
                ->sum('montant') ;

            $statistiques[] = [
                'mois' => $debut->locale('fr_FR')->isoFormat('MMMM'),
                'carburant' => $totalCarburant,
                'produits' => $totalProduits,
                'total'=> $totalCarburant + $totalProduits,
            ] ;
        }

        $this->statistiques = $statistiques ;
    }

    Public function getChartDataProperty()
    {
        $labels = [] ;
        $carburants = [] ;
        $produits = [] ;

        foreach ($this->statistiques as $mois) {
            $labels[] = $mois['mois'] ;
            $carburants[] = $mois['carburant'] ;
            $produits[] = $mois['produits'] ;
        }

        return [
            'labels'=> $labels,
            'carburants' => $carburants,
            'produits'=> $produits,
        ] ;
    }

    public function render()
    {
        
        return view('livewire.statistiques-ventes',
        [
            'statistiques'=>$this->statistiques,
            'chartData'=>$this->chartData,
        ]);
        
    }
}