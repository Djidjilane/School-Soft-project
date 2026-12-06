@extends('layouts.app')
@section('content')
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des UE</title>
    <style>
        /* Variables CSS */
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
            --modal-overlay: rgba(0, 0, 0, 0.5);
        }

        /* Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background-color: var(--background);
            color: var(--text);
            line-height: 1.6;
            padding: 20px;
        }

        /* Conteneur principal */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: var(--light);
            border-radius: 8px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
            padding: 25px;
        }

        /* En-tête */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border);
        }

        h2 {
            color: var(--dark);
            font-size: 24px;
            font-weight: 600;
            margin: 0;
        }

        /* Alertes */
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

        /* Tableau */
        .table-container {
            overflow-x: auto;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        thead {
            background-color: var(--table-header);
            color: var(--light);
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border: 1px solid var(--border);
        }

        th {
            font-weight: 500;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        tbody tr {
            transition: all 0.2s ease;
        }

        tbody tr:nth-child(even) {
            background-color: var(--table-row-even);
        }

        tbody tr:hover {
            background-color: var(--table-row-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
        }

        /* Boutons */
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
            width: 200px;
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

        .btn-info {
            background-color: var(--info);
            color: var(--light);
        }

        .btn-info:hover {
            background-color: var(--info-hover);
        }

        .btn-secondary {
            background-color: var(--secondary);
            color: var(--light);
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }

        /* Actions */
        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        /* Message vide */
        .empty-message {
            text-align: center;
            padding: 30px;
            color: var(--text-light);
            font-style: italic;
        }

        /* Formulaire inline */
        form {
            display: inline;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: var(--modal-overlay);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: var(--light);
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background-color: var(--table-header);
            color: var(--light);
        }

        .modal-header h3 {
            margin: 0;
            font-size: 18px;
        }

        .modal-close {
            background: none;
            border: none;
            color: var(--light);
            font-size: 24px;
            cursor: pointer;
            line-height: 1;
        }

        .modal-body {
            padding: 20px;
        }

        .modal-body p {
            margin-bottom: 0;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 15px 20px;
            background-color: var(--table-row-even);
            border-top: 1px solid var(--border);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .actions {
                flex-direction: column;
                gap: 5px;
            }
            
            .btn {
                width: 100%;
            }
            
            th, td {
                padding: 8px 10px;
                font-size: 14px;
            }
            
            .modal-content {
                width: 95%;
                margin: 20px;
            }
            
            .modal-actions {
                flex-direction: column;
            }
            
            .modal-actions .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Liste des UE</h2>
            <a href="{{ route('ue.create') }}" class="btn btn-success">Ajouter une UE</a>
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
                        <th>Crédits</th>
                        <th>Semestre</th>
                        <th>Type UE</th>
                        <th>Formation</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($ue as $item)
    <tr>
        <td>{{ $item->nom }}</td>
        <td>{{ $item->crédits }}</td>
        <td>{{ $item->semestre }}</td>
        <td>{{ $item->typeUE }}</td>
        <td>{{ $item->formation->désignation ?? 'Non défini' }}</td>
        <td >
        <div class="btn-group btn-sm">

            <a href="{{ route('ue.edit', $item->id) }}" class="btn btn-warning" title="Modifier">
            <i class="fas fa-edit"></i></a>


            <form action="{{ route('ue.destroy', $item->id) }}" 
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" 
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette UE ?')"
                                title="Supprimer">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
</div>
                                </div>
                            </div>

            <a href="{{ route('ue.ecues', $item->id) }}" class="btn btn-info ">Voir ECUE</a>
        </td>
    </tr>
    @empty
                    <tr>
                        <td colspan="5" class="empty-message">Aucune ue disponible.</td>
                    </tr>
@endforelse                 
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal de suppression --
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Confirmation de suppression</h3>
                <button type="button" class="modal-close" onclick="closeDeleteModal()">&times;</button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir supprimer l'UE <strong id="ueName"></strong> ?</p>
                <p class="text-muted" style="color: var(--text-light); font-size: 14px; margin-top: 10px;">
                    Cette action est irréversible.
                </p>
            </div>
            <div class="modal-actions">
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Confirmer la suppression</button>
                </form>
                <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">Annuler</button>
            </div>
        </div>
    </div>
    -->

    
</body>
</html>
@push('styles')
<link rel="stylesheet" href="{{ asset('css/formation_index.css') }}">
@endpush
@push('scripts')
<script src="{{ asset('js/formation_index.js') }}"></script>
@endpush
@endsection