@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card custom-card">
                <div class="card-header custom-card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-file-alt mr-2"></i>Relevé de Notes
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Messages de statut -->
                    @if(session('success'))
                        <div class="alert alert-success custom-alert" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle mr-3"></i>
                                <div>
                                    <strong>Succès!</strong> {{ session('success') }}
                                </div>
                            </div>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger custom-alert" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-exclamation-triangle mr-3"></i>
                                <div>
                                    <strong>Erreur!</strong> {{ session('error') }}
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Formulaire de filtres -->
                    <div class="selection-card">
                        <h5 class="selection-title">
                            <i class="fas fa-filter mr-2"></i>Filtres de recherche
                        </h5>
                        <form method="GET" action="{{ route('notes.semestre') }}" id="filtreForm">
                            @csrf <!-- Ajoutez cette ligne -->
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="idFormation" class="form-label">Formation</label>
                                    <select name="idFormation" id="idFormation" class="form-select" required>
                                        <option value="">Choisir une formation --</option>
                                        @foreach($formations as $formation)
                                            <option value="{{ $formation->id }}" 
                                                {{ request('idFormation') == $formation->id ? 'selected' : '' }}>
                                                {{ $formation->désignation ?? $formation->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="annee_academique" class="form-label">Année académique</label>
                                    <select name="annee_academique" id="annee_academique" class="form-select" required>
                                        <option value="">Choisir une année --</option>
                                        @foreach($annees as $annee)
                                            <option value="{{ $annee }}"
                                                {{ request('annee_academique') == $annee ? 'selected' : '' }}>
                                                {{ $annee }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="semestre" class="form-label">Semestre</label>
                                    <select name="semestre" id="semestre" class="form-select" required>
                                        <option value="">Choisir un semestre --</option>
                                        @foreach($semestres as $sem)
                                            <option value="{{ $sem }}"
                                                {{ request('semestre') == $sem ? 'selected' : '' }}>
                                                Semestre {{ $sem }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary btn-action">
                                    <i class="fas fa-search mr-2"></i> Générer le relevé
                                </button>
                                <a href="{{ route('notes.semestre') }}" class="btn btn-secondary btn-action">
                                    <i class="fas fa-redo mr-2"></i> Réinitialiser
                                </a>
                            </div>
                        </form>
                    </div>

                    <!-- Tags des filtres actifs -->
                    @if(request()->has(['idFormation', 'annee_academique', 'semestre']))
                    <div class="filters-list mb-4">
                        @if(request('idFormation'))
                            @php
                                $formationActive = $formations->firstWhere('id', request('idFormation'));
                            @endphp
                            <span class="filter-tag">
                                Formation: {{ $formationActive->désignation ?? $formationActive->nom ?? 'Inconnue' }}
                                <a href="{{ request()->fullUrlWithQuery(['idFormation' => null]) }}" class="filter-remove">
                                    ×
                                </a>
                            </span>
                        @endif
                        
                        @if(request('annee_academique'))
                            <span class="filter-tag">
                                Année: {{ request('annee_academique') }}
                                <a href="{{ request()->fullUrlWithQuery(['annee_academique' => null]) }}" class="filter-remove">
                                    ×
                                </a>
                            </span>
                        @endif
                        
                        @if(request('semestre'))
                            <span class="filter-tag">
                                Semestre: {{ request('semestre') }}
                                <a href="{{ request()->fullUrlWithQuery(['semestre' => null]) }}" class="filter-remove">
                                    ×
                                </a>
                            </span>
                        @endif
                    </div>
                    @endif

                    <!-- Relevé de notes -->
                    @if(request()->has(['idFormation', 'annee_academique', 'semestre']) && isset($formation))
                        <div class="divider"></div>

                        <!-- En-tête du relevé -->
                        <div class="results-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="text-right">
                                    <button class="btn btn-outline-primary btn-sm" onclick="window.print()">
                                        <i class="fas fa-print mr-2"></i>Imprimer
                                    </button>

                                    <!-- CORRECTION ICI : Utilisez request() au lieu de variables non définies -->
                                    <a href="{{ route('notes.semestrepdf', [
                                        'idFormation' => request('idFormation'),
                                        'annee_academique' => request('annee_academique'),
                                        'semestre' => request('semestre')
                                    ]) }}" class="btn btn-danger btn-sm" target="_blank">
                                        <i class="fas fa-file-pdf mr-1"></i> Exporter PDF
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Tableau du relevé -->
                        @if(isset($ues) && $ues->count() > 0 && isset($inscriptions) && $inscriptions->count() > 0)
                        <div class="table-container-releve">
                            <table class="data-table-releve">
                                <thead class="table-header-sticky">
                                    <tr>
                                        <th rowspan="3" class="sticky-column">Matricule</th>
                                        <th rowspan="3" class="sticky-column">Nom & Prénom</th>
                                        @foreach($ues as $ue)
                                            <th colspan="{{ count($ue->ecues) + 1 }}" class="text-center border-start ue-header">
                                                <div class="fw-bold">{{ $ue->nom }}</div>
                                                <small class="text-muted">Crédits: {{ $ue->crédits }}</small>
                                            </th>
                                        @endforeach
                                        <th rowspan="3" class="align-middle border-start result-column">UE Validées</th>
                                        <th rowspan="3" class="align-middle border-start result-column">Moyenne Semestre</th>
                                        <th rowspan="3" class="align-middle border-start result-column">Actions</th>
                                    </tr>
                                    <tr>
                                        @foreach($ues as $ue)
                                            @foreach($ue->ecues as $ecue)
                                                <th class="text-center small border-start ecue-header">
                                                    {{ $ecue->référence }}
                                                </th>
                                            @endforeach
                                            <th class="text-center border-start ue-moyenne-header">Moyenne UE</th>
                                        @endforeach
                                    </tr>
                                    <tr>
                                        @foreach($ues as $ue)
                                            @foreach($ue->ecues as $ecue)
                                                <th class="text-center small border-start ecue-credits">
                                                    {{ $ecue->pivot->crédits_ecue ?? '1' }} cr.
                                                </th>
                                            @endforeach
                                            <th class="text-center border-start ue-credits">{{ $ue->crédits }} cr.</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($inscriptions as $inscription)
                                        @php
                                            $releve = $releveParEtudiant[$inscription->id] ?? [
                                                'notes_ecues' => [],
                                                'moyennes_ue' => [],
                                                'ues_validees' => 0,
                                                'moyenne_semestre' => null
                                            ];
                                        @endphp
                                        <tr>
                                            <td class="sticky-column">{{ $inscription->etudiant->matricule }}</td>
                                            <td class="sticky-column">
                                                {{ $inscription->etudiant->nom }} {{ $inscription->etudiant->prénom }}
                                            </td>
                                            
                                            @foreach($ues as $ue)
                                                <!-- Affichage des notes des ECUEs -->
                                                @foreach($ue->ecues as $ecue)
                                                    @php
                                                        $noteEcue = $releve['notes_ecues'][$ue->id][$ecue->id] ?? null;
                                                        $moyenne = $noteEcue['moyenne'] ?? null;
                                                        $aRattrapage = $noteEcue['a_rattrapage'] ?? false;
                                                    @endphp
                                                    <td class="text-center border-start 
                                                        @if($moyenne !== null)
                                                            @if($moyenne >= 10)
                                                                bg-success-light
                                                            @else
                                                                bg-danger-light
                                                            @endif
                                                        @endif"
                                                        @if($aRattrapage) title="Avec rattrapage" @endif>
                                                        @if($moyenne !== null)
                                                            {{ number_format($moyenne, 2) }}
                                                            @if($aRattrapage)
                                                                <sup class="text-warning" title="Rattrapage">*</sup>
                                                            @endif
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                @endforeach
                                                
                                                <!-- Moyenne UE -->
                                                @php
                                                    $moyenneUE = $releve['moyennes_ue'][$ue->id] ?? null;
                                                @endphp
                                                <td class="text-center border-start 
                                                    @if($moyenneUE !== null)
                                                        @if($moyenneUE >= 10)
                                                            bg-success-light
                                                        @else
                                                            bg-danger-light
                                                        @endif
                                                    @endif">
                                                    @if($moyenneUE !== null)
                                                        {{ number_format($moyenneUE, 2) }}
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                            @endforeach
                                            
                                            <!-- UE Validées -->
                                            <td class="text-center border-start result-column">
                                                <span class="badge {{ $releve['ues_validees'] > 0 ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ $releve['ues_validees'] }}/{{ $ues->count() }}
                                                </span>
                                            </td>
                                            
                                            <!-- Moyenne Semestre -->
                                            <td class="text-center border-start result-column">
                                                @if($releve['moyenne_semestre'] !== null)
                                                    <span class="fw-bold {{ $releve['moyenne_semestre'] >= 10 ? 'text-success' : 'text-danger' }}">
                                                        {{ number_format($releve['moyenne_semestre'], 2) }}
                                                    </span>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            
                                            <td class="text-center border-start result-column">
                                                <a href="{{ route('etudiant.releve', $inscription->etudiant->id) }}?semestre={{ request('semestre') }}&annee_academique={{ request('annee_academique') }}" class="btn btn-success btn-sm">
                                                    <i class="fas fa-eye mr-1"></i> Voir relevé
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <div class="empty-state">
                            <i class="fas fa-search"></i>
                            <h5>Aucune donnée trouvée</h5>
                            <p>
                                @if(isset($ues) && $ues->count() === 0)
                                    Aucune UE trouvée pour ce semestre.
                                @elseif(isset($inscriptions) && $inscriptions->count() === 0)
                                    Aucun étudiant inscrit pour les critères sélectionnés.
                                @else
                                    Les données ne sont pas disponibles.
                                @endif
                            </p>
                        </div>
                        @endif
                    @else
                    <div class="empty-state">
                        <i class="fas fa-filter"></i>
                        <h5>Sélectionnez des critères de recherche</h5>
                        <p>Veuillez sélectionner une formation, une année académique et un semestre pour générer le relevé de notes.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/formation_index.css') }}">

<style>
    .table th {
        background-color: #f8f9fa;
        border-bottom: 2px solid #dee2e6;
        font-weight: 600;
        color: #495057;
    }
    
    .badge {
        font-size: 0.75em;
        padding: 0.4em 0.6em;
    }
    
    .btn-group .btn {
        border-radius: 0.25rem;
    }
    
    .card-header .btn-group .btn {
        margin-left: 0.5rem;
    }

    .table td {
        vertical-align: middle;
    }

    .text-decoration-line-through {
        text-decoration: line-through;
    }
    
    @media (max-width: 768px) {
        .card-header {
            flex-direction: column;
            gap: 1rem;
        }
        
        .card-header .btn-group {
            width: 100%;
            justify-content: center;
        }
        
        .table-responsive {
            font-size: 0.875rem;
        }
        
        .btn-group .btn {
            padding: 0.25rem 0.5rem;
        }
    }

    /* Variables CSS */
    :root {
        --primary-color: #3498db;
        --secondary-color: #2c3e50;
        --success-color: #27ae60;
        --danger-color: #e74c3c;
        --warning-color: #f39c12;
        --light-bg: #f8f9fa;
        --border-color: #e1e5e9;
        --shadow: 0 2px 10px rgba(0,0,0,0.08);
        --radius: 8px;
    }

    /* Tags des filtres */
    .filters-list {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        align-items: center;
    }

    .filter-tag {
        background: var(--primary-color);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .filter-remove {
        color: white;
        text-decoration: none;
        font-weight: bold;
        margin-left: 0.25rem;
        padding: 0.1rem 0.3rem;
        border-radius: 50%;
        transition: background-color 0.3s ease;
    }

    .filter-remove:hover {
        background-color: rgba(255,255,255,0.2);
        text-decoration: none;
        color: white;
    }

    /* Tableau du relevé */
    .table-container-releve {
        max-height: 70vh;
        overflow: auto;
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        background: white;
    }

    .data-table-releve {
        width: 100%;
        border-collapse: collapse;
        min-width: 1200px;
    }

    /* En-tête fixe */
    .table-header-sticky {
        position: sticky;
        top: 0;
        z-index: 100;
        background: white;
    }

    .table-header-sticky th {
        background: linear-gradient(135deg, var(--secondary-color), #2c3e50);
        color: white;
        font-weight: 600;
        border: 1px solid #dee2e6;
        padding: 0.75rem;
        vertical-align: middle;
    }

    /* Colonnes fixes */
    .sticky-column {
        position: sticky;
        left: 0;
        background: white;
        z-index: 50;
        border-right: 2px solid var(--border-color);
        min-width: 150px;
    }

    .result-column {
        position: sticky;
        right: 0;
        background: white;
        z-index: 50;
        border-left: 2px solid var(--border-color);
        min-width: 120px;
    }

    /* Styles des en-têtes */
    .ue-header {
        background: linear-gradient(135deg, #34495e, #2c3e50) !important;
        min-width: 200px;
    }

    .ecue-header {
        background: linear-gradient(135deg, #5d6d7e, #4a5f7a) !important;
        min-width: 100px;
    }

    .ue-moyenne-header {
        background: linear-gradient(135deg, #21618c, #1b4f72) !important;
        min-width: 120px;
    }

    .ue-credits, .ecue-credits {
        background: linear-gradient(135deg, #7d93b2, #6c849e) !important;
        font-size: 0.8rem;
        color: #e8f4f8;
    }

    /* Styles des cellules */
    .bg-success-light {
        background-color: rgba(39, 174, 96, 0.1) !important;
    }

    .bg-danger-light {
        background-color: rgba(231, 76, 60, 0.1) !important;
    }

    .data-table-releve td {
        border: 1px solid var(--border-color);
        padding: 0.5rem;
        vertical-align: middle;
        text-align: center;
    }

    .data-table-releve tbody tr:nth-child(even) {
        background-color: #fafafa;
    }

    .data-table-releve tbody tr:hover {
        background-color: #f1f8ff !important;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .table-container-releve {
            font-size: 0.8rem;
        }
        
        .sticky-column, .result-column {
            min-width: 120px;
        }
        
        .filters-list {
            flex-direction: column;
            align-items: flex-start;
        }
    }

    /* Impression */
    @media print {
        .selection-card, .filters-list, .btn {
            display: none !important;
        }
        
        .table-container-releve {
            max-height: none;
            overflow: visible;
        }
        
        .data-table-releve {
            min-width: auto;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Débogage : afficher les valeurs du formulaire avant soumission
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('filtreForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                const idFormation = document.getElementById('idFormation').value;
                const annee = document.getElementById('annee_academique').value;
                const semestre = document.getElementById('semestre').value;
                
                console.log('Valeurs envoyées:', {
                    idFormation: idFormation,
                    annee_academique: annee,
                    semestre: semestre
                });
                
                // Vérifier que les valeurs sont valides
                if (!idFormation || !annee || !semestre) {
                    e.preventDefault();
                    alert('Veuillez remplir tous les champs.');
                }
            });
        }
        
        // Initialiser Select2 si utilisé
        if ($ && $.fn.select2) {
            $('.form-select').select2({
                placeholder: "Choisir une option --",
                allowClear: false,
                width: '100%'
            });
        }
    });
</script>
@endpush