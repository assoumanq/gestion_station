<x-layouts.app :title="__('Clients')">
<div class="container">
    <h1>Créer un utilisateur</h1>

    <form action="{{ route('clients.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name">Nom</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="name">Prenom</label>
            <input type="text" name="name" class="form-control" required>
        </div>


        <div class="mb-3">
            <label for="email">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="adresse">Adresse</label>
            <input type="text" name="text" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="telephone">Telephone</label>
            <input type="number"name="telephone" class="form-control" required>
        </div>

       

        <button class="btn btn-success">Créer</button>
    </form>
</div>
</x-layouts.app>

