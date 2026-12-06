@extends('layouts.app')
@section('content')
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ECUE associées à l'UE : {{ $formation->nom }}</title>
    <style>
        /* Reset et variables */
        :root {
            --primary: #3498db;
            --primary-dark: #2980b9;
            --success: #2ecc71;
            --success-dark: #27ae60;
            --danger: #e74c3c;
            --danger-dark: #c0392b;
            --light: #ffffff;
            --dark: #2c3e50;
            --border: #ecf0f1;
            --text: #333333;
            --text-light: #7f8c8d;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f9f9f9;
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
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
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
        }
        
        /* Alertes */
        .alert {
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            border-left: 4px solid transparent;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-left-color: var(--success);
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
            background-color: var(--dark);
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
            background-color: #f8f9fa;
        }
        
        tbody tr:hover {
            background-color: #f1f5f9;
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
            font-size: 13px;
        }
        
        .btn-success {
            background-color: var(--success);
            color: var(--light);
        }
        
        .btn-success:hover {
            background-color: var(--success-dark);
            transform: translateY(-2px);
        }
        
        .btn-primary {
            background-color: var(--primary);
            color: var(--light);
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
        }
        
        .btn-danger {
            background-color: var(--danger);
            color: var(--light);
        }
        
        .btn-danger:hover {
            background-color: var(--danger-dark);
        }
        
        /* Actions */
        .actions {
            display: flex;
            gap: 10px;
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
        
        /* Responsive */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .actions {
                flex-direction: column;
                gap: 8px;
            }
            
            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>UE associées à la formation : {{ $formation->nom }}</h2>
      </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if($formation->étudiant->isEmpty())
            <p class="empty-message">Aucun étudiant n'est inscrit à cette formation.</p>
        @else
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Matricule de l' étudiant</th>

                            <th>Nom de l' étudiant</th>
                            <th>Prénom(s)</th>
                            <th>Date de naissance</th>
                            <th>Date d'inscription</th>
                            <th>Nationnalité</th>
                            <th>Sexe</th>
                            <th>Adresse</th>
                            <th>Numéro de téléphone</th>
                            <th>Action</th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($formation->étudiant as $item)
                            <tr>
                                 <td>{{ $item->matricule }}</td>
                                 <td><strong>{{ $item->nom }}</strong></td>
                                 <td><strong>{{ $item->prénom }}</strong></td>
                                 <td>{{ \Carbon\Carbon::parse($item->date_de_naissance)->format('d/m/Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->date_inscription)->format('d/m/Y') }}</td>
                                <td>{{ $item->nationalité }}</td>
                                <td>{{ $item->sexe }}</td>
                                <td>{{ $item->adresse }}</td>
                                <td>{{ $item->num }}</td>
                                <!-- <td class="actions">
                                <a href="{{ route('ue_ecue.edit', $item->id) }}" class="btn btn-primary btn-sm">Modifier</a>
                                <form action="{{ route('ue_ecue.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Supprimer cette UE ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                </form> -->
                                

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <a href="{{ route('formation.index') }}" class="btn">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            Retour à la liste
        </a>
    </div>
</body>
</html>
@endsection