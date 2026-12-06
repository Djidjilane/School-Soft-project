@extends('layouts.app')
@section('content')
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ECUE associées à l'UE : {{ $ue->nom }}</title>
    <style>
        /* Variables CSS modernes */
        :root {
            --secondary: #7f8fa6;
            --secondary-hover: #6c7b8f;
            --dark: #2f3640;
            --light: #f5f6fa;
            --white: #ffffff;
            --border: #dcdde1;
            --text: #2f3640;
            --text-light: #7f8fa6;
            --table-header: #353b48;
            --table-row-even: #f8f9fa;
            --table-row-hover: #e8f4fc;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            --primary: #4361ee;
            --primary-hover: #3a56d4;
            --success: #28a745;
            --success-hover: #218838;
            --danger: #dc3545;
            --danger-hover: #c82333;
            --secondary: #6c757d;
            --dark: #343a40;
            --light: #ffffff;
            --background: #f8f9fa;
            --border: #dee2e6;
            --alert-success: #d4edda;
            --alert-success-text: #155724;

        }

        /* Reset moderne */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        }

        body {
            background-color: var(--light);
            color: var(--text);
            line-height: 1.6;
            padding: 2rem;
        }

        /* Conteneur principal */
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: var(--white);
            border-radius: 12px;
            box-shadow: var(--shadow);
            padding: 2rem;
        }
        .alert {
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }

        .alert-success {
            background-color: var(--alert-success);
            color: var(--alert-success-text);
            border-left: 4px solid var(--success);
        }

        /* Titre */
        h2 {
            color: var(--dark);
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border);
        }

        /* Message vide */
        .empty-message {
            text-align: center;
            padding: 2rem;
            color: var(--text-light);
            font-style: italic;
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
        }

        /* Tableau */
        .table-container {
            overflow-x: auto;
            border-radius: 10px;
            margin: 2rem 0;
            box-shadow: var(--shadow);
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            min-width: 600px;
        }

        thead {
            background-color: var(--table-header);
            color: var(--white);
        }

        th, td {
            padding: 1rem 1.25rem;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        td {
            vertical-align: middle;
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

        /* Badge pour heures */
        .hour-badge {
            display: inline-block;
            padding: 0.4rem 0.8rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            background-color: #e8f4ff;
            color: var(--primary);
            border: 1px solid rgba(74, 107, 255, 0.2);
        }

        /* Bouton 
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.7rem 1.4rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            border: none;
            gap: 0.5rem;
            background-color: var(--secondary);
            color: var(--white);
        }

        .btn:hover {
            background-color: var(--secondary-hover);
            transform: translateY(-2px);
        }
*/
        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }
            
            .container {
                padding: 1.5rem;
            }
            
            h2 {
                font-size: 1.5rem;
            }
            
            th, td {
                padding: 0.8rem 1rem;
            }
        }

        @media (max-width: 576px) {
            .container {
                padding: 1rem;
                border-radius: 8px;
            }
            
            h2 {
                font-size: 1.3rem;
            }
            
            .empty-message {
                padding: 1.5rem;
                font-size: 1rem;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }

        .btn {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 500;
            font-size: 14px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            border: none;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 13px;
        }

        .btn-success {
            background-color: var(--success);
            color: var(--light);
        }

        .btn-success:hover {
            background-color: var(--success-hover);
            transform: translateY(-2px);
        }

        .btn-primary {
            background-color: var(--primary);
            color: var(--light);
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
        }

        .btn-danger {
            background-color: var(--danger);
            color: var(--light);
        }

        .btn-danger:hover {
            background-color: var(--danger-hover);
        }

        /* Actions */
        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

    </style>
</head>
<body>
    <div class="container">
        <h2>ECUE associées à l'UE : {{ $ue->nom }}</h2>
        <a href="{{ route('ue_ecue.associe', ['id'=>$ue->id]) }}" class="btn btn-success">Ajouter une ecue</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if($ue->ecues->isEmpty())
            <p class="empty-message">Aucune ECUE associée à cette UE.</p>
        @else
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nom ECUE</th>
                            <th>Heures cours</th>
                            <th>Heures TD</th>
                            <th>Heures TPE</th>
                            <th>Crédits affectés</th>

                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ue->ecues as $ecue)
                            <tr>
                                <td><strong>{{ $ecue->nom }}</strong></td>
                                <td><span class="hour-badge">{{ $ecue->pivot->nbrHcours }}h</span></td>
                                <td><span class="hour-badge">{{ $ecue->pivot->nbrHTD }}h</span></td>
                                <td><span class="hour-badge">{{ $ecue->pivot->nbrHTPE }}h</span></td>
                                <td><span class="hour-badge">{{ $ecue->pivot->crédits_ecue }}</span></td>

                                <td class="actions">
                                <a href="{{ route('ue_ecue.edit', $ecue->id) }}" class="btn btn-primary btn-sm">Modifier</a>
                                

                            <!-- Bouton qui ouvre le modal -->
                            <button type="button" class="btn btn-danger btn-sm" onclick="openModal({{ $ecue->id }})">
                                Supprimer
                            </button>

                            <!-- Modal -->
                            <div id="modal-{{ $ecue->id }}" class="modal">
                                <div class="modal-content">
                                    <h3>Confirmation</h3>
                                    <p>Êtes-vous sûr de vouloir supprimer l'ue <strong>{{ $ecue->nom }}</strong> ?</p>

                                    <div class="modal-actions">
                                        <form action="{{ route('ue_ecue.destroy', $ecue->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Confirmer</button>
                                        </form>
                                        <button type="button" class="btn btn-secondary" onclick="closeModal({{ $ecue->id }})">Annuler</button>
                                    </div>
                                </div>
                            </div>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <a href="{{ route('ue.index') }}" class="btn">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            Retour à la liste
        </a>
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