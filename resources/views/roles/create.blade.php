@extends('layouts.app')

@section('content')
<div class= "container">
    <h1>Créer un nouveau Rôle</h1>

    <form action="{{ route('roles.store') }} " method= "POST">
        @csrf

        <div class="form-group">
            <label for="name">Nom du rôle</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name')}}" required>
            @error('name')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="permissions">Permissions</label>
            <select name="permissions[] "id= "permissions" class="form-control" multiple>
                @foreach($permissions as $permission)
                    <option value="{{ $permission->name }}">{{ $permission->name }}</option>
                @endforeach
            </select>
            @error('permissions')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Créer le Rôle</button>
    </form>
</div>
@endsection
