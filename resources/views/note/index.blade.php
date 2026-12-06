@extends('layouts.app')
@section('title', 'Gestion des Notes')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                    <h3 class="card-title">
                        <i class="fas fa-list"></i>Gestion de Notes
                    </h3>
                    <div class="card-header d-flex justify-content-between align-items-center">

                    <div class="btn-group">
                        <a href="{{ route('notes.create') }}" class="btn btn-success">
                            <i class="fas fa-plus"></i> Ajout de Notes
                        </a>
                        <a href="{{ route('notes.rattrapage.form') }}" class="btn btn-warning">
                            <i class="fas fa-redo-alt"></i>Rattrapages
                        </a>
                        <a href="{{ route('notes.semestre') }}" class="btn btn-info">
                            <i class="fas fa-table"></i> Notes par Semestre
                        </a>
                        <a href="{{ route('notes.reprise') }}" class="btn btn-warning">
                        <i class="fas fa-sync-alt"></i>Reprises
                        </a>
                        <a href="{{ route('notes.annuel') }}" class="btn btn-info">
                            <i class="fas fa-table"></i>Bilan
                        </a>
                    </div>
                </div>

                <!-- Messages de statut -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show m-3">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show m-3">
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
                    <div class="alert alert-danger alert-dismissible fade show m-3">
                        <i class="fas fa-times-circle"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Filtres -->
                <div class="card-body">
                    <form method="GET" class="row g-3" id="filterForm">
                        <div class="col-md-2">
                            <label for="annee_academique" class="form-label">
                                <i class="fas fa-calendar-alt me-1"></i>Année Académique
                            </label>
                            <select name="annee_academique" id="annee_academique" class="form-select">
                                <option value="">Toutes les années</option>
                                @foreach($annees as $annee)
                                    <option value="{{ $annee }}" 
                                        {{ request('annee_academique') == $annee ? 'selected' : '' }}>
                                        {{ $annee }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label for="idFormation" class="form-label">
                                <i class="fas fa-graduation-cap me-1"></i>Formation
                            </label>
                            <select name="idFormation" id="idFormation" class="form-select">
                                <option value="">Toutes les formations</option>
                                @foreach($formations as $formation)
                                    <option value="{{ $formation->id }}" 
                                        {{ request('idFormation') == $formation->id ? 'selected' : '' }}>
                                        {{ $formation->désignation }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label for="idEcue" class="form-label">
                                <i class="fas fa-book me-1"></i>ECUE
                            </label>
                            <select name="idEcue" id="idEcue" class="form-select">
                                <option value="">Tous les ECUEs</option>
                                @foreach($ecues as $ecue)
                                    <option value="{{ $ecue->id }}" 
                                        {{ request('idEcue') == $ecue->id ? 'selected' : '' }}>
                                        {{ $ecue->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-outline-primary me-2 flex-fill">
                                <i class="fas fa-search"></i> Appliquer
                            </button>
                            
                        </div>
                    </form>

                    <!-- Filtres actifs -->
                    @if(request()->anyFilled(['annee_academique', 'idFormation', 'idEcue']))
                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="fas fa-filter"></i> Filtres actifs : 
                                @if(request('annee_academique'))
                                    <span class="badge bg-info me-1">Année: {{ request('annee_academique') }}</span>
                                @endif
                                @if(request('idFormation') && $formations->find(request('idFormation')))
                                    <span class="badge bg-info me-1">Formation: {{ $formations->find(request('idFormation'))->désignation }}</span>
                                @endif
                                @if(request('idEcue') && $ecues->find(request('idEcue')))
                                    <span class="badge bg-info me-1">ECUE: {{ $ecues->find(request('idEcue'))->nom }}</span>
                                @endif
                            </small>
                        </div>
                    @endif
                </div>

                <!-- Export PDF -->
                @if($notes->count() > 0)
                <div class="card-footer bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            Affichage de {{ $notes->firstItem() }} à {{ $notes->lastItem() }} sur {{ $notes->total() }} notes
                        </small>
                        <a href="{{ route('note.pdf', request()->query()) }}" 
                           class="btn btn-danger btn-sm" target="_blank">
                            <i class="fas fa-file-pdf"></i> Exporter en PDF
                        </a>
                    </div>
                </div>
                @endif

                <!-- Tableau des notes -->
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>Étudiant</th>
                                <th>Note CC1</th>
                                <th>Note CC2</th>
                                <th>Examen Terminal</th>
                                <th>Moyenne</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
    @forelse ($notes as $index)
        <tr>
            <td>
                @if($index->inscription && $index->inscription->etudiant)
                    <strong>{{ $index->inscription->etudiant->nom }} {{ $index->inscription->etudiant->prénom }}</strong>
                    @if($index->inscription->etudiant->matricule)
                        <br><small class="text-muted">Mat: {{ $index->inscription->etudiant->matricule }}</small>
                    @endif
                @else
                    <span class="text-danger">Étudiant non trouvé</span>
                @endif
            </td>
<!--
           
            <td>
                @if($index->ecue)
                    {{ $index->ecue->nom }}
                    @if($index->ecue->ue)
                        <br><small class="text-muted">UE: {{ $index->ecue->ue->nom }}</small>
                    @endif
                @else
                    <span class="text-danger">ECUE non trouvé</span>
                @endif
            </td>-->
            <td>
                @if($index->note1_controle_continu !== null)
                    <span class="badge bg-secondary">{{ number_format($index->note1_controle_continu, 2) }}</span>
                @else
                    <span class="text-muted">-</span>
                @endif
            </td>
            <td>
                @if($index->note2_controle_continu !== null)
                    <span class="badge bg-secondary">{{ number_format($index->note2_controle_continu, 2) }}</span>
                @else
                    <span class="text-muted">-</span>
                @endif
            </td>
            <td>
                @if($index->note_examen_terminal !== null)
                    <span class="badge bg-primary">{{ number_format($index->note_examen_terminal, 2) }}</span>
                @else
                    <span class="text-muted">-</span>
                @endif
            </td>
          
            <td>
                @if($index->moyenne !== null)
                    @php
                        $finalNote = $index->note_rattrapage !== null ? $index->note_rattrapage : $index->moyenne;
                        $badgeClass = $finalNote >= 10 ? 'bg-success' : 'bg-danger';
                    @endphp
                    <span class="badge {{ $badgeClass }}">
                        {{ number_format($finalNote, 2) }}
                        @if($index->note_rattrapage !== null)
                            <small>(Rattrapage)</small>
                        @endif
                    </span>
                @else
                    <span class="text-muted">-</span>
                @endif
            </td>
            
           
            <td>
                <div class="btn-group btn-group-sm">
                    <a href="{{ route('notes.edit', $index->id) }}" 
                       class="btn btn-warning" title="Modifier">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('notes.destroy', $index->id) }}" 
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" 
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette note ?')"
                                title="Supprimer">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="12" class="text-center text-muted py-4">
                <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                Aucune note trouvée
                @if(request()->anyFilled(['annee_academique', 'idFormation', 'idEcue']))
                    <br><small>Essayez de modifier vos critères de recherche</small>
                @else
                    <br><small><a href="{{ route('notes.create') }}">Cliquez ici pour ajouter des notes</a></small>
                @endif
            </td>
        </tr>
    @endforelse
</tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($notes->hasPages())
                <div class="card-footer">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            Page {{ $notes->currentPage() }} sur {{ $notes->lastPage() }}
                        </small>
                        {{ $notes->links() }}
                    </div>
                </div>
                @endif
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
</style>
@endpush

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const formationSelect = document.getElementById('idFormation');
    const ecueSelect = document.getElementById('idEcue');
    const filterForm = document.getElementById('filterForm');
    
    // Données des ECUEs par formation (pré-chargées depuis le contrôleur)
    const ecuesByFormation = @json($ecuesByFormation);
    
    // Fonction pour mettre à jour les options des ECUEs
    function updateEcueOptions() {
        const formationId = formationSelect.value;
        const currentEcueId = "{{ request('idEcue') }}"; // Récupérer l'ECUE actuellement sélectionné
        
        // Vider les options actuelles
        ecueSelect.innerHTML = '<option value="">Tous les ECUEs</option>';
        
        // Si une formation est sélectionnée, ajouter ses ECUEs
        if (formationId && ecuesByFormation[formationId]) {
            const ecues = ecuesByFormation[formationId];
            
            Object.entries(ecues).forEach(([ecueId, ecueName]) => {
                const option = document.createElement('option');
                option.value = ecueId;
                option.textContent = ecueName;
                
                // Sélectionner l'option si c'était déjà celle choisie
                if (ecueId == currentEcueId) {
                    option.selected = true;
                }
                
                ecueSelect.appendChild(option);
            });
        } else {
            // Si aucune formation n'est sélectionnée, ajouter une option désactivée
            const option = document.createElement('option');
            option.value = "";
            option.textContent = "Sélectionnez d'abord une formation";
            option.disabled = true;
            ecueSelect.appendChild(option);
        }
    }
    
    // Initialiser les ECUEs au chargement de la page
    updateEcueOptions();
    
    // Mettre à jour les ECUEs quand la formation change
    formationSelect.addEventListener('change', function() {
        updateEcueOptions();
        
        // Si la formation change, on réinitialise la sélection d'ECUE
        // car les ECUEs changent complètement
        ecueSelect.value = "";
    });
    
    // Auto-submit des autres sélecteurs (année et ECUE)
    const yearSelect = document.getElementById('annee_academique');
    if (yearSelect) {
        yearSelect.addEventListener('change', function() {
            filterForm.submit();
        });
    }
    
    // Soumettre le formulaire quand on change d'ECUE
    ecueSelect.addEventListener('change', function() {
        filterForm.submit();
    });
    
    // Confirmation de suppression
    const deleteForms = document.querySelectorAll('form[action*="destroy"]');
    deleteForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cette note ? Cette action est irréversible.')) {
                e.preventDefault();
            }
        });
    });
    
    // Auto-close des alertes après 5 secondes
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
});
</script>
@endsection