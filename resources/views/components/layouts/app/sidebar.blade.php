<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
    
</head>

<body class="min-h-screen bg-white dark:bg-zinc-800">
    <flux:sidebar sticky stashable class="border-r border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

        <a href="{{ route('dashboard') }}" class="mr-5 flex items-center space-x-2" wire:navigate>
            <x-app-logo class="size-8" href="#"></x-app-logo>
        </a>

        <flux:navlist variant="outline">
            <flux:navlist.group heading="Platform" class="grid">
                <flux:navlist.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>{{ __('Dashboard') }}</flux:navlist.item>
            </flux:navlist.group>

            <flux:navlist.group expandable heading="Tiers" class="hidden lg:grid">
                <flux:navlist.item icon="home" :href="route('clients.index')" :current="request()->routeIs('clients.index')" wire:navigate>{{ __('Clients') }}</flux:navlist.item>
                <flux:navlist.item icon="home" :href="route('fournisseurs.index')" :current="request()->routeIs('fournisseurs.index')" wire:navigate>{{ __('Fournisseurs') }}</flux:navlist.item>
            </flux:navlist.group>
            <flux:navlist.group expandable heading="Produits/Services" class="hidden lg:grid">
                <flux:navlist.item icon="home" :href="route('product.index')" :current="request()->routeIs('product.index')" wire:navigate>{{ __('Produits & services') }}</flux:navlist.item>
                <flux:navlist.item icon="home" :href="route('stocks.index')" :current="request()->routeIs('stocks.index')" wire:navigate>{{ __('Stock') }}</flux:navlist.item>
                 
                <flux:navlist.item icon="home" :href="route('warehouses.index')" :current="request()->routeIs('warehouses.index')" wire:navigate>{{ __('Entrepot') }}</flux:navlist.item>
                <flux:navlist.item icon="home" :href="route('mouvements-stock.index')" :current="request()->routeIs('mouvements-stock.index')" wire:navigate>{{ __('Mouvement Stock') }}</flux:navlist.item>
                <flux:navlist.item icon="home" :href="route('ventes-produit.index')" :current="request()->routeIs('ventes-produit.index')" wire:navigate>{{ __('Vente Produit') }}</flux:navlist.item>
                
            </flux:navlist.group>
            <flux:navlist.group expandable heading="Ventes du carburants" class="hidden lg:grid">
                <flux:navlist.item icon="home" :href="route('cuves.index')" :current="request()->routeIs('cuves.index')" wire:navigate>{{ __('Cuve') }}</flux:navlist.item>
                <flux:navlist.item icon="home" :href="route('pompes.index')" :current="request()->routeIs('pompes.index')" wire:navigate>{{ __('Pompe') }}</flux:navlist.item>
                <flux:navlist.item icon="home" :href="route('ventes.index')" :current="request()->routeIs('ventes.index')" wire:navigate>{{ __('Vente') }}</flux:navlist.item>
                <flux:navlist.item icon="home" :href="route('livraisons.index')" :current="request()->routeIs('livraisons.index')" wire:navigate>{{ __('Livraisons') }}</flux:navlist.item>
                 <flux:navlist.item icon="home" :href="route('inventaires.index')" :current="request()->routeIs('inventaires.index')" wire:navigate>{{ __('Inventaire') }}</flux:navlist.item>
            </flux:navlist.group>
            <flux:navlist.group expandable heading="Factures" class="hidden lg:grid">
                
                <flux:navlist.item icon="home" :href="route('factures-fournisseur.index')" :current="request()->routeIs('factures-fournisseur.index')" wire:navigate>{{ __('Factures fournisseur') }}</flux:navlist.item>
            </flux:navlist.group>

            <flux:navlist.group expandable heading="Finances" class="hidden lg:grid">
                <flux:navlist.item icon="home" :href="route('caisses.index')" :current="request()->routeIs('caisses.index')" wire:navigate>{{ __('Caisse') }}</flux:navlist.item>
                <flux:navlist.item icon="home" :href="route('depenses.index')" :current="request()->routeIs('depenses.index')" wire:navigate>{{ __('Depense') }}</flux:navlist.item>
                <flux:navlist.item icon="home" :href="route('categories.index')" :current="request()->routeIs('categories.index')" wire:navigate>{{ __('Categorie Depense') }}</flux:navlist.item>
            </flux:navlist.group>

            <flux:navlist.group expandable heading="RH" class="hidden lg:grid">
                <flux:navlist.item icon="home" :href="route('employes.index')" :current="request()->routeIs('employes.index')" wire:navigate>{{ __('Employes') }}</flux:navlist.item>
                <flux:navlist.item icon="home" :href="route('salaires.index')" :current="request()->routeIs('salaires.index')" wire:navigate>{{ __('Salaires') }}</flux:navlist.item>
                <flux:navlist.item icon="home" :href="route('comptes.index')" :current="request()->routeIs('comptes.index')" wire:navigate>{{ __('Compte Employes') }}</flux:navlist.item>
            </flux:navlist.group>

        </flux:navlist>

        <flux:spacer />

        <flux:navlist variant="outline">

            <flux:navlist.group heading="Parametre" class="grid">

                <flux:navlist.group expandable heading="Gestion utilisateur" class="hidden lg:grid">
                    <flux:navlist.item icon="user" :href="route('users.index')" :current="request()->routeIs('users.index')" wire:navigate>{{ __('Utilisateurs') }}</flux:navlist.item>
                    <flux:navlist.item icon="user" :href="route('roles.index')" :current="request()->routeIs('roles.index')" wire:navigate>{{ __('Roles') }}</flux:navlist.item>

                </flux:navlist.group>
                <flux:navlist.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>{{ __('Societe') }}</flux:navlist.item>

            </flux:navlist.group>

        </flux:navlist>

        <!-- Desktop User Menu -->
        <flux:dropdown position="bottom" align="start">
            <flux:profile
                :name="auth()->user()->name"
                :initials="auth()->user()->initials()"
                icon-trailing="chevrons-up-down" />

            <flux:menu class="w-[220px]">
                <flux:menu.radio.group>
                    <div class="p-0 text-sm font-normal">
                        <div class="flex items-center gap-2 px-1 py-1.5 text-left text-sm">
                            <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                <span
                                    class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white">
                                    {{ auth()->user()->initials() }}
                                </span>
                            </span>

                            <div class="grid flex-1 text-left text-sm leading-tight">
                                <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                            </div>
                        </div>
                    </div>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <flux:menu.radio.group>
                    <flux:menu.item href="/settings/profile" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                        {{ __('Log Out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:sidebar>

    <!-- Mobile User Menu -->
    <flux:header class="lg:hidden">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

        <flux:spacer />

        <flux:dropdown position="top" align="end">
            <flux:profile
                :initials="auth()->user()->initials()"
                icon-trailing="chevron-down" />

            <flux:menu>
                <flux:menu.radio.group>
                    <div class="p-0 text-sm font-normal">
                        <div class="flex items-center gap-2 px-1 py-1.5 text-left text-sm">
                            <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                <span
                                    class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white">
                                    {{ auth()->user()->initials() }}
                                </span>
                            </span>

                            <div class="grid flex-1 text-left text-sm leading-tight">
                                <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                            </div>
                        </div>
                    </div>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <flux:menu.radio.group>
                    <flux:menu.item href="/settings/profile" icon="cog" wire:navigate>Settings</flux:menu.item>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                        {{ __('Log Out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:header>

    {{ $slot }}

    @fluxScripts
    @livewireScripts
    @stack('scripts')
   
</body>

</html>
