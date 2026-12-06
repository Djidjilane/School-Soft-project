@extends('layouts.app')

@section('title', 'Relevé de Notes - ' . $etudiant->nom)

@section('content')
<div class="container">
    <!-- En-tête style académique -->
    <div class="academic-header printable">
        <div class="header-title">
            <h1>RELEVÉ DE NOTES {{ $semestre ? 'DU SEMESTRE ' . $semestre : 'ACADÉMIQUE' }}</h1>
            <div class="academic-year">Année Académique : {{ $annee_academique }}</div>
        </div>
        
        <!-- Photo à droite -->
        <div style="float: right; margin-top: -100px;">
            @if ($etudiant->photo)
                <img src="{{ asset('storage/' . $etudiant->photo) }}" 
                     alt="Photo de {{ $etudiant->nom }}" 
                     class="student-photo">
            @else
                <div style="width: 120px; height: 150px; background-color: #eee; border: 1px solid #ddd; display: flex; align-items: center; justify-content: center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" fill="#999" viewBox="0 0 16 16">
                        <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                        <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>
                    </svg>
                </div>
            @endif
        </div>
        
        <div class="student-info">
            <div class="info-grid">
                <div class="info-column">
                    <div class="info-item">
                        <span class="label">Matricule :</span>
                        <span class="value matricule">{{ $etudiant->matricule }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Nom :</span>
                        <span class="value">{{ strtoupper($etudiant->nom) }}</span>
                    </div>
                </div>
                <div class="info-column">
                    <div class="info-item">
                        <span class="label">Prénoms :</span>
                        <span class="value">{{ $etudiant->prénom }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Sexe :</span>
                        <span class="value">{{ $etudiant->sexe ?? 'Non spécifié' }}</span>
                    </div>
                </div>
            </div>

            <div class="info-grid">
                <div class="info-column">
                    
                    <div class="info-item">
                        <span class="label">Date de naissance :</span>
                        <span class="value">
                            @if($etudiant->date_de_naissance)
                                {{ \Carbon\Carbon::parse($etudiant->date_de_naissance)->format('d/m/Y') }}
                            @else
                                Non renseignée
                            @endif
                        </span>
                    </div>
                </div>
                <div class="info-column">
                <div class="info-item">
                        <span class="label">Cycle :</span>
                        <span class="value">{{ $formation->cycle ?? 'Non spécifié' }}</span>
                    </div> 
                </div>
            </div>

            <div class="info-grid">
                
                <div class="info-column">
                    <div class="info-item">
                        <span class="label">Filière :</span>
                        <span class="value">{{ $formation->désignation ?? $formation->nom ?? 'Non spécifiée' }}</span>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau des notes -->
    @if($ues && count($ues) > 0)
    <div class="grades-table printable">
        <table class="academic-table">
            <thead>
                <tr>
                    <th width="8%">Code</th>
                    <th>Unités d'Enseignement / Éléments Constitutifs</th>
                    <th width="6%">Crédits</th>

                    <th width="8%">Note/20</th>
                    <th width="10%">Statut</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $uesCollection = collect($ues);
                    $uesParSemestre = $uesCollection->groupBy('semestre');
                @endphp

                @foreach($uesParSemestre as $semestre => $uesSemestre)
                    @foreach($uesSemestre as $ue)
                    <!-- Ligne UE -->
                    <tr class="ue-header">
                        <td class="code-cell">
                            <strong>UE{{ $ue['id'] }}</strong>
                        </td>
                        <td  class="ue-info">
                            <div class="ue-main">
                                <strong>{{ $ue['nom'] }}</strong>
                                <span class="ue-type">{{ $ue['type_ue'] ?? 'UE Fondamentale' }}</span>
                            </div>
                            <div class="ue-details">
                                Crédits : {{ $ue['credits'] }}
                                @if(isset($ue['coefficient']))
                                | Coefficient : {{ $ue['coefficient'] }}
                                @endif
                            </div>
                        </td>
                        <td class="credits-cell">
                            <strong>{{ $ue['credits'] }}</strong>
                        </td>
                        <td class="moyenne-cell">
                            @if(isset($ue['moyenne_ue']) && $ue['moyenne_ue'] !== null)
                                <strong class="{{ $ue['moyenne_ue'] >= 10 ? 'success' : 'danger' }}">
                                    {{ number_format($ue['moyenne_ue'], 2) }}
                                </strong>
                            @else
                                <span class="na">-</span>
                            @endif
                        </td>
                       
                        <td class="status-cell">
                            @if(isset($ue['moyenne_ue']) && $ue['moyenne_ue'] !== null)
                                <span class="status {{ $ue['est_validee'] ? 'valid' : 'invalid' }}">
                                    {{ $ue['est_validee'] ? 'Validée' : 'Non validée' }}
                                </span>
                            @else
                                <span class="status pending">En attente</span>
                            @endif
                        </td>
                    </tr>
                    
                    <!-- Lignes ECUE -->
                    @foreach($ue['ecues'] as $ecue)
                    <tr class="ecue-row">
                        <td class="code-cell">
                            <span class="ecue-code">{{ $ecue['reference'] ?? 'EC' . $loop->parent->loop->iteration . $loop->iteration }}</span>
                        </td>
                        <td class="ecue-name">
                            {{ $ecue['nom'] }}
                            @if(isset($ecue['coefficient']))
                            <span class="coeff">(Coeff: {{ $ecue['coefficient'] }})</span>
                            @endif
                        </td>
                       
                       
                        <td class="credits-cell">
                            {{ $ecue['credits'] ?? 1 }}
                        </td>
                      
                        <td class="moyenne-cell">
                            @if(isset($ecue['moyenne']) && $ecue['moyenne'] !== null)
                                <strong class="{{ $ecue['moyenne'] >= 10 ? 'success' : 'danger' }}">
                                    {{ number_format($ecue['moyenne'], 2) }}
                                </strong>
                            @else
                                <span class="na">-</span>
                            @endif
                        </td>
                        
                        <td class="status-cell">
                            @if(isset($ecue['moyenne']) && $ecue['moyenne'] !== null)
                                <span class="status {{ $ecue['moyenne'] >= 10 ? 'valid' : 'invalid' }}">
                                    {{ $ecue['moyenne'] >= 10 ? 'Validé' : 'Non validé' }}
                                </span>
                            @else
                                <span class="status pending">En cours</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                    
                    <!-- Séparateur entre les UE -->
                    @if(!$loop->last)
                    <tr class="separator">
                        <td colspan="9"></td>
                    </tr>
                    @endif
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Bilan académique -->
    <div class="academic-summary printable">
        <div class="summary-header">
            <h3>BILAN {{ $semestre ? 'DU SEMESTRE ' . $semestre : 'ACADÉMIQUE' }}</h3>
        </div>
        <div class="summary-grid">
            <div class="summary-item">
                <div class="summary-value">{{ $bilan['nombre_ue_validees'] }}/{{ $bilan['total_ue'] }}</div>
                <div class="summary-label">UE Validées</div>
            </div>
            <div class="summary-item">
                <div class="summary-value">{{ $bilan['credits_obtenus'] }}/{{ $bilan['total_credits'] }}</div>
                <div class="summary-label">Crédits Obtenus</div>
            </div>
            <div class="summary-item">
                <div class="summary-value {{ $bilan['moyenne_generale'] !== null ? ($bilan['moyenne_generale'] >= 10 ? 'success' : 'danger') : '' }}">
                    @if($bilan['moyenne_generale'] !== null)
                        {{ number_format($bilan['moyenne_generale'], 2) }}/20
                    @else
                        N/A
                    @endif
                </div>
                <div class="summary-label">Moyenne Générale</div>
            </div>
            <div class="summary-item">
                <div class="summary-value">{{ $bilan['taux_reussite'] ?? 0 }}%</div>
                <div class="summary-label">Taux de Réussite</div>
            </div>
        </div>

        @if($bilan['moyenne_generale'] !== null)
        <div class="academic-mention">
            <strong>Mention :</strong>
            <span class="mention {{ $bilan['moyenne_generale'] >= 16 ? 'excellent' : ($bilan['moyenne_generale'] >= 14 ? 'very-good' : ($bilan['moyenne_generale'] >= 12 ? 'good' : '')) }}">
                @if($bilan['moyenne_generale'] >= 16)
                    Très Bien
                @elseif($bilan['moyenne_generale'] >= 14)
                    Bien
                @elseif($bilan['moyenne_generale'] >= 12)
                    Assez Bien
                @elseif($bilan['moyenne_generale'] >= 10)
                    Passable
                @else
                    Non Admis
                @endif
            </span>
        </div>
        @endif
    </div>
    @else
    <div class="no-grades printable">
        <div class="no-grades-icon">📚</div>
        <h3>Aucune note disponible</h3>
        <p>Aucune note n'a été enregistrée pour ce semestre.</p>
    </div>
    @endif

    <!-- Actions -->
     <!-- Actions -->
<div class="actions ">
    <div class="btn-group">
        <button onclick="window.print()" class="print-btn">
            🖨️ Imprimer
        </button>

        <a href="{{ route('etudiant.releve.pdf', ['idEtudiant' => $etudiant->id]) 
           . '?semestre=' . request('semestre') 
           . '&annee_academique=' . $annee_academique }}" 
   class="print-btn">
    ⬇️ Télécharger PDF
</a>



        <a href="{{ url()->previous() }}" class="back-btn">
            ← Retour
        </a>
    </div>

    @if(isset($etudiant) && !request()->has('semestre'))
    <div class="semester-filters">
        <a href="{{ request()->fullUrlWithQuery(['semestre' => 1]) }}" class="filter-btn">
            Semestre 1
        </a>
        <a href="{{ request()->fullUrlWithQuery(['semestre' => 2]) }}" class="filter-btn">
            Semestre 2
        </a>
    </div>
    @endif
</div>

</div>
@endsection

@push('styles')
<style>
/* Reset et base */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    font-family: 'Times New Roman', serif;
    background: white;
}

/* En-tête académique */
.academic-header {
    background: white;
    border: 2px solid #000;
    padding: 20px;
    margin-bottom: 30px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    position: relative;
    overflow: hidden;
}

.header-title {
    text-align: center;
    margin-bottom: 20px;
    border-bottom: 3px double #000;
    padding-bottom: 15px;
}

.header-title h1 {
    font-size: 22px;
    font-weight: bold;
    margin: 0 0 8px 0;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #2c3e50;
}

.academic-year {
    font-size: 15px;
    font-weight: bold;
    font-style: italic;
    color: #34495e;
}

.student-photo {
    width: 120px;
    height: 150px;
    object-fit: cover;
    border: 1px solid #ddd;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

/* Grille d'informations */
.info-grid {
    display: flex;
    gap: 30px;
    margin-bottom: 15px;
    flex-wrap: wrap;
}

.info-column {
    flex: -1;
    min-width: 10px;
}

.info-item {
    display: flex;
    margin-bottom: 6px;
    align-items:flex;
}

.label {
    font-weight: bold;
    min-width: 0px;
    color: #2c3e50;
}

.value {

    color: #34495e;
}

.matricule {
    font-weight: bold;
    font-family: monospace;
    font-size: 13px;
    color: #2980b9;
}

/* Tableau des notes */
.grades-table {
    margin-bottom: 30px;
    border: 1px solid #000;
    overflow-x: auto;
}

.academic-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
}

.academic-table th {
    background: #2c3e50;
    color: white;
    padding: 10px 6px;
    text-align: center;
    font-weight: bold;
    border: 1px solid #000;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.academic-table td {
    padding: 6px;
    border: 1px solid #ddd;
    vertical-align: middle;
    text-align: center;
}

/* Lignes UE */
.ue-header {
    background: #f8f9fa;
    border-left: 4px solid #2c3e50;
}

.ue-header td {
    border-bottom: 2px solid #000;
    border-top: 2px solid #000;
}

.ue-info {
    text-align: left !important;
    padding-left: 10px !important;
}

.ue-main {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 3px;
}

.ue-main strong {
    font-size: 12px;
}

.ue-type {
    background:rgb(235, 240, 245);
    color: black;
    padding: 2px 6px;
    border-radius: 3px;
    font-size: 9px;
    font-weight: bold;
    white-space: nowrap;
}

.ue-details {
    font-size: 10px;
    color: #666;
}

/* Lignes ECUE */
.ecue-row:hover {
    background: #fafafa;
}

.ecue-name {
    text-align: left !important;
    padding-left: 20px !important;
}

.ecue-code {
    font-family: monospace;
    font-size: 10px;
    color: #666;
}

.coeff {
    font-size: 9px;
    color: #888;
    margin-left: 5px;
}

/* Cellules spécifiques */
.code-cell {
    font-weight: bold;
}

.note-cell, .moyenne-cell, .credits-cell, .status-cell {
    font-size: 11px;
}

/* Styles pour les notes et statuts */
.note-good {
    color:rgb(25, 27, 26);
    font-weight: bold;
}

.note-poor {
    color:rgb(11, 11, 10);
    font-weight: bold;
}

.note-rattrapage {
    color: #f39c12;
    font-weight: bold;
}

.success {
    color: #27ae60;
}

.danger {
    color: #e74c3c;
}

.na {
    color: #95a5a6;
    font-style: italic;
}

.status {
    padding: 3px 6px;
    border-radius: 3px;
    font-size: 9px;
    font-weight: bold;
    text-transform: uppercase;
    display: inline-block;
    min-width: 70px;
}

.status.valid {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.status.invalid {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.status.pending {
    background: #fff3cd;
    color: #856404;
    border: 1px solid #ffeaa7;
}

/* Séparateur */
.separator td {
    border-bottom: 1px solid #ddd;
    height: 5px;
    background: #f8f9fa;
}

/* Bilan académique */
.academic-summary {
    border: 2px solid #000;
    padding: 0;
    margin-bottom: 30px;
}

.summary-header {
    background: #2c3e50;
    color: white;
    padding: 12px 20px;
    border-bottom: 2px solid #000;
}

.summary-header h3 {
    margin: 0;
    font-size: 15px;
    text-align: center;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.summary-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0;
    padding: 15px;
}

.summary-item {
    text-align: center;
    padding: 12px;
    border-right: 1px solid #ddd;
}

.summary-item:last-child {
    border-right: none;
}

.summary-value {
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 5px;
    color: #2c3e50;
    min-height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.summary-label {
    font-size: 11px;
    color: #666;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.academic-mention {
    background: #f8f9fa;
    padding: 12px 20px;
    border-top: 1px solid #ddd;
    text-align: center;
    font-size: 13px;
}

.mention {
    margin-left: 10px;
    font-weight: bold;
    font-size: 14px;
}

.mention.excellent { color: #27ae60; }
.mention.very-good { color: #2980b9; }
.mention.good { color: #f39c12; }

/* État vide */
.no-grades {
    text-align: center;
    padding: 40px 20px;
    border: 2px solid #ddd;
    margin-bottom: 30px;
    background: #f9f9f9;
}

.no-grades-icon {
    font-size: 40px;
    margin-bottom: 15px;
}

.no-grades h3 {
    color: #666;
    margin-bottom: 10px;
}

.no-grades p {
    color: #888;
}

/* Actions */
.actions {
    text-align: center;
    padding: 20px;
    border-top: 1px solid #ddd;
    margin-top: 30px;
}

.print-btn, .back-btn, .filter-btn {
    display: inline-flex;
    align-items: center;
    padding: 8px 16px;
    margin: 0 5px;
    border: 1px solid #2c3e50;
    background: white;
    color: #2c3e50;
    text-decoration: none;
    font-family: inherit;
    font-size: 13px;
    cursor: pointer;
    border-radius: 3px;
    transition: all 0.3s ease;
}

.print-btn:hover, .back-btn:hover, .filter-btn:hover {
    background: #2c3e50;
    color: white;
}

.btn-icon {
    margin-right: 6px;
}

.semester-filters {
    margin-top: 15px;
}

.filter-btn {
    background: #e8f4f8;
    margin: 0 3px;
}

/* Impression */
@media print {
    .no-print {
        display: none !important;
    }
    
    .container {
        padding: 0;
        margin: 0;
        max-width: none;
    }
    
    .academic-header,
    .grades-table,
    .academic-summary {
        border: 2px solid #000 !important;
        box-shadow: none !important;
        margin-bottom: 15px !important;
        page-break-inside: avoid;
    }
    
    .academic-table {
        font-size: 10px;
    }
    
    .actions {
        display: none;
    }
    
    .student-photo {
        width: 100px;
        height: 125px;
    }
}

/* Responsive */
@media (max-width: 992px) {
    .info-grid {
        gap: 20px;
    }
    
    .info-column {
        min-width: 200px;
    }
    
    .summary-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .summary-item:nth-child(2n) {
        border-right: none;
    }
    
    .summary-item {
        border-bottom: 1px solid #ddd;
    }
    
    .summary-item:nth-last-child(-n+2) {
        border-bottom: none;
    }
}

@media (max-width: 768px) {
    .container {
        padding: 10px;
    }
    
    .header-title h1 {
        font-size: 18px;
    }
    
    .student-photo {
        float: none;
        margin: 0 auto 15px;
        display: block;
    }
    
    .info-item {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .label {
        min-width: auto;
        margin-bottom: 2px;
    }
    
    .academic-table {
        font-size: 10px;
    }
    
    .ue-main {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }
    
    .summary-grid {
        grid-template-columns: 1fr;
    }
    
    .summary-item {
        border-right: none;
        border-bottom: 1px solid #ddd;
    }
    
    .summary-item:last-child {
        border-bottom: none;
    }
}

@media (max-width: 576px) {
    .print-btn, .back-btn, .filter-btn {
        padding: 6px 12px;
        font-size: 12px;
        margin-bottom: 5px;
    }
    
    .academic-table th,
    .academic-table td {
        padding: 4px 3px;
        font-size: 9px;
    }
    
    .status {
        font-size: 8px;
        min-width: 60px;
    }
}
</style>
@endpush