<?php

Namespace App\Livewire ;

Use Livewire\Component ;
Use App\Models\CommandeFournisseur ;
Use App\Models\FactureFournisseur ;
Use App\Models\LigneCommandeFournisseur ;
Use App\Models\Fournisseur ;
Use Carbon\Carbon ;

class CommandeFournisseurComponent extends Component
{
    public $facture;
    Public $commande ;
    Public $fournisseur_id ;
    Public $date_commande ;
    Public $numero_commande ;
    Public $montant_ht = 0 ;
    Public $montant_ttc = 0 ;
    Public $montant_tva = 0 ;
    public $description='';
    public $quantite=1;
    public $prix_unitaire=0;
    Public $statut = 'brouillon' ;
    Public $lignes = [] ;

    

    Public function mount($id = null)
    {
        if ($id) {
            $this->commande = CommandeFournisseur ::with('lignes', 'fournisseur')->findOrFail($id) ;
            $this->fournisseur_id = $this->commande->fournisseur_id ;
            $this->date_commande = $this->commande->date_commande;
            $this->numero_commande = $this->commande->numero ;
            $this->montant_ht = $this->commande->montant_ht ;
            $this->montant_ttc = $this->commande->montant_ttc ;
            $this->statut = $this->commande->statut ;
            $this->lignes=$this->commande->lignes->toArray();
        } else {
            $this->date_commande = Carbon::now()->format('Y-m-d') ;
            $this->numero_commande='CMD-' . now()->year . '-' . str_pad(CommandeFournisseur::count() + 1, 3, '0', STR_PAD_LEFT) ;
            $this->statut = 'brouillon' ;
            $this->lignes = [] ;
        }
    }

    public function addLigne()
    {
        $this->validate([
            'description'=>'required|string',
            'quantite'=>'required|numeric|min:1',
            'prix_unitaire'=>'required|numeric|min:0.01',
        ]);
       
        
        $montant_ht = $this->quantite * $this->prix_unitaire ;
        $montant_tva = $montant_ht * 0.2 ;
        $montant_ttc = $montant_ht + $montant_tva ;

        $this->lignes[] = [
            'description' => $this->description,
            'quantite' => $this->quantite,
            'prix_unitaire' => $this->prix_unitaire,
            'montant_ht' => $montant_ht,
            'montant_tva' => $montant_tva,
            'montant_ttc' => $montant_ttc
        ] ;
$this->reset(['description','quantite','prix_unitaire']);
        // Recalculer le total
        $this->recalculerTotaux() ;
    }

    public function removeLigne($index)
    {
        unset($this->lignes[$index]) ;
        $this->lignes=array_values($this->lignes);
        $this->recalculerTotaux() ;
    }

    public function recalculerTotaux()
    {
        $this->montant_ht = array_sum(array_column($this->lignes, 'montant_ht')) ;
        $this->montant_tva = array_sum(array_column($this->lignes, 'montant_tva')) ;
        $this->montant_ttc = array_sum(array_column($this->lignes, 'montant_ttc')) ;
    }


    Public function enregistrerCommande()
    {
        $this->validate([
            'fournisseur_id' => 'required',
        ]) ;

        $commande = CommandeFournisseur ::create([
            'fournisseur_id' => $this->fournisseur_id,
            'numero' => $this->numero_commande,
            'date_commande' => $this->date_commande,
            'montant_ht' => $this->montant_ht,
            'montant_tva' => $this->montant_tva,
            'montant_ttc' => $this->montant_ttc,
            'statut' => $this->statut,
        ]) ;

        foreach ($this->lignes as $ligne) {
            $commande->lignes()->create($ligne) ;
        }

        session()->flash('message', 'commande créée avec succès !') ;
        return redirect()->to('/commandes-fournisseurs/' . $commande->id) ; // Recharge avec l’ID pour activer le mode paiement
    }
    Public function changerStatut($nouveauStatut)
    {
        $statutsValides = ['brouillon', 'validée','partiellement livrée', 'livrée', 'annulée', 'facturée'] ;

        if ( !in_array($nouveauStatut, $statutsValides)) {
            session()->flash('error', 'Statut invalide.') ;
            return ;
        }

        if ( !$this->commande) {
            session()->flash('error', 'Aucune commande chargée.') ;
            Return ;
        }

        $this->commande->statut = $nouveauStatut ;
        $this->commande->save() ;

        $this->statut = $nouveauStatut ;

        Session()->flash('message', 'Statut modifié avec succès.') ;
    }

    Public function genererFacture()
    {
        if ( !$this->commande) {
            Session()->flash('error', 'Aucune commande chargée.') ;
            return ;
        }

        if ($this->commande->statut === 'facturée') {
            Session()->flash('error', 'Cette commande a déjà une facture.') ;
            return ;
        }

        $facture = FactureFournisseur ::create([
            'fournisseur_id' => $this->commande->fournisseur_id,
            'numero' => 'FAC-' . now()->year . '-' . str_pad(FactureFournisseur ::count() + 1, 3, '0', STR_PAD_LEFT),
            'date_facture' => now()->format('Y-m-d'),
            'montant_ht' => $this->commande->montant_ht,
            'montant_tva' => $this->commande->montant_ht * 0.2,
            'montant_ttc' => $this->commande->montant_ttc,
            'statut' => 'brouillon',
        ]) ;

        foreach ($this->commande->lignes as $ligneCommande) {
            $facture->lignes()->create([
                'description' => $ligneCommande->description,
                'quantite' => $ligneCommande->quantite,
                'prix_unitaire' => $ligneCommande->prix_unitaire,
                'montant_ht' => $ligneCommande->quantite * $ligneCommande->prix_unitaire,
                'montant_tva' => ($ligneCommande->quantite * $ligneCommande->prix_unitaire) * 0.2,
                'montant_ttc' => ($ligneCommande->quantite * $ligneCommande->prix_unitaire) * 1.2,
            ]) ;
        }

        $this->commande->statut = 'facturée' ;
        $this->commande->save() ;

        session()->flash('message', 'Facture générée avec succès.') ;

        return $this->redirectRoute('factures-fournisseur.show'. $facture->id) ;
    }

    Public function render()
    {
        logger('fournisseur_id' . $this->fournisseur_id);
        return view('livewire.commande-fournisseur-component', [
            'fournisseurs' => Fournisseur ::all(),
        ]) ;
    }
}
