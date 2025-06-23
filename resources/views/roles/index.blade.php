<x-layouts.app :title="__('Roles')">
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold">Liste des roles</h1>
        </div>
        @if(session('success'))
        <div class="p-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg green-800 dark:text-green-200">{{ session('success') }}</div>
        @endif

        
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
            <livewire:role-table></livewire:role-table>
        </div>



    </div>
</x-layouts.app>
