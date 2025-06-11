<?php

namespace App\Http\Controllers;

use App\Models\FactureClient;
use App\Models\Client;
use PDF;

use Illuminate\Http\Request;

class FactureClientController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists :clients,id',
            'montant_total' => 'required|numeric|min :0',
            'date_emission' => 'required|date',
            'date_echeance' => 'required|date|after_or_equal :date_emission',
        ]);

        FactureClient::create([
            'client_id' => $request->client_id,
            'montant_total' => $request->montant_total,
            'date_emission' => $request->date_emission,
            'date_echeance' => $request->date_echeance,
            'reference' => FactureClient::genererNumero(), // ici
            'statut' => 'brouillon',
        ]);

        return redirect()->route('factures.index')->with('success', 'Facture créée');
    }
    public function index()
    {
        $factures = FactureClient::with('client')->latest()->paginate(10);
        return view('factures.index', compact('factures'));
    }

    public function create()
    {
        $clients = Client::all();
        return view('factures.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists :clients,id',
            'reference' => 'required|unique :facture_clients',
            'montant_total' => 'required|numeric|min :0',
        ]);

        FactureClient::create($request->all());

        return redirect()->route('factures.index')->with('success', 'Facture créée avec succès.');
    }

    public function show(FactureClient $facture)
    {
        $facture->load('client', 'paiements');
        return view('factures.show', compact('facture'));
    }

    public function edit(FactureClient $facture)
    {
        $clients = Client::all();
        return view('factures.edit', compact('facture', 'clients'));
    }

    public function update(Request $request, FactureClient $facture)
    {
        $request->validate([
            'client_id' => 'required|exists :clients,id',
            'reference' => 'required|unique :facture_clients,reference,' . $facture->id,
            'montant_total' => 'required|numeric|min :0',
        ]);

        $facture->update($request->all());

        return redirect()->route('factures.index')->with('success', 'Facture mise à jour.');
    }

    public function destroy(FactureClient $facture)
    {
        $facture->delete();
        return redirect()->route('factures.index')->with('success', 'Facture supprimée.');
    }

    // Nouvelle méthode : Paiement
    public function payer(Request $request, FactureClient $facture)
    {
        $request->validate([
            'montant' => 'required|numeric|min :0.01',
        ]);

        $facture->paiements()->create([
            'montant' => $request->montant,
            'date' => now(),
        ]);

        return redirect()->back()->with('success', 'Paiement enregistré.');
    }

    // Export PDF
    public function telechargerPDF(FactureClient $facture)
    {
        $pdf = PDF::loadView('factures.pdf', compact('facture'));
        return $pdf->download('facture_' . $facture->reference . '.pdf');
    }
}
