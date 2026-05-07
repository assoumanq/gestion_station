<?php

namespace App\Http\Controllers ;

use Illuminate\Http\Request ;
use Illuminate\Support\Carbon ;
use App\Models\Vente ;
use App\Models\VenteProduit ;
use App\Models\Tenant ;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user() ;
        if ( !$user) {
            return redirect()->route('login') ;
        }

       
$date = $request->query('date') 
    ? \Carbon\Carbon::parse($request->query('date')) 
    : \Carbon\Carbon::today() ;


        // Si domaine central
        if ($this->isCentralDomain($request)) {
            $stats = $this->getCentralStats($date) ;
            $produitsCritiques = collect() ; 
            $carburantsCritiques = collect() ;

            return view('dashboard', array_merge($stats, [
                'produitsCritiques' => $produitsCritiques,
                'carburantsCritiques' => $carburantsCritiques,
                'central' => true,
            ])) ;
        }

        // Si tenant (station)
        $caCarburant = Vente ::whereDate('created_at', $date)->sum('montant') ;
        $caProduits = VenteProduit ::whereDate('created_at', $date)->sum('montant') ;
        $chiffreAffaire = $caCarburant + $caProduits ;

        $litresVendues = Vente ::whereDate('created_at', $date)->sum('quantite') ;

        $produitsCritiques = \App\Models\Stock ::with('product')
            ->where('quantite', '<=', 10)
            ->get() ;

        $carburantsCritiques = \App\Models\Cuve ::where('stock_actuel', '<=', 200)->get() ;

        $currentTenant = tenancy()->tenant ;

        $stats = [
            'globalCA' => $chiffreAffaire,
            'globalLitres' => $litresVendues,
            'parTenant' => [[
                'nom' => $currentTenant->id,
                'chiffreAffaire' => $chiffreAffaire,
                'litresVendues' => $litresVendues,
            ]],
        ] ;

        return view('dashboard', array_merge($stats, [
            'produitsCritiques' => $produitsCritiques,
            'carburantsCritiques' => $carburantsCritiques,
            'central' => false,
        ])) ;
    }

    Private function isCentralDomain(Request $request) : bool
    {
        return in_array($request->getHost(), config('tenancy.central_domains')) ;
    }

    Private function getCentralStats($date)
    {
        $tenants = Tenant ::all() ;
        $stats = [
            'globalCA' => 0,
            'globalLitres' => 0,
            'parTenant' => [],
        ] ;

        foreach ($tenants as $tenant) {
            tenancy()->initialize($tenant) ;

            $caCarburant = Vente ::whereDate('created_at', $date)->sum('montant') ;
            $caProduits = VenteProduit ::whereDate('created_at', $date)->sum('montant') ;
            $chiffreAffaire = $caCarburant + $caProduits ;
            $litres = Vente ::whereDate('created_at', $date)->sum('quantite') ;

            $stats['globalCA'] += $chiffreAffaire ;
            $stats['globalLitres'] += $litres ;

            $currentTenant = tenancy()->tenant ;

            $stats['parTenant'][] = [
                'nom' => $currentTenant->id,
                'chiffreAffaire' => $chiffreAffaire,
                'litresVendues'=> $litres,
            ] ;

            tenancy()->end() ;
        }

        return $stats ;
    }
}
