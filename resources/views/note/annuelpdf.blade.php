<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relevé Annuel - {{ $filters['formation'] }}</title>
    <style>
        @page { margin: 10px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 7px; }
        
        .header { 
            text-align: center; 
            margin-bottom: 8px; 
            border-bottom: 1px solid #000;
            padding-bottom: 4px;
        }
        .header h1 { 
            font-size: 12px; 
            margin: 0; 
            font-weight: bold;
        }
        .header h2 { 
            font-size: 10px; 
            color: #666; 
            margin: 2px 0;
        }
        
        .filters {
            margin-bottom: 6px;
            padding: 4px;
            background: #f5f5f5;
            border-radius: 2px;
            font-size: 6px;
        }
        .filters span {
            margin-right: 6px;
        }
        
        /* Table principale */
        .main-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4px;
        }
        .main-table th, .main-table td {
            border: 1px solid #ddd;
            padding: 1px 2px;
            text-align: center;
            vertical-align: middle;
        }
        .main-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            font-size: 6px;
        }
        
        /* En-têtes */
        .semestre-header {
            background-color:rgb(239, 241, 243);
            color: black;
            font-weight: bold;
        }
        
        .annuel-header {
            background-color:rgb(242, 245, 243);
            color: black;
            font-weight: bold;
        }
        
        /* Colonne étudiant */
        .etudiant-column {
            background-color: #f9f9f9;
            min-width: 80px;
            text-align: left;
            position: sticky;
            left: 0;
            z-index: 10;
        }
        
        /* Cellules ECUE */
        .ecue-cell {
            font-size: 6px;
            min-width: 20px;
            max-width: 20px;
            overflow: hidden;
        }
        
        .ue-moyenne-cell {
            background-color: #e8f4f8;
            font-weight: bold;
            min-width: 25px;
            max-width: 25px;
        }
        
        /* Colonnes résultats */
        .result-column {
            background-color: #f8f9fa;
            font-weight: bold;
            min-width: 30px;
            max-width: 30px;
        }
        
        /* Styles pour les états */
        .valide { 
            color:rgb(14, 14, 14); 
            font-weight: bold;
        }
        .non-valide { 
            color:rgb(8, 8, 8); 
        }
        
        .bg-success-light { background-color: #f8f9f8; }
        .bg-danger-light { background-color: rgba(255, 254, 254, 0.84); }
        .bg-warning-light { background-color: #f6f6f4; }
        
        /* Statistiques */
        .statistiques {
            margin-top: 8px;
            padding: 4px;
            background: #e9ecef;
            border-radius: 2px;
            font-size: 6px;
        }
        
        /* Signatures */
        .signatures {
            margin-top: 10px;
            width: 100%;
        }
        .signature-line {
            border-top: 1px solid #000;
            width: 120px;
            margin-top: 15px;
        }
        
        /* Utilitaires */
        .text-left { text-align: left; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .small { font-size: 5px; }
        .nowrap { white-space: nowrap; }
        .rotate-text {
            transform: rotate(-90deg);
            transform-origin: center;
            white-space: nowrap;
            display: inline-block;
            width: 20px;
            height: 80px;
            line-height: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>UNIVERSITÉ: [Haute Ecole Du Numérique et des Sciences Des Affaires]</h1>
        <h2>Relevé Annuel de Notes - {{ $filters['formation'] }}</h2>
    </div>
    
    <div class="filters">
        <span><strong>Année académique:</strong> {{ $filters['annee'] }}</span>
        <span><strong>Formation:</strong> {{ $filters['formation'] }}</span>
        <span><strong>Date d'édition:</strong> {{ $filters['date_generation'] }}</span>
        <span><strong>Semestres:</strong> {{ implode(', ', $semestres) }}</span>
    </div>
    
    <table class="main-table">
        <thead>
            <tr>
                <!-- Colonne Étudiant -->
                <th rowspan="3" class="etudiant-column">Étudiant</th>
                
                <!-- En-têtes des semestres -->
                @foreach($semestres as $semestre)
                    @php
                        $ues = $ues_par_semestre[$semestre] ?? collect();
                        $colonnes = $colonnes_par_semestre[$semestre] ?? 0;
                    @endphp
                    @if($ues->isNotEmpty())
                    <th colspan="{{ $colonnes + 3 }}" class="semestre-header">
                        SEMESTRE {{ $semestre }}
                    </th>
                    @endif
                @endforeach
                
                <!-- Bilan Annuel -->
                <th colspan="6" class="annuel-header">BILAN ANNUEL</th>
            </tr>
            
            <!-- Sous-en-tête UEs pour chaque semestre -->
            <tr>
                @foreach($semestres as $semestre)
                    @php
                        $ues = $ues_par_semestre[$semestre] ?? collect();
                    @endphp
                    @foreach($ues as $ue)
                        <th colspan="{{ count($ue->ecues) + 1 }}" class="text-center">
                            <span class="nowrap">{{ $ue->nom }}</span><br>
                            <span class="small">{{ $ue->crédits }}cr</span>
                        </th>
                    @endforeach
                    @if($ues->isNotEmpty())
                        <th rowspan="2" class="result-column">UE Valid.</th>
                        <th rowspan="2" class="result-column">Crédits</th>
                        <th rowspan="2" class="result-column">Moyenne</th>
                    @endif
                @endforeach
                
                <!-- En-têtes Bilan Annuel -->
                <th rowspan="2" class="result-column">UE Valid.</th>
                <th rowspan="2" class="result-column">Crédits</th>
                <th rowspan="2" class="result-column">Moyenne</th>
                <th rowspan="2" class="result-column">Taux</th>
                <th rowspan="2" class="result-column">Statut</th>
            </tr>
            
            <!-- Sous-en-tête ECUEs pour chaque semestre -->
            <tr>
                @foreach($semestres as $semestre)
                    @php
                        $ues = $ues_par_semestre[$semestre] ?? collect();
                    @endphp
                    @foreach($ues as $ue)
                        @foreach($ue->ecues as $ecue)
                            <th class="small">
                                <span class="rotate-text">
                                    {{ $ecue->référence }} ({{ $ecue->pivot->crédits_ecue ?? '1' }}cr)
                                </span>
                            </th>
                        @endforeach
                        <th class="ue-moyenne-cell small">Moy UE</th>
                    @endforeach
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
                    
                    <!-- Données pour chaque semestre -->
                    @foreach($semestres as $semestre)
                        @php
                            $donneesSemestre = $etudiant['semestres'][$semestre] ?? null;
                            $ues = $ues_par_semestre[$semestre] ?? collect();
                        @endphp
                        
                        @if($donneesSemestre)
                            <!-- Notes des ECUEs -->
                            @foreach($donneesSemestre['ues'] as $ue)
                                @foreach($ue['ecues'] as $ecue)
                                    <td class="ecue-cell {{ $ecue['moyenne'] !== null ? ($ecue['valide'] ? 'bg-success-light' : 'bg-danger-light') : '' }}">
                                        @if($ecue['moyenne'] !== null)
                                            {{ number_format($ecue['moyenne'], 1) }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endforeach
                                
                                <!-- Moyenne UE -->
                                <td class="ue-moyenne-cell {{ $ue['moyenne'] !== null ? ($ue['valide'] ? 'bg-success-light' : 'bg-danger-light') : '' }}">
                                    @if($ue['moyenne'] !== null)
                                        {{ number_format($ue['moyenne'], 1) }}
                                    @else
                                        -
                                    @endif
                                </td>
                            @endforeach
                            
                            <!-- Résultats du semestre -->
                            <td class="result-column text-center">
                                <strong>{{ $donneesSemestre['ues_validees'] }}/{{ $donneesSemestre['total_ues'] }}</strong>
                            </td>
                            <td class="result-column text-center">
                                {{ $donneesSemestre['total_credits'] }}
                            </td>
                            <td class="result-column text-center">
                                @if($donneesSemestre['moyenne_semestre'] !== null)
                                    <span class="{{ $donneesSemestre['moyenne_semestre'] >= 10 ? 'valide' : 'non-valide' }}">
                                        {{ number_format($donneesSemestre['moyenne_semestre'], 2) }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                        @else
                            <!-- Si pas de données pour ce semestre, afficher des cellules vides -->
                            @php
                                $ues = $ues_par_semestre[$semestre] ?? collect();
                            @endphp
                            @if($ues->isNotEmpty())
                                @foreach($ues as $ue)
                                    @foreach($ue->ecues as $ecue)
                                        <td class="ecue-cell">-</td>
                                    @endforeach
                                    <td class="ue-moyenne-cell">-</td>
                                @endforeach
                                <td class="result-column">-</td>
                                <td class="result-column">-</td>
                                <td class="result-column">-</td>
                            @endif
                        @endif
                    @endforeach
                    
                    <!-- Bilan Annuel -->
                    <td class="result-column text-center">
                        <strong>{{ $etudiant['bilan_annuel']['total_ues_validees'] }}/{{ $etudiant['bilan_annuel']['total_ues'] }}</strong>
                    </td>
                    <td class="result-column text-center">
                        {{ $etudiant['bilan_annuel']['total_credits_obtenus'] }}/{{ $etudiant['bilan_annuel']['total_credits_possibles'] }}
                    </td>
                    <td class="result-column text-center">
                        @if($etudiant['bilan_annuel']['moyenne_annuelle'] !== null)
                            <span class="{{ $etudiant['bilan_annuel']['moyenne_annuelle'] >= 10 ? 'valide' : 'non-valide' }}">
                                {{ number_format($etudiant['bilan_annuel']['moyenne_annuelle'], 2) }}
                            </span>
                        @else
                            -
                        @endif
                    </td>
                    <td class="result-column text-center">
                        {{ number_format($etudiant['bilan_annuel']['taux_reussite'], 1) }}%
                    </td>
                    <td class="result-column text-center">
                        <span class="{{ $etudiant['bilan_annuel']['statut_annuel']['statut'] === 'admis' ? 'valide' : 'non-valide' }}">
                            {{ $etudiant['bilan_annuel']['statut_annuel']['message'] }}
                        </span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    
    <!-- Statistiques -->
    <div class="statistiques">
        <h4>Statistiques Générales</h4>
        <p>Nombre d'étudiants: {{ $statistiques['nombre_etudiants'] }}</p>
        <p>Nombre d'admins: {{ $statistiques['nombre_admis'] }} ({{ $statistiques['taux_admission'] }}%)</p>
        <p>Nombre de non-admis: {{ $statistiques['nombre_non_admis'] }}</p>
        <p>Moyenne générale: {{ $statistiques['moyenne_generale'] }}/20</p>
        <p>Semestres: {{ implode(', ', $semestres) }}</p>
    </div>
    
    <div class="signatures">
        <table style="width: 100%; margin-top: 10px;">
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