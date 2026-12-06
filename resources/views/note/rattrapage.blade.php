@extends('layouts.app')
@section('content')
<div class="container">
    <div class="header d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Gestion des notes de rattrapage</h2>
            <p class="text-muted mb-0">Ajouter les notes de rattrapage pour les étudiants avec moyenne inférieure à 10/20</p>
        </div>
        <div>
            <a href="{{ route('notes.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour à la liste
            </a>
            <a href="{{ route('notes.create') }}" class="btn btn-success">
                <i class="fas fa-plus"></i> Ajouter des notes
            </a>
        </div>
    </div>

    <!-- Messages de statut -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('warning'))
        <div class="alert alert-warning alert-dismissible fade show">
            <i class="fas fa-exclamation-triangle"></i> {{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            
            @if (session('errors'))
                <div class="mt-2">
                    <strong>Détails des erreurs :</strong>
                    <ul class="mb-0 mt-1">
                        @foreach (session('errors') as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-times-circle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Informations -->
    <div class="alert alert-info">
        <div class="d-flex align-items-center">
            <i class="fas fa-info-circle fa-2x me-3"></i>
            <div>
                <strong>Information importante :</strong> 
                Cette page affiche les étudiants ayant une moyenne inférieure à 10/20. 
                Vous pouvez filtrer par formation, année d'inscription et ECUE.
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <!-- Filtres -->
<div class="filter-container accent-green">
    <div class="filter-header">
        <i class="fas fa-filter"></i>
        <h3>Filtrer les étudiants éligibles</h3>
    </div>
    
    <form method="GET" action="{{ route('notes.rattrapage.form') }}" id="filterForm">
        <div class="filter-row">
            <div class="filter-group">
                <label for="idFormation" class="filter-label">
                    <i class="fas fa-graduation-cap me-1"></i>Formation
                </label>
                <select id="idFormation" name="idFormation" class="filter-select">
                    <option value="">Toutes les formations</option>
                    @foreach($formations as $formation)
                        <option value="{{ $formation->id }}" {{ request('idFormation') == $formation->id ? 'selected' : '' }}>
                            {{ $formation->désignation }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-group">
                <label for="annee_academique" class="filter-label">
                    <i class="fas fa-calendar-alt me-1"></i>Année d'inscription
                </label>
                <select id="annee_academique" name="annee_academique" class="filter-select">
                    <option value="">Toutes les années</option>
                    @foreach($annees as $annee)
                        <option value="{{ $annee }}" {{ request('annee_academique') == $annee ? 'selected' : '' }}>
                            {{ $annee }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-group">
                <label for="idEcue" class="filter-label">
                    <i class="fas fa-book me-1"></i>ECUE
                </label>
                <select id="idEcue" name="idEcue" class="filter-select">
                    <option value="">Tous les ECUEs</option>
                    @foreach($ecues as $ecue)
                        <option value="{{ $ecue->id }}" {{ request('idEcue') == $ecue->id ? 'selected' : '' }}>
                            {{ $ecue->nom }}
                            @if($ecue->ue)
                                ({{ $ecue->ue->nom }})
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="filter-actions">
            <button type="submit" class="filter-btn filter-btn-primary">
                <i class="fas fa-search"></i> Appliquer les filtres
            </button>
            <a href="{{ route('notes.rattrapage.form') }}" class="filter-btn filter-btn-secondary">
                <i class="fas fa-undo"></i> Réinitialiser
            </a>
        </div>
    </form>
</div>

    <!-- Statistiques 
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $eligibles->count() }}</h4>
                            <small>Étudiants éligibles</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $eligibles->where('note_rattrapage', '!=', null)->count() }}</h4>
                            <small>Déjà notés</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-check fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $eligibles->where('note_rattrapage', null)->count() }}</h4>
                            <small>À noter</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-edit fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $eligibles->where('moyenne', '<', 12)->count() }}</h4>
                            <small>Moyenne < 12</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-exclamation-triangle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>-->

    <!-- Formulaire de rattrapage -->
    <div class="card">
        <div class="card-header bg-warning text-dark">
            <h5 class="card-title mb-0">
                <i class="fas fa-redo-alt"></i> Formulaire de saisie des notes de rattrapage
                @if($eligibles->count() > 0)
                    <span class="badge bg-dark ms-2">{{ $eligibles->count() }} étudiant(s)</span>
                @endif
            </h5>
        </div>
        <div class="card-body">
            @if($eligibles->count() > 0)
                <form method="POST" action="{{ route('notes.storeRattrapage') }}" id="rattrapageForm">
                    @csrf
                    
                    <!-- Inclure les paramètres de filtre dans le formulaire -->
                    @if(request('idFormation'))
                        <input type="hidden" name="idFormation" value="{{ request('idFormation') }}">
                    @endif
                    @if(request('annee_academique'))
                        <input type="hidden" name="annee_academique" value="{{ request('annee_academique') }}">
                    @endif
                    @if(request('idEcue'))
                        <input type="hidden" name="idEcue" value="{{ request('idEcue') }}">
                    @endif
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped">
                            <thead class="table-warning">
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="15%">Étudiant</th>
                                    <th width="20%">Formation</th>
                                    <th width="15%">ECUE</th>
                                    <th width="12%">Moyenne</th>
                                    <th width="15%">Note de rattrapage</th>
                                    <th width="12%">Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($eligibles as $index => $item)
                                    <tr class="{{ $item->note_rattrapage ? 'table-success' : 'table-light' }}">
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td>
                                            <strong>{{ $item->inscription->etudiant->nom ?? 'N/A' }}</strong><br>
                                            <small class="text-muted">{{ $item->inscription->etudiant->prénom ?? 'N/A' }}</small><br>
                                            <small class="text-muted">Année: {{ $item->inscription->année_scolaire ?? 'N/A' }}</small>
                                        </td>
                                        <td>{{ $item->inscription->formation->désignation ?? 'N/A' }}</td>
                                            <td>
                                                <strong>{{ $item->ecue->nom ?? 'N/A' }}</strong><br>
                                                @if($item->ecue && $item->ecue->ues->first())
                                                    <small class="text-muted">UE: {{ $item->ecue->ues->first()->nom ?? 'N/A' }}</small>
                                                @endif
                                            </td>                                        <td class="text-center">
                                                                                        <span class="badge bg-{{ $item->moyenne < 8 ? 'danger' : 'warning' }} fs-6">
                                                {{ number_format($item->moyenne, 2) }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <input type="number" 
                                                   name="rattrapage[{{ $item->id }}]" 
                                                   class="form-control form-control-sm rattrapage-input" 
                                                   min="0" 
                                                   max="20" 
                                                   step="0.01" 
                                                   value="{{ $item->note_rattrapage ?? '' }}"
                                                   placeholder="0.00 - 20.00"
                                                   style="width: 120px; display: inline-block;">
                                            <input type="hidden" name="ecue_etudiant_ids[]" value="{{ $item->id }}">
                                        </td>
                                        <td class="text-center">
                                            @if($item->note_rattrapage)
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check"></i> Noté
                                                </span>
                                            @else
                                                <span class="badge bg-warning text-dark">
                                                    <i class="fas fa-clock"></i> En attente
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 text-center">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Enregistrer toutes les notes de rattrapage
                        </button>
                        <a href="{{ route('notes.index') }}" class="btn btn-secondary btn-lg">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                    </div>
                </form>
            @else
                <div class="text-center py-5">
                    @if(request()->hasAny(['idFormation', 'annee_academique', 'idEcue']))
                        <i class="fas fa-search fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">Aucun étudiant éligible trouvé</h4>
                        <p class="text-muted">Aucun étudiant ne correspond aux critères de filtrage avec une moyenne inférieure à 10/20.</p>
                        <a href="{{ route('notes.rattrapage.form') }}" class="btn btn-primary">
                            <i class="fas fa-undo"></i> Réinitialiser les filtres
                        </a>
                    @else
                        <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                        <h4 class="text-success">Aucun étudiant éligible pour le rattrapage</h4>
                        <p class="text-muted">Tous les étudiants ont une moyenne supérieure ou égale à 10/20.</p>
                        <a href="{{ route('notes.index') }}" class="btn btn-primary">
                            <i class="fas fa-arrow-left"></i> Retour à la liste des notes
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .card {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        border: 1px solid rgba(0, 0, 0, 0.125);
    }
    
    .table th {
        background-color: #ffc127;
        color: #000;
        font-weight: 600;
        text-align: center;
        vertical-align: middle;
    }
    
    .table td {
        vertical-align: middle;
    }
    
    .rattrapage-input {
        text-align: center;
        font-weight: 500;
    }
    
    .rattrapage-input:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 112, 253, 0.25);
    }
    
    .badge.fs-6 {
        font-size: 0.9em !important;
        padding: 0.5em 0.8em;
    }
    
    .alert {
        border: none;
        border-left: 4px solid;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('rattrapageForm');
        const filterForm = document.getElementById('filterForm');
        
        // Validation du formulaire de rattrapage
        if (form) {
            form.addEventListener('submit', function(e) {
                let hasErrors = false;
                const inputs = document.querySelectorAll('.rattrapage-input');
                
                inputs.forEach(input => {
                    const value = input.value.trim();
                    if (value !== '') {
                        const numValue = parseFloat(value);
                        if (isNaN(numValue) || numValue < 0 || numValue > 20) {
                            input.style.borderColor = '#dc3545';
                            input.style.backgroundColor = '#f8d7da';
                            hasErrors = true;
                        } else {
                            input.style.borderColor = '#198754';
                            input.style.backgroundColor = '#d1e7dd';
                        }
                    } else {
                        input.style.borderColor = '';
                        input.style.backgroundColor = '';
                    }
                });
                
                if (hasErrors) {
                    e.preventDefault();
                    alert('Veuillez corriger les notes invalides (doivent être entre 0 et 20)');
                }
            });
            
            // Validation en temps réel
            document.querySelectorAll('.rattrapage-input').forEach(input => {
                input.addEventListener('input', function() {
                    const value = this.value.trim();
                    if (value !== '') {
                        const numValue = parseFloat(value);
                        if (isNaN(numValue) || numValue < 0 || numValue > 20) {
                            this.style.borderColor = '#dc3545';
                            this.style.backgroundColor = '#f8d7da';
                        } else {
                            this.style.borderColor = '#198754';
                            this.style.backgroundColor = '#d1e7dd';
                        }
                    } else {
                        this.style.borderColor = '';
                        this.style.backgroundColor = '';
                    }
                });
            });
        }

        // Soumission automatique des filtres (optionnel)
        if (filterForm) {
            const selects = filterForm.querySelectorAll('select');
            selects.forEach(select => {
                select.addEventListener('change', function() {
                    filterForm.submit();
                });
            });
        }
    });
</script>
@push('styles')
<link rel="stylesheet" href="{{ asset('css/formation_index.css') }}">
@endpush
@endsection