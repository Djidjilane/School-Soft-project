@extends('layouts.app')
@section('content')
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Notes</title>
    
    <!-- Bootstrap CSS -->
    
    <!-- Select2 CSS Local -->
    <link href="{{ asset('css/select2.min.css') }}" rel="stylesheet" />
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        .custom-card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .custom-card-header {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            border-radius: 8px 8px 0 0 !important;
            padding: 1.5rem;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .note-input {
            width: 80px;
            padding: 0.5rem;
            border: 2px solid #e1e5e9;
            border-radius: 4px;
            text-align: center;
        }
        .average-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
        }
        .average-good {
            background-color: #d4edda;
            color: #155724;
        }
        .average-bad {
            background-color: #f8d7da;
            color: #721c24;
        }
        .select2-container--default .select2-selection--single {
            height: 38px;
            padding: 5px;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 26px;
        }
    </style>
</head>
<body>
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card custom-card">
                    <div class="card-header custom-card-header">
                        <h4 class="mb-0">
                            <i class="fas fa-calculator mr-2"></i>Calcul des Notes
                        </h4>
                    </div>
                    <div class="card-body">
                        <!-- Messages de statut -->
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle mr-2"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <!-- Formulaire de sélection -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">
                                    <i class="fas fa-filter mr-2"></i>Sélection des critères
                                </h5>
                            </div>
                            <div class="card-body">
                                <form method="GET" action="{{ route('notes.create') }}" id="selectionForm">
                                    <div class="form-grid">
                                        <div class="mb-3">
                                            <label for="formation_id" class="form-label">Formation</label>
                                            <select name="formation_id" id="formation_id" class="form-select select2" required>
                                                <option value="">Choisir une formation --</option>
                                                @foreach($formations as $formation)
                                                    <option value="{{ $formation->id }}" 
                                                        {{ request('formation_id') == $formation->id ? 'selected' : '' }}>
                                                        {{ $formation->désignation }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="annee_scolaire" class="form-label">Année scolaire</label>
                                            <select name="annee_scolaire" id="annee_scolaire" class="form-select select2" required>
                                                <option value="">Choisir une année --</option>
                                                @foreach($annees as $annee)
                                                    <option value="{{ $annee }}"
                                                        {{ request('annee_scolaire') == $annee ? 'selected' : '' }}>
                                                        {{ $annee }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="ue_id" class="form-label">Unité d'Enseignement</label>
                                            <select name="ue_id" id="ue_id" class="form-select select2" required disabled>
                                                <option value="">Choisir une UE --</option>
                                            </select>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="ecue_id" class="form-label">Élément Constitutif</label>
                                            <select name="ecue_id" id="ecue_id" class="form-select select2" required disabled>
                                                <option value="">Choisir un ECUE --</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search mr-2"></i> Afficher les étudiants
                                        </button>
                                        @if(request()->has('formation_id'))
                                        <a href="{{ route('notes.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-times mr-2"></i> Annuler
                                        </a>
                                        @endif
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Tableau des notes -->
                        @if(request()->has(['formation_id', 'annee_scolaire', 'ue_id', 'ecue_id']) && $formation)
                            @if($inscriptions->count() > 0)
                            <form action="{{ route('notes.store') }}" method="POST" id="notesForm">
                                @csrf
                                <input type="hidden" name="ecue_id" value="{{ $ecue->id }}">
                                <input type="hidden" name="formation_id" value="{{ $formation->id }}">
                                <input type="hidden" name="annee_scolaire" value="{{ $anneeScolaire }}">
                                <input type="hidden" name="ue_id" value="{{ $ue->id }}">

                                <div class="table-responsive">
                                    <table class="table table-hover table-striped">
                                        <thead class="table-dark">
                                            <tr>
                                                <th class="text-center">#</th>
                                                <th>Matricule</th>
                                                <th>Nom</th>
                                                <th>Prénom</th>
                                                <th class="text-center">Note CC1</th>
                                                <th class="text-center">Note CC2</th>
                                                <th class="text-center">Examen</th>
                                                <th class="text-center">Date Éval.</th>
                                                <th class="text-center">Moyenne</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($inscriptions as $index => $inscription)
                                                @php
                                                    $noteExistante = $notesExistantes[$inscription->id] ?? null;
                                                @endphp
                                                <tr>
                                                    <td class="text-center text-muted">{{ $index + 1 }}</td>
                                                    <td class="text-primary fw-bold">{{ $inscription->etudiant->matricule }}</td>
                                                    <td>{{ $inscription->etudiant->nom }}</td>
                                                    <td>{{ $inscription->etudiant->prénom }}</td>
                                                    <td class="text-center">
                                                        <input type="number" 
                                                               name="notes[{{ $inscription->id }}][note1_controle_continu]" 
                                                               class="note-input note-cc1" 
                                                               min="0" max="20" step="0.01"
                                                               value="{{ $noteExistante->note1_controle_continu ?? '' }}"
                                                               data-inscription="{{ $inscription->id }}"
                                                               placeholder="0-20">
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="number" 
                                                               name="notes[{{ $inscription->id }}][note2_controle_continu]" 
                                                               class="note-input note-cc2" 
                                                               min="0" max="20" step="0.01"
                                                               value="{{ $noteExistante->note2_controle_continu ?? '' }}"
                                                               data-inscription="{{ $inscription->id }}"
                                                               placeholder="0-20"
                                                               disabled>
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="number" 
                                                               name="notes[{{ $inscription->id }}][note_examen_terminal]" 
                                                               class="note-input note-examen" 
                                                               min="0" max="20" step="0.01"
                                                               value="{{ $noteExistante->note_examen_terminal ?? '' }}"
                                                               data-inscription="{{ $inscription->id }}"
                                                               placeholder="0-20">
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="date" 
                                                               name="notes[{{ $inscription->id }}][date_evaluation]" 
                                                               class="form-control form-control-sm"
                                                               value="{{ $noteExistante->date_evaluation ?? date('Y-m-d') }}">
                                                    </td>
                                                    <td class="text-center">
                                                        @if($noteExistante && $noteExistante->moyenne !== null)
                                                        <span class="average-badge {{ $noteExistante->moyenne >= 10 ? 'average-good' : 'average-bad' }}">
                                                            {{ number_format($noteExistante->moyenne, 2) }}
                                                        </span>
                                                        @else
                                                        <span class="text-muted" id="moyenne-{{ $inscription->id }}">N/A</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="text-center mt-4">
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-save mr-2"></i> Enregistrer les notes
                                    </button>
                                    <button type="reset" class="btn btn-warning">
                                        <i class="fas fa-undo mr-2"></i> Réinitialiser
                                    </button>
                                </div>
                            </form>
                            @else
                            <div class="alert alert-warning text-center">
                                <i class="fas fa-user-graduate fa-2x mb-3"></i>
                                <h5>Aucun étudiant inscrit trouvé</h5>
                                <p>Aucun étudiant n'est inscrit à cette formation pour l'année scolaire sélectionnée.</p>
                            </div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery Local -->
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    
    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Select2 JS Local -->
    <script src="{{ asset('js/select2.min.js') }}"></script>
    
    <!-- Scripts personnalisés -->
    <script>
    $(document).ready(function() {
        console.log("Page chargée - Initialisation...");
        
        // Initialiser Select2
        $('.select2').select2({
            placeholder: "Choisir une option --",
            allowClear: false,
            width: '100%'
        });

        const formationSelect = $('#formation_id');
        const ueSelect = $('#ue_id');
        const ecueSelect = $('#ecue_id');

        // Charger les UEs quand la formation change
        formationSelect.on('change', function() {
            const formationId = this.value;
            console.log("Formation sélectionnée:", formationId);
            
            if (formationId) {
                ueSelect.prop('disabled', false);
                ueSelect.html('<option value="">Chargement...</option>').trigger('change.select2');
                
                // Appel AJAX pour les UEs
                $.ajax({
                    url: `/ues/${formationId}`,
                    method: 'GET',
                    dataType: 'json',
                    beforeSend: function() {
                        console.log("Chargement des UEs...");
                    },
                    success: function(data) {
                        console.log("UEs reçues:", data);
                        ueSelect.html('<option value="">Choisir une UE --</option>');
                        
                        if (data && data.length > 0) {
                            $.each(data, function(index, ue) {
                                ueSelect.append(new Option(ue.text, ue.id));
                            });
                        } else {
                            ueSelect.append(new Option('Aucune UE disponible', ''));
                        }
                        ueSelect.val('').trigger('change.select2');
                        ecueSelect.prop('disabled', true);
                        ecueSelect.html('<option value="">Choisir un ECUE --</option>').trigger('change.select2');
                    },
                    error: function(xhr, status, error) {
                        console.error("Erreur AJAX UEs:", status, error);
                        console.error("Réponse:", xhr.responseText);
                        ueSelect.html('<option value="">Erreur de chargement</option>');
                    }
                });
            } else {
                ueSelect.prop('disabled', true);
                ecueSelect.prop('disabled', true);
                ueSelect.html('<option value="">Choisir une UE --</option>').trigger('change.select2');
                ecueSelect.html('<option value="">Choisir un ECUE --</option>').trigger('change.select2');
            }
        });

        // Charger les ECUEs quand l'UE change
        ueSelect.on('change', function() {
            const ueId = this.value;
            console.log("UE sélectionnée:", ueId);
            
            if (ueId) {
                ecueSelect.prop('disabled', false);
                ecueSelect.html('<option value="">Chargement...</option>').trigger('change.select2');
                
                // Appel AJAX pour les ECUEs
                $.ajax({
                    url: `/ecues/${ueId}`,
                    method: 'GET',
                    dataType: 'json',
                    beforeSend: function() {
                        console.log("Chargement des ECUEs...");
                    },
                    success: function(data) {
                        console.log("ECUEs reçus:", data);
                        ecueSelect.html('<option value="">Choisir un ECUE --</option>');
                        
                        if (data && data.length > 0) {
                            $.each(data, function(index, ecue) {
                                ecueSelect.append(new Option(ecue.text, ecue.id));
                            });
                        } else {
                            ecueSelect.append(new Option('Aucun ECUE disponible', ''));
                        }
                        ecueSelect.val('').trigger('change.select2');
                    },
                    error: function(xhr, status, error) {
                        console.error("Erreur AJAX ECUEs:", status, error);
                        ecueSelect.html('<option value="">Erreur de chargement</option>');
                    }
                });
            } else {
                ecueSelect.prop('disabled', true);
                ecueSelect.html('<option value="">Choisir un ECUE --</option>').trigger('change.select2');
            }
        });

        // Gestion des notes
        $(document).on('input', '.note-cc1', function() {
            const inscriptionId = $(this).data('inscription');
            const cc1Input = $(this);
            const cc2Input = $(`input[name="notes[${inscriptionId}][note2_controle_continu]"]`);
            
            // Activer/désactiver CC2
            cc2Input.prop('disabled', !cc1Input.val());
            if (!cc1Input.val()) cc2Input.val('');
            
            // Calculer la moyenne
            calculerMoyenne(inscriptionId);
        });

        $(document).on('input', '.note-cc2, .note-examen', function() {
            const inscriptionId = $(this).data('inscription');
            calculerMoyenne(inscriptionId);
        });

        function calculerMoyenne(inscriptionId) {
            const note1 = parseFloat($(`input[name="notes[${inscriptionId}][note1_controle_continu]"]`).val()) || null;
            const note2 = parseFloat($(`input[name="notes[${inscriptionId}][note2_controle_continu]"]`).val()) || null;
            const noteExamen = parseFloat($(`input[name="notes[${inscriptionId}][note_examen_terminal]"]`).val()) || null;
            
            let moyenne = null;
            
            if (noteExamen !== null && note1 === null && note2 === null) {
                moyenne = noteExamen;
            } else if (note1 !== null && noteExamen !== null && note2 === null) {
                moyenne = (note1 * 0.4) + (noteExamen * 0.6);
            } else if (note1 !== null && note2 !== null && noteExamen !== null) {
                moyenne = (((note1 + note2) / 2) * 0.4) + (noteExamen * 0.6);
            }
            
            // Mettre à jour l'affichage
            const moyenneCell = $(`#moyenne-${inscriptionId}`);
            if (moyenne !== null && !isNaN(moyenne)) {
                const badgeClass = moyenne >= 10 ? 'average-good' : 'average-bad';
                moyenneCell.html(`<span class="average-badge ${badgeClass}">${moyenne.toFixed(2)}</span>`);
            } else {
                moyenneCell.html('<span class="text-muted">N/A</span>');
            }
        }

        // Initialiser si des valeurs sont présentes dans l'URL
        const urlParams = new URLSearchParams(window.location.search);
        const formationId = urlParams.get('formation_id');
        const ueId = urlParams.get('ue_id');
        const ecueId = urlParams.get('ecue_id');
        
        if (formationId && formationSelect.val() != formationId) {
            formationSelect.val(formationId).trigger('change');
        }
        
        // Initialiser les notes existantes
        $('.note-cc1').each(function() {
            const inscriptionId = $(this).data('inscription');
            if ($(this).val()) {
                const cc2Input = $(`input[name="notes[${inscriptionId}][note2_controle_continu]"]`);
                cc2Input.prop('disabled', false);
                calculerMoyenne(inscriptionId);
            }
        });

        console.log("Initialisation terminée");
    });
    </script>
</body>
</html>
@endsection