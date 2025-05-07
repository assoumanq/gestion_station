@extends('layouts.app')

@section('content')


<div class="container">
    <h1>Liste des Rôles</h1>

    @if(session('success'))
        <div class= "alert alert-success ">
            {{ session('success') }}
        </div>
    @endif

    <a href= "{{ route('roles.create') }}"  class="btn btn-success  mb-3">Ajouter un Rôle</a>
    <div class="table-responsive">
    <table class="table table-sm table-bordered table-hover"  style="width:80%;">
        <thead >
            <tr>
                <th scope="col">S#</th>
                <th scope="col">Nom</th>
                <th scope="col" >Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($roles as $role)
                <tr>
                    <th scope="row">{{$loop->iteration}}</th>
                    <td>{{ $role->name }}</td>
                    
                    <td>
                        
                    <a href="{{ route('roles.show', $role->id) }}" class="btn btn-info btn-sm">Voir</a>
                        <a href="{{ route('roles.edit', $role) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i>Modifier</a>
                        <form action="{{ route('roles.destroy', $role) }}" method="POST" class="btn btn-danger btn-sm">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                        </form>

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>
@endsection
