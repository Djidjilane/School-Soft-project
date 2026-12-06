@extends('layouts.app')
@section('content')
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier la formation</title>
    
</head>
<body>
    <div class="container">
        <h2>Modifier la formation</h2>

        <form action="{{ route('formation.update', $formation->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nom" class="form-label">Nom de la formation</label>
                <input type="text" id="nom" name="nom" class="form-control @error('nom') is-invalid @enderror" 
                       value="{{ old('nom', $formation->nom) }}" required>
                @error('nom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="niveau" class="form-label">Niveau</label>
                <select id="niveau" name="niveau" class="form-select @error('niveau') is-invalid @enderror" required>
                    @for($i = 1; $i <= 10; $i++)
                        <option value="{{ $i }}" {{ old('niveau', $formation->niveau) == $i ? 'selected' : '' }}>
                            {{ $i }}
                        </option>
                    @endfor
                </select>
                @error('niveau')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="cycle" class="form-label">Cycle</label>
                <select id="cycle" name="cycle" class="form-select @error('cycle') is-invalid @enderror" required>
                    <option value="Licence" {{ old('cycle', $formation->cycle) == 'Licence' ? 'selected' : '' }}>Licence</option>
                    <option value="Master" {{ old('cycle', $formation->cycle) == 'Master' ? 'selected' : '' }}>Master</option>
                    <option value="Doctorat" {{ old('cycle', $formation->cycle) == 'Doctorat' ? 'selected' : '' }}>Doctorat</option>
                </select>
                @error('cycle')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="désignation" class="form-label">Désignation de la formation</label>
                <input type="text" id="désignation" name="désignation" class="form-control @error('désignation') is-invalid @enderror" 
                       value="{{ old('désignation', $formation->désignation) }}" required>
                @error('désignation')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('formation.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/create.css') }}">
    @endpush
</body>
</html>
@endsection