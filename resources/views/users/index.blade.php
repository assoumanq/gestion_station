<x-layouts.app :title="__('utilisateurs')">
<div class="space-y-4">
    <div class="flex items-center justify-between">
    <h1 class="text-xl font-semibold">Liste des utilisateurs</h1>
    <a href= "{{ route('users.create') }} " class="btn btn-success mb-3 "><flux-button icon="plus" color="success">Ajouter un utilisateur</flux-button></a>
</div>
    @if(session('success'))
        <div class="p-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg green-800 dark:text-green-200">{{ session('success') }}</div>
    @endif

    <flux-table>
        <flux:table.row>
            
            <flux:table.cell>S#</flux:table.cell>
               
            </flux:table.row>
        <flux:table.rows>
        @foreach($users as $user)
            <flux:table.row>
            <flux:table.cell>{{$loop->iteration}}</flux:table.cell>
                
        </flux:table.row>
    </flux-table>

</div>
</x-layouts.app>
