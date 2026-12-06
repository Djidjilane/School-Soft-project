<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relevé de Notes - Semestre {{ $filters['semestre'] }}</title>
    <style>
        @page { margin: 15px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; }
        
        .header { 
            text-align: center; 
            margin-bottom: 10px; 
            border-bottom: 2px solid #000;
            padding-bottom: 5px;
        }
        .header h1 { 
            font-size: 16px; 
            margin: 0; 
            font-weight: bold;
        }
        .header h2 { 
            font-size: 12px; 
            color: #666; 
            margin: 3px 0;
        }
        
        .filters {
            margin-bottom: 10px;
            padding: 5px;
            background: #f5f5f5;
            border-radius: 3px;
            font-size: 8px;
        }
        .filters span {
            margin-right: 10px;
        }
        
        /* Table principale */
        .main-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }
        .main-table th, .main-table td {
            border: 1px solid #ddd;
            padding: 3px 4px;
            text-align: center;
            vertical-align: middle;
        }
        .main-table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        
        /* En-têtes des UEs */
        .ue-column-header {
            background-color: #e8f4f8;
            font-weight: bold;
            font-size: 8px;
        }
        
        /* Colonne étudiant */
        .etudiant-column {
            background-color: #f9f9f9;
            min-width: 120px;
            text-align: left;
        }
        
        /* Colonnes résultats */
        .result-column {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        
        /* Styles pour les états */
        .valide { 
            color: #28a745; 
            font-weight: bold;
            background-color: rgba(40, 167, 69, 0.1);
        }
        .non-valide { 
            color: #dc3545; 
            background-color: rgba(220, 53, 69, 0.1);
        }
        
        /* Petites notes (moyennes ECUE) */
        .ecue-moyenne {
            font-size: 8px;
            padding: 1px 2px;
            margin: 1px;
            border-radius: 2px;
            display: inline-block;
            min-width: 25px;
        }
        
        /* Moyenne UE */
        .ue-moyenne {
            font-weight: bold;
            padding: 2px 4px;
            border-radius: 3px;
            display: inline-block;
            min-width: 35px;
        }
        
        /* Statistiques */
        .statistiques {
            margin-top: 10px;
            padding: 5px;
            background: #e9ecef;
            border-radius: 3px;
            font-size: 8px;
        }
        
        /* Signatures */
        .signatures {
            margin-top: 15px;
            width: 100%;
        }
        .signature-line {
            border-top: 1px solid #000;
            width: 150px;
            margin-top: 20px;
        }
        
        /* Utilitaires */
        .text-left { text-align: left; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .small { font-size: 7px; }
        .bg-success-light { background-color: rgba(40, 167, 69, 0.1); }
        .bg-danger-light { background-color: rgba(220, 53, 69, 0.1); }
        .bg-warning-light { background-color: rgba(255, 193, 7, 0.1); }
    </style>
</head>
<body>
    <div class="header">
        <h1>UNIVERSITÉ [Nom de l'Université]</h1>
        <h2>Relevé de Notes - Semestre {{ $filters['semestre'] }}</h2>
    </div>
    
    <div class="filters">
        <span><strong>Formation:</strong> {{ $filters['formation'] }}</span>
        <span><strong>Année académique:</strong> {{ $filters['annee'] }}</span>
        <span><strong>Semestre:</strong> {{ $filters['semestre'] }}</span>
        <span><strong>Date d'édition:</strong> {{ $filters['date_generation'] }}</span>
    </div>
    
    <table class="main-table">
        <thead>
            <tr>
                <!-- Colonne Étudiant -->
                <th rowspan="2" class="etudiant-column">Étudiant</th>
                
                <!-- Colonnes pour chaque UE -->
                @foreach($ues as $ue)
                    <th colspan="{{ count($ue->ecues) + 1 }}" class="ue-column-header">
                        {{ $ue->nom }}<br>
                        <span class="small">{{ $ue->crédits }} crédits</span>
                    </th>
                @endforeach
                
                <!-- Colonnes résultats -->
                <th rowspan="2" class="result-column">UE Validées</th>
                <th rowspan="2" class="result-column">Moyenne<br>Semestre</th>
            </tr>
            
            <!-- Sous-en-tête pour les ECUEs -->
            <tr>
                @foreach($ues as $ue)
                    <!-- Colonnes pour chaque ECUE de cette UE -->
                    @foreach($ue->ecues as $ecue)
                        <th class="small">
                            {{ $ecue->référence }}<br>
                            <span class="small">{{ $ecue->pivot->crédits_ecue ?? '1' }}cr</span>
                        </th>
                    @endforeach
                    <!-- Colonne moyenne UE -->
                    <th class="small">Moy UE</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($etudiants as $etudiant)
                <tr>
                    <!-- Colonne Étudiant -->
                    <td class="etudiant-column">
                        <strong>{{ $etudiant['nom'] }} {{ $etudiant['prenom'] }}</strong><br>
                        <span class="small">{{ $etudiant['matricule'] }}</span>
                    </td>
                    
                    <!-- Données pour chaque UE -->
                    @foreach($etudiant['ues'] as $ue)
                        <!-- Moyennes des ECUEs -->
                        @foreach($ue['ecues'] as $ecue)
                            <td class="{{ $ecue['moyenne'] !== null ? ($ecue['valide'] ? 'bg-success-light' : 'bg-danger-light') : '' }}">
                                @if($ecue['moyenne'] !== null)
                                    <span class="ecue-moyenne {{ $ecue['valide'] ? 'valide' : 'non-valide' }}">
                                        {{ number_format($ecue['moyenne'], 1) }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                        @endforeach
                        
                        <!-- Moyenne de l'UE -->
                        <td class="{{ $ue['moyenne'] !== null ? ($ue['valide'] ? 'bg-success-light' : 'bg-danger-light') : '' }}">
                            @if($ue['moyenne'] !== null)
                                <span class="ue-moyenne {{ $ue['valide'] ? 'valide' : 'non-valide' }}">
                                    {{ number_format($ue['moyenne'], 2) }}
                                </span>
                            @else
                                -
                            @endif
                        </td>
                    @endforeach
                    
                    <!-- Nombre d'UE validées -->
                    <td class="result-column text-center">
                        <strong>{{ $etudiant['ues_validees_count'] }}/{{ count($etudiant['ues']) }}</strong>
                    </td>
                    
                    <!-- Moyenne du semestre -->
                    <td class="result-column text-center">
                        @if($etudiant['moyenne_semestre'] !== null)
                            <span class="{{ $etudiant['moyenne_semestre'] >= 10 ? 'valide' : 'non-valide' }}">
                                <strong>{{ number_format($etudiant['moyenne_semestre'], 2) }}</strong>
                            </span>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    
    <!-- Légende -->
    <div class="statistiques">
        <strong>Légende:</strong>
        <span style="margin-left: 10px;">✅ UE validée (moyenne ≥ 10)</span>
        <span style="margin-left: 10px;">❌ UE non validée (moyenne < 10)</span>
        <span style="margin-left: 10px;">📊 Nombre affiché: UE validées / Total UE</span>
    </div>
    
    <!-- Statistiques générales -->
    <div class="statistiques">
        <h4>Statistiques du groupe</h4>
        <p>Nombre d'étudiants: {{ count($etudiants) }}</p>
        <p>Nombre d'UE: {{ $ues->count() }}</p>
        <p>Nombre total d'ECUEs: {{ $ues->sum(fn($ue) => $ue->ecues->count()) }}</p>
    </div>
    
    <div class="signatures">
        <table style="width: 100%; margin-top: 15px;">
            <tr>
                <td width="50%" class="text-center">
                    <div class="signature-line"></div>
                    <div>Le Responsable de Formation</div>
                </td>
                <td width="50%" class="text-center">
                    <div class="signature-line"></div>
                    <div>Le Chef du Département</div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>