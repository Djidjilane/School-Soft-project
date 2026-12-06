<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Export des Notes</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .filters {
            margin-bottom: 15px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
            text-align: center;
        }
        .filters span {
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background-color: #2c3e50;
            color: white;
            padding: 8px;
            text-align: center;
            border: 1px solid #ddd;
        }
        td {
            padding: 8px;
            border: 1px solid #ddd;
            text-align: center;
        }
        .badge-success {
            background-color:white;
            color: black;
            padding: 3px 6px;
            border-radius: 3px;
            font-size: 10px;
        }
        .badge-danger {
            background-color:rgba(89, 87, 88, 0.96);
            color: black;
            padding: 3px 6px;
            border-radius: 3px;
            font-size: 10px;
        }
        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
<div class="header">
    @if($filters['formation'] || $filters['annee'] || $filters['ecue'])
    <div class="filters">

    @if($filters['annee'])
          <strong> Année académique : {{ $filters['annee'] }}<br>
        @endif
        <h2>Fiche des Notes  </h2>
        <p>Export généré le : {{ date('d/m/Y à H:i') }}</p>
    </div>
    
       <!-- <strong>Filtres appliqués :</strong><br> -->
        
        @if($filters['formation'])
        Filière :{{ $filters['formation'] }}
        @endif
        @if($filters['ecue'])
            ECUE : {{ $filters['ecue'] }}
        @endif
    </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Note CC1</th>
                <th>Note CC2</th>
                <th>Examen Terminal</th>
                <th>Moyenne</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($notes as $item)
                <tr>
                    <td>{{ $item->inscription->etudiant->nom?? '-' }}</td>
                    <td>{{ $item->inscription->etudiant->prénom ?? '-' }}</td>
                    <td>{{ $item->note1_controle_continu ?? '-' }}</td>
                    <td>{{ $item->note2_controle_continu ?? '-' }}</td>
                    <td>{{ $item->note_examen_terminal ?? '-' }}</td>
                    <td>
                    {{ $item->moyenne?? '-' }}
                          
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Aucune note enregistrée</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total : {{ $notes->count() }} note(s)
    </div>
</body>
</html>