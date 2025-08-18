@extends('layouts.app') {{-- Adapte si tu as un autre layout --}}

@section('content')
<div class="container mt-4">

    {{-- Titre + bouton d'ajout --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Liste des Formations</h2>
        <a href="{{ route('formation.create') }}" class="btn btn-success">Ajouter une formation</a>
    </div>

    {{-- Affichage d'un message de succès --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tableau des formations --}}
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Niveau</th>
                <th>Cycle</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($formations as $formation)
                <tr>
                    <td>{{ $formation->id }}</td>
                    <td>{{ $formation->nom }}</td>
                    <td>{{ $formation->niveau }}</td>
                    <td>{{ $formation->cycle }}</td>
                    <td class="d-flex gap-2">
                        <a href="{{ route('formation.edit', $formation->id) }}" class="btn btn-primary btn-sm">Modifier</a>

                        <form action="{{ route('formation.destroy', $formation->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette formation ?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Aucune formation disponible.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
