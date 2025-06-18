<?php

namespace App\Http\Controllers;

use App\Models\MouvementStock;
use App\Models\Stock;
use Illuminate\Http\Request;

class StockController extends Controller
{
    //

    public static function ajouterStock($produit_id, $entrepot_id, $quantite, $motif = null)
    {
        $stock = Stock::firstOrCreate(
            ['produit_id' => $produit_id, 'entrepot_id' => $entrepot_id],
            ['quantite' => 0]
        );

        $stock->increment('quantite', $quantite);

        MouvementStock::create([
            'produit_id' => $produit_id,
            'entrepot_id' => $entrepot_id,
            'type' => 'entree',
            'quantite' => $quantite,
            'motif' => $motif
        ]);
    }


    public static function diminuerStock($produit_id, $entrepot_id, $quantite, $motif = null)
    {
        $stock = Stock::where('produit_id', $produit_id)
            ->where('entrepot_id', $entrepot_id)
            ->firstOrFail();

        if ($stock->quantite < $quantite) {
            throw new \Exception("Stock insuffisant");
        }

        $stock->decrement('quantite', $quantite);

        MouvementStock::create([
            'produit_id' => $produit_id,
            'entrepot_id' => $entrepot_id,
            'type' => 'sortie',
            'quantite' => $quantite,
            'motif' => $motif
        ]);
    }


    public static function getQuantite($produit_id, $entrepot_id)
    {
        return Stock::where('produit_id', $produit_id)
            ->where('entrepot_id', $entrepot_id)
            ->value('quantite') ?? 0;
    }
}
