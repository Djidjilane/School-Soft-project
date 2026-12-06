@extends('layouts.app')
@section('content')
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Étudiants</title>
    <link rel="stylesheet" href="css/formation_index.css">
</head>
<style>
    .table-container {
    background: white;
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow);
    margin-bottom: 2rem;
}
.table-container thead th{
    position: sticky;
    top: 0;
    z-index: 2;
}
</style>
<body>
    <div class="container">
        <div class="header">
            <h2>Liste des Étudiants</h2>
            <div>
                <a href="{{ route('etudiant.create') }}" class="btn btn-success">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="margin-right: 5px;">
                        <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                    </svg>
                    Ajouter un étudiant
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

      <div class="table-container" style="overflow-y: auto; overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Matricule</th>
                        <th>Photo</th>
                        <th>Nom</th>
                        <th>Prénoms</th>
                        <th>Date de naissance</th>
                        <th>Nationnalité</th>
                        <th>Sexe</th>
                       
                        
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($etudiants as $item)
                        <tr>
                            <td>{{ $item->matricule }}</td>
                            <td>
                                @if ($item->photo)
                                    <img src="{{ asset('storage/' . $item->photo) }}" 
                                        alt="Photo de {{ $item->nom }}" 
                                        class="student-photo">
                                @else
                                    <div style="width: 40px; height: 40px; background-color: #eee; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#999" viewBox="0 0 16 16">
                                            <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                                            <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>
                                        </svg>
                                    </div>
                                @endif
                            </td>
                            <td>{{ $item->nom }}</td>
                            <td>{{ $item->prénom }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->date_de_naissance)->format('d/m/Y') }}</td>
                            <td>{{ $item->nationalité }}</td>
                            <td>{{ $item->sexe }}</td>
                           
                          
                            <td class="actions">
                                <a href="{{ route('etudiant.show', $item->id) }}" class="btn btn-info btn-sm" title="Voir">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/>
                                        <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/>
                                    </svg>
                                </a>
                                <a href="{{ route('etudiant.edit', $item->id) }}" class="btn btn-primary btn-sm" title="Modifier">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z"/>
                                    </svg>
                                </a>
                                <form action="{{ route('inscription.destroy', $item->id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" 
                                                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?')"
                                                        title="Supprimer">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>

                            <!-- Modal -->
                            <div id="modal-{{ $item->id }}" class="modal">
                                <div class="modal-content">
                                    <h3>Confirmation</h3>
                                    <p>Êtes-vous sûr de vouloir supprimer l'étudiant <strong>{{ $item->nom }}</strong> ?</p>

                                    <div class="modal-actions">
                                        <form action="{{ route('etudiant.destroy', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Confirmer</button>
                                        </form>
                                        <button type="button" class="btn btn-secondary" onclick="closeModal({{ $item->id }})">Annuler</button>
                                    </div>
                                </div>
                            </div>

                                
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="19" class="empty-message">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#6c757d" viewBox="0 0 16 16" style="margin-bottom: 10px;">
                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                    <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/>
                                </svg>
                                <br>
                                Aucun étudiant trouvé
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>


 @push('styles')
<link rel="stylesheet" href="{{ asset('css/formation_index.css') }}">
@endpush

</body>
</html>
@endsection