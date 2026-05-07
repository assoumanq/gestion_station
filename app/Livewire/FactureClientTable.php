<?php

Namespace App\Livewire ;

Use App\Models\Client ;
Use App\Models\Facture ;
Use App\Models\FactureLigne ;
Use App\Models\Product ;
Use App\Models\Paiement ;
Use Livewire\Component ;

Class FactureClientTable extends Component
{
    Public $showModal = false ;
    Public $paiementModal = false ;

    Public $client_id ;
    Public $date_facture ;

    Public $lignes = [] ;
    Public $products = [] ;

    Public $total_ht = 0 ;
    Public $tva = 0 ;
    Public $total_ttc = 0 ;

    // Paiement
    Public $montant_paiement ;
    Public $methode_paiement ;
    Public $date_paiement ;
    Public $factureSelectionnee ;

    Protected $rules = [
        'client_id' => 'required|exists:clients,id',
        'date_facture' => 'required|date',
        'lignes.*.product_id' => 'required|exists:products,id',
        'lignes.*.quantite' => 'required|numeric|min:1',
        'lignes.*.prix_unitaire' => 'required|numeric|min:0',
    ] ;

    Public function mount()
    {
        $this->date_facture = date('Y-m-d') ;
        $this->products = Product::all() ;
        $this->lignes = [
            ['product_id' => null, 'quantite' => 1, 'prix_unitaire' => 0, 'total' => 0]
        ] ;

        $this->methode_paiement = 'espèces' ;
        $this->date_paiement = date('Y-m-d') ;
    }

    Public function updatedLignes()
    {
        $this->recalculerTotaux() ;
    }

    Public function updatedLignesProductId()
    {
        foreach ($this->lignes as $index => $ligne) {
            if ($ligne['product_id']) {
                $product = Product::find($ligne['product_id']) ;
                $this->lignes[$index]['prix_unitaire'] = $product->prix_vente ;
                $this->lignes[$index]['quantite'] = 1 ;
                $this->lignes[$index]['total'] = $product->prix_vente ;
            }
        }
        $this->recalculerTotaux() ;
    }

    Public function ajouterLigne()
    {
        $this->lignes[] = ['product_id' => null, 'quantite' => 1, 'prix_unitaire' => 0, 'total' => 0] ;
    }

    Public function supprimerLigne($index)
    {
        Unset($this->lignes[$index]) ;
        $this->lignes = array_values($this->lignes) ;
        $this->recalculerTotaux() ;
    }

    Public function recalculerTotaux()
    {
        $this->total_ht = collect($this->lignes)->sum(fn($l) => $l['quantite'] * $l['prix_unitaire']) ;
        $this->tva = round($this->total_ht * 0.18, 2) ;
        $this->total_ttc = $this->total_ht + $this->tva ;
    }

    Public function enregistrerFacture()
    {
        $this->validate() ;

        $facture = Facture ::create([
            'client_id' => $this->client_id,
            'date_facture' => $this->date_facture,
            'total_ht' => $this->total_ht,
            'tva' => $this->tva,
            'total_ttc' => $this->total_ttc,
            'statut' => 'payee',
            'montant_paye' => 0,
        ]) ;

        foreach ($this->lignes as $ligne) {
            FactureLigne ::create([
                'facture_id' => $facture->id,
                'product_id' => $ligne['product_id'],
                'quantite' => $ligne['quantite'],
                'prix_unitaire' => $ligne['prix_unitaire'],
                'total' => $ligne['quantite'] * $ligne['prix_unitaire'],
            ]) ;
        }

        Session()->flash('message', 'Facture enregistrée avec succès.') ;
        $this->reset(['client_id', 'lignes', 'date_facture', 'total_ht', 'tva', 'total_ttc']) ;
        $this->mount() ; // reset form
        $this->showModal = false ;
    }

    // --- Paiements ---

    Public function ouvrirPaiement($factureId)
    {
        $this->factureSelectionnee = Facture ::findOrFail($factureId) ;
        $this->montant_paiement = $this->factureSelectionnee->total_ttc - $this->factureSelectionnee->montant_paye ;
        $this->date_paiement = date('Y-m-d') ;
        $this->methode_paiement = 'espèces' ;
        $this->paiementModal = true ;
    }

    Public function enregistrerPaiement()
    {
        $this->validate([
            'montant_paiement' => 'required|numeric|min:0.01|max :'. ($this->factureSelectionnee->total_ttc - $this->factureSelectionnee->montant_paye),
            'methode_paiement' => 'required|string|max:50',
            'date_paiement' => 'required|date',
        ]) ;

        Paiement ::create([
            'facture_id' => $this->factureSelectionnee->id,
            'montant_paye' => $this->montant_paiement,
            'methode_paiement' => $this->methode_paiement,
            'date_paiement' => $this->date_paiement,
        ]) ;

        // Mise à jour de la facture
        $this->factureSelectionnee->montant_paye += $this->montant_paiement ;

        if ($this->factureSelectionnee->montant_paye >= $this->factureSelectionnee->total_ttc) {
            $this->factureSelectionnee->statut = 'payee' ;
        } elseif ($this->factureSelectionnee->montant_paye > 0) {
            $this->factureSelectionnee->statut = 'partielle' ;
        }

        $this->factureSelectionnee->save() ;

        $this->paiementModal = false ;
        Session()->flash('message', 'Paiement enregistré avec succès.') ;
    }

    Public function render()
    {
        $factures = Facture ::with('client')->orderBy('date_facture', 'desc')->get() ;
        $clients = Client ::all() ;

        return view('livewire.facture-client-table', compact('factures', 'clients')) ;
    }
}