<div class="p-4">

@if (session()->has('message'))
    <div
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 3000)"
        x-show="show"
        x-transition
        class="fixed top-4 right-4 z-50 bg-success text-white px-4 py-2 rounded shadow-lg">
        {{ session('message') }}
    </div>
    @endif
    <!-- Barre de recherche et filtre par page -->
    
    <form method="GET" class="flex flex-col md:flex-row items-center justify-between mb-4 gap-2">
        <input
            type="text"
            wire:model.debounce.500ms="search"
            placeholder="Rechercher un utilisateur..."
            class="input input-bordered w-full md:w-1/3"
        />

        <div class="flex items-center gap-2">
            <label class="text-sm">Afficher</label>
            <select name="perPage" onchange="this.form.submit()" class="select select-sm select-bordered">
                <option value="5" {{ request('perPage') == 5 ? 'selected' : '' }}>5</option>
                <option value="10" {{ request('perPage') == 10 ? 'selected' : '' }}>10</option>
                <option value="25" {{ request('perPage') == 25 ? 'selected' : '' }}>25</option>
            </select>
            <span class="text-sm">par page</span>
        </div>
        <button type="submit" class="btn btn-sm">Rechercher</button>
        <button type="button" class="btn btn-primary btn-sm" wire:click="openModal">+ Ajouter</button>
</form>

    <!-- Tableau des utilisateurs -->
    <div class="overflow-x-auto rounded-lg shadow">
        <table class="table table-zebra">
            <thead class="bg-base-200">
                <tr>
                    <th>#</th>
                    <th>Utilisateur</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $index => $user)
                    <tr>
                        <td>{{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}</td>

                        <!-- Avatar + Nom -->
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="avatar">
                                     <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ $user->initials() }}
                                    </span>
                                </span>
                                </div>
                                <div>
                                    <div class="font-semibold">{{ $user->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $user->country ?? 'Pays inconnu' }}</div>
                                </div>
                            </div>
                        </td>

                        <!-- Email -->
                        <td class="text-sm text-gray-700">
                            {{ $user->email }}
                        </td>

                        <!-- Rôle -->
                        <td>
                            <span class="badge badge-outline badge-primary text-xs">
                                {{ ucfirst($user->getRoleNames()->first()) }}
                            </span>
                        </td>

                        <!-- Actions -->
                        <td class="text-center space-x-2">
                        <button wire:click="openModal({{ $user->id }})" class="btn btn-xs btn-warning">Modifier</button>
                        <button wire:click="delete({{ $user->id }})" class="btn btn-xs btn-error"
                            onclick="return confirm('Confirmer la suppression ?')">Supprimer</button>
                    </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-500">Aucun utilisateur trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
      <!-- Pagination -->
      <div class="mt-4">
        {{ $users->appends(['search' => request('search'), 'perPage' => request('perPage')])->links() }}
    </div>

    <!-- Modal animé -->
    <div
        wire:ignore.self
        x-data="{ show: @entangle('showModal') }"
        x-show="show"
        x-transition.opacity
        class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50">
        <div
            x-show="show"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            @click.outside="show = false"
            class="bg-white p-6 rounded-lg shadow-lg w-full max-w-lg transform transition-all dark:bg-gray-800">
            <h2 class="text-lg font-semibold mb-4">{{ $isEdit ? 'Modifier' : 'Ajouter' }} un utilisateur</h2>

            <div class="space-y-4">
                <div>
                    <label class="label">Nom</label>
                    <input type="text" wire:model.defer="name" class="input input-bordered w-full">
                    @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                <label for="email">Email</label>
                <input type="email" wire:model.defer="email" class="input input-bordered w-full">
                    @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                <label for="password">Password</label>
                <input type="password" wire:model.defer="password" class="input input-bordered w-full">
                    @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <label for="password">Password Confirmation</label>
                <input type="password" wire:model.defer="password_confirmation" class="input input-bordered w-full">
                    @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="flex gap-2">
                
            <label for="role">Rôle</label>
            <select wire:model.defer="role" class="input input-bordered w-full">
                @foreach($this->roles as $role)
                    <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                @endforeach
            </select>
            @error('role') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

                    
           

            <div class="mt-6 flex justify-end gap-2">
                <button class="btn" wire:click="$set('showModal', false)">Annuler</button>
                <button class="btn btn-primary" wire:click="save">{{ $isEdit ? 'Mettre à jour' : 'Créer' }}</button>
            </div>
        </div>
    </div>
</div>



