@extends('layouts.app')
@section('content')

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des ecues</title>
    <link rel="stylesheet" href="{{ asset('css/style.css')}}"/>

</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Liste des ecues</h2>
            <a href="{{ route('ecue.create') }}" class="btn btn-success">Ajouter une ecue</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                       
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ecue as $ecues)
                        <tr>
                            <td>{{ $ecues->nom }}</td>
                           
                            <td class="actions">
                                <a href="{{ route('ecue.edit', $ecues->id) }}" class="btn btn-primary btn-sm">Modifier</a>
                                <form action="{{ route('ecue.destroy', $ecues->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette ecue ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-message">Aucune ecue disponible.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
@endsection