<?php

use App\Http\Controllers\ClientController;

use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Livewire\FactureClientComponent;
use App\Livewire\FactureFournisseurComponent;
use App\Livewire\CommandeFournisseurComponent;



foreach (config('tenancy.central_domains') as $domain) {
    Route::domain($domain)->group(function () {

        Route::get('/', function () {
            return redirect('/login');
        })->name('home');

        Route::view('dashboard', 'dashboard')
            ->middleware(['auth', 'verified'])
            ->name('dashboard');
        Route::resource('roles', RoleController::class);
        Route::resource('users', UserController::class);
        Route::resource('clients', ClientController::class);
        
        Route::resource('fournisseurs', FournisseurController::class);
        Route::middleware(['auth'])->group(function () {
            Route::redirect('settings', 'settings/profile');

            Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
            Volt::route('settings/password', 'settings.password')->name('settings.password');
            Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
        });


        Route::get('/produits', [ProductController::class, 'index'])->name('product.index');
    });
}


Route::get('/factures', FactureClientComponent::class);
Route::get('/factures/{id}', FactureClientComponent::class);
Route::get('/factures-fournisseur', FactureFournisseurComponent::class);
Route::get('/factures-fournisseur/{id}', FactureFournisseurComponent::class)->name('factures-fournisseurs.show');
Route::get('/commandes-fournisseur/create', CommandeFournisseurComponent::class);
Route::get('/commandes-fournisseurs/{id}', CommandeFournisseurComponent::class);

Route::get('/warehouses',function()
{
    return view('warehouses.index');
})->name('warehouses.index');
Route::get('/stocks',function()
{
    return view('stocks.index');
})->name('stocks.index');
Route::get('/mouvements-stock',function()
{
    return view('mouvements-stock.index');
})->name('mouvements-stock.index');
Route::get('/cuves',function()
{
    return view('cuves.index');
})->name('cuves.index');
Route::get('/pompes',function()
{
    return view('pompes.index');
})->name('pompes.index');
Route::get('/ventes',function()
{
    return view('ventes.index');
})->name('ventes.index');

Route::get('/livraisons',function()
{
    return view('livraisons.index');
})->name('livraisons.index');

Route::get('/factures',function()
{
    return view('factures.index');
})->name('factures.index');
Route::get('/factures-fournisseur',function()
{
    return view('factures-fournisseur.index');
})->name('factures-fournisseur.index');

Route::get('/employes',function()
{
    return view('employes.index');
})->name('employes.index');


Route::get('/shifts',function()
{
    return view('shifts.index');
})->name('shift.index');

Route::get('/ventes-produit',function()
{
    return view('ventes-produit.index');
})->name('ventes-produit.index');


Route::get('/salaires',function()
{
    return view('salaires.index');
})->name('salaires.index');

Route::get('/categories',function()
{
    return view('categories.index');
})->name('categories.index');


Route::get('/depenses',function()
{
    return view('depenses.index');
})->name('depenses.index');

Route::get('/caisses',function()
{
    return view('caisses.index');
})->name('caisses.index');


Route::get('/comptes',function()
{
    return view('comptes.index');
})->name('comptes.index');



require __DIR__ . '/auth.php';
