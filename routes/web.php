<?php

use App\Http\Controllers\ClientController;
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
        Route::middleware(['auth'])->group(function () {
            Route::redirect('settings', 'settings/profile');

            Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
            Volt::route('settings/password', 'settings.password')->name('settings.password');
            Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
        });


        Route::get('/produits', [ProductController::class, 'index'])->name('product.index');
    });
}


Route::get('/factures/create', FactureClientComponent::class);
Route::get('/factures/{id}', FactureClientComponent::class);
Route::get('/factures-fournisseur/create', FactureFournisseurComponent::class);
Route::get('/factures-fournisseur/{id}', FactureFournisseurComponent::class)->name('factures-fournisseurs.show');
Route::get('/commandes-fournisseur/create', CommandeFournisseurComponent::class);
Route::get('/commandes-fournisseurs/{id}', CommandeFournisseurComponent::class);



require __DIR__ . '/auth.php';
