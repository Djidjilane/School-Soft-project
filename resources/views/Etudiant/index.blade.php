@extends('layouts.app')
@section('content')
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Étudiants</title>
    <style>
        /* Variables CSS modernisées */
        :root {
            --primary: #4361ee;
            --primary-hover: #3a56d4;
            --success: #28a745;
            --success-hover: #218838;
            --danger: #dc3545;
            --danger-hover: #c82333;
            --info: #17a2b8;
            --info-hover: #138496;
            --secondary: #6c757d;
            --dark: #343a40;
            --light: #ffffff;
            --background: #f8f9fa;
            --border: #dee2e6;
            --text: #212529;
            --text-light: #6c757d;
            --table-header: #2c3e50;
            --table-row-even: #f8f9fa;
            --table-row-hover: #e9ecef;
            --alert-success: #d4edda;
            --alert-success-text: #155724;
            --border-radius: 0.375rem;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Reset amélioré */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }

        body {
            background-color: var(--background);
            color: var(--text);
            line-height: 1.6;
            padding: 1.5rem;
        }

        /* Conteneur principal */
        .container {
            max-width: 100%;
            margin: 0 auto;
            background: var(--light);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 1.5rem;
            overflow: hidden;
        }

        /* En-tête */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border);
        }

        h2 {
            color: var(--dark);
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
        }

        /* Alertes */
        .alert {
            padding: 0.75rem 1rem;
            margin-bottom: 1rem;
            border-radius: var(--border-radius);
            display: flex;
            align-items: center;
        }

        .alert-success {
            background-color: var(--alert-success);
            color: var(--alert-success-text);
            border-left: 4px solid var(--success);
        }

        .alert-success::before {
            content: "✓";
            margin-right: 0.5rem;
            font-weight: bold;
        }

        /* Tableau amélioré */
        .table-container {
            overflow-x: auto;
            margin-top: 1.5rem;
            border-radius: var(--border-radius);
            border: 1px solid var(--border);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        thead {
            background-color: var(--table-header);
            color: var(--light);
            position: sticky;
            top: 0;
        }

        th, td {
            padding: 0.75rem 1rem;
            text-align: left;
            border: 1px solid var(--border);
            vertical-align: middle;
        }

        th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
        }

        tbody tr {
            transition: var(--transition);
        }

        tbody tr:nth-child(even) {
            background-color: var(--table-row-even);
        }

        tbody tr:hover {
            background-color: var(--table-row-hover);
        }

        /* Boutons modernisés */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius);
            font-weight: 500;
            font-size: 0.875rem;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            border: none;
            gap: 0.375rem;
        }

        .btn-sm {
            padding: 0.375rem 0.75rem;
            font-size: 0.8125rem;
        }

        .btn-success {
            background-color: var(--success);
            color: var(--light);
        }

        .btn-success:hover {
            background-color: var(--success-hover);
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            background-color: var(--primary);
            color: var(--light);
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .btn-danger {
            background-color: var(--danger);
            color: var(--light);
        }

        .btn-danger:hover {
            background-color: var(--danger-hover);
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .btn-info {
            background-color: var(--info);
            color: var(--light);
        }

        .btn-info:hover {
            background-color: var(--info-hover);
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Actions */
        .actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            display: flex;
        align-items: center;

        }

        /* Message vide */
        .empty-message {
            text-align: center;
            padding: 2rem;
            color: var(--text-light);
            font-style: italic;
        }

        /* Formulaire inline */
        form {
            display: inline;
        }

        /* Photo de profil */
        .student-photo {
            width: 3.1rem;
            height: 3rem;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid var(--border);
        }

        /* Badges pour les états */
        .badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 1rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .badge-success {
            background-color: #d1fae5;
            color: #065f46;
        }

        .badge-warning {
            background-color: #fef3c7;
            color: #92400e;
        }

        .badge-danger {
            background-color: #fee2e2;
            color: #991b1b;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 1.5rem;
            gap: 0.5rem;
        }

        .pagination-link {
            padding: 0.5rem 0.75rem;
            border-radius: var(--border-radius);
            border: 1px solid var(--border);
            color: var(--primary);
            text-decoration: none;
            transition: var(--transition);
        }

        .pagination-link:hover {
            background-color: var(--primary);
            color: var(--light);
        }

        .pagination-link.active {
            background-color: var(--primary);
            color: var(--light);
            border-color: var(--primary);
        }
        .actions form {
    display: inline-block;
    margin: 0;
}
        /* Responsive amélioré */
        @media (max-width: 1024px) {
            .container {
                padding: 1rem;
            }
            
            .header {
                flex-direction: column;
                align-items: stretch;
            }
            
            .header a {
                width: 100%;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 0.75rem;
            }
            
            th, td {
                padding: 0.5rem;
                font-size: 0.8125rem;
            }
            
            .actions {
                flex-direction: column;
                gap: 0.25rem;
            }
            
            .btn {
                width: 100%;
            }
        }

        /* Animation pour les lignes */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        tbody tr {
            animation: fadeIn 0.3s ease-out forwards;
        }

        tbody tr:nth-child(1) { animation-delay: 0.05s; }
        tbody tr:nth-child(2) { animation-delay: 0.1s; }
        tbody tr:nth-child(3) { animation-delay: 0.15s; }
        tbody tr:nth-child(4) { animation-delay: 0.2s; }
        tbody tr:nth-child(5) { animation-delay: 0.25s; }
    </style>
</head>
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

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Matricule</th>
                        <th>Photo</th>
                        <th>Nom</th>
                        <th>Prénoms</th>
                        <th>Date de naissance</th>
                        <th>Date d'inscription</th>
                        <th>Nationnalité</th>
                        <th>Sexe</th>
                        <th>Adresse</th>
                        <th>Numéro de téléphone</th>
                        <th>Nom du premier parent/tuteur</th>
                        <th>Numéro du premier parent/tuteur</th>
                        <th>Nom du deuxième parent/tuteur</th>
                        <th>Numéro du deuxième parent/tuteur</th>
                        <th>Mode d'inscription</th>
                        <th>Etat</th>
                        <th>Année d'inscription</th>
                        <th>Formation</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($etudiant as $item)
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
                            <td>{{ \Carbon\Carbon::parse($item->date_inscription)->format('d/m/Y') }}</td>
                            <td>{{ $item->nationalité }}</td>
                            <td>{{ $item->sexe }}</td>
                            <td>{{ $item->adresse }}</td>
                            <td>{{ $item->num }}</td>
                            <td>{{ $item->parent1_nom }}</td>
                            <td>{{ $item->parent1_tel }}</td>
                            <td>{{ $item->parent2_nom }}</td>
                            <td>{{ $item->parent2_tel }}</td>
                            <td>{{ $item->mode_inscription }}</td>
                            <td>{{ $item->etat }}</td>
                            <td>{{ $item->année_académique }}</td>
                            <td>{{ $item->formation->désignation
                             ?? 'Non défini' }}</td>
                            <td class="actions">
                               
                                <a href="{{ route('etudiant.edit', $item->id) }}" class="btn btn-primary btn-sm" title="Modifier">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z"/>
                                    </svg>
                                </a>
                                <form action="{{ route('etudiant.destroy', $item->id) }}" method="POST" 
                                onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Supprimer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/>
                                            <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/>
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="empty-message">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#6c757d" viewBox="0 0 16 16" style="margin-bottom: 10px;">
                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                    <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/>
                                </svg>
                                <br>
                                Aucun étudiant enregistré
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

      
    </div>
             
</body>
</html>
@endsection