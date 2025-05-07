@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Détails de l'utilisateur</h1>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $user->name }}</h5>
            <p class= "card-text "><strong>Email :</strong> {{ $user->email }}</p>
            <p class= "card-text "><strong>Rôle :</strong> {{ $user->getRoleNames()->first() }}</p>
        </div>
    </div>

    <a href="{{ route('users.index') }} " class= "btn btn-secondary mt-3">Retour à la liste</a>
</div>
@endsection
