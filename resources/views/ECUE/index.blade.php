@extends('layouts.app')
@section('content')

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des ecues</title>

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
                            <a href="{{ route('ecue.edit', $ecues->id) }}" class="btn btn-primary btn-sm" title="Modifier">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z"/>
                                    </svg>
                                </a>
                                <form action="{{ route('ecue.destroy', $ecues->id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" 
                                                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette ECUE ?')"
                                                        title="Supprimer">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>


                            <!-- Modal -->
                            <div id="modal-{{ $ecues->id }}" class="modal">
                                <div class="modal-content">
                                    <h3>Confirmation</h3>
                                    <p>Êtes-vous sûr de vouloir supprimer l'ue <strong>{{ $ecues->nom }}</strong> ?</p>

                                    <div class="modal-actions">
                                        <form action="{{ route('ecue.destroy', $ecues->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Confirmer</button>
                                        </form>
                                        <button type="button" class="btn btn-secondary" onclick="closeModal({{ $ecues->id }})">Annuler</button>
                                    </div>
                                </div>
                            </div>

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
@push('styles')
<link rel="stylesheet" href="{{ asset('css/formation_index.css') }}">
@endpush
@push('scripts')
<script src="{{ asset('js/formation_index.js') }}"></script>
@endpush

@endsection