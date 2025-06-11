<x-layouts.app :title="__('utilisateurs')">
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold">Liste des clients</h1>
            <a href="{{ route('users.create') }} " class="btn btn-success mb-3 "><flux-button icon="plus" color="success">Ajouter un utilisateur</flux-button></a>
        </div>
        @if(session('success'))
        <div class="p-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg green-800 dark:text-green-200">{{ session('success') }}</div>
        @endif

        <flux:modal.trigger name="ajouter utilisateur">
            <flux:button><a href="{{ route('users.create') }}" class="btn btn-success  mb-3">Ajouter Utilisateur</a></flux:button>
        </flux:modal.trigger>

        <flux:modal name="edit-profile" class="md:w-96">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">Update profile</flux:heading>
                    <flux:text class="mt-2">Make changes to your personal details.</flux:text>
                </div>

                <flux:input label="Name" placeholder="Your name" />

                <flux:input label="Date of birth" type="date" />

                <div class="flex">
                    <flux:spacer />

                    <flux:button type="submit" variant="primary">Save changes</flux:button>
                </div>
            </div>
        </flux:modal>


        <div class="overflow-x-auto">
            <livewire:user-table></livewire:user-table>
        </div>



    </div>
</x-layouts.app>
