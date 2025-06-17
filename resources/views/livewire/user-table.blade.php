<div class="p-4">
    <!-- Barre de recherche et filtre par page -->
    <div class="flex flex-col md:flex-row items-center justify-between mb-4 gap-2">
        <input
            type="text"
            wire:model.debounce.500ms="search"
            placeholder="Rechercher un utilisateur..."
            class="input input-bordered w-full md:w-1/3"
        />

        <div class="flex items-center gap-2">
            <label class="text-sm">Afficher</label>
            <select wire:model="perPage" class="select select-sm select-bordered">
                <option value="5">5</option>
                <option value="10">10</option>
                <option value="25">25</option>
            </select>
            <span class="text-sm">par page</span>
        </div>
    </div>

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
                        <td class="text-center">
                            <button class="btn btn-xs btn-outline btn-info">Détails</button>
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
        {{ $users->links() }}
    </div>
</div>
