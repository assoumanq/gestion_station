@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Modifier le Rôle : {{ $role->name }}</h1>

    <form action="{{ route('roles.update', $role) }}" method= »POST »>
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Nom du rôle</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $role->name) }} " required>
            @error('name')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="permissions">Permissions</label>
            <select name="permissions[]" id="permissions" class="form-control" multiple>
                @foreach($permissions as $permission)
                    <option value="{{ $permission->name }}" 
                        @if(in_array($permission->name, $rolePermissions)) selected @endif>
                        {{ $permission->name }}
                    </option>
                @endforeach
            </select>
            @error('permissions')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour le Rôle</button>
    </form>
</div>
@endsection
