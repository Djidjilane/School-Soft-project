@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <h2><i class="fas fa-redo-alt"></i> Gestion des reprises d'UE</h2>

            <!-- Section 1: Sélecteurs -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-filter"></i> Sélectionner l'UE en reprise</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('notes.reprise') }}" id="selectionForm">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="formation_id" class="font-weight-bold">Formation *</label>
                                    <select name="formation_id" id="formation_id" class="form-control" required 
                                            onchange="this.form.submit()">
                                        <option value="">Sélectionner une formation</option>
                                        @foreach($formations as $formation)
                                            <option value="{{ $formation->id }}"
                                                {{ $formationId == $formation->id ? 'selected' : '' }}>
                                                {{ $formation->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="ue_id" class="font-weight-bold">UE *</label>
                                    <select name="ue_id" id="ue_id" class="form-control" required
                                            {{ empty($ues) ? 'disabled' : '' }}>
                                        <option value="">Sélectionner une UE</option>
                                        @if($ues->count() > 0)
                                            @foreach($ues as $ueOption)
                                                <option value="{{ $ueOption->id }}"
                                                    {{ $ueId == $ueOption->id ? 'selected' : '' }}>
                                                    {{ $ueOption->nom }} (Sem. {{ $ueOption->semestre }})
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="annee_scolaire" class="font-weight-bold">Année scolaire *</label>
                                    <select name="annee_scolaire" id="annee_scolaire" class="form-control" required>
                                        <option value="">Sélectionner une année</option>
                                        @foreach($anneesScolaires as $annee)
                                            <option value="{{ $annee }}"
                                                {{ $anneeScolaire == $annee ? 'selected' : '' }}>
                                                {{ $annee }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-3 text-center">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search mr-2"></i> Voir les reprises
                            </button>
                            @if($formationId)
                                <button type="button" onclick="resetForm()" class="btn btn-secondary ml-2">
                                    <i class="fas fa-times mr-2"></i> Nouvelle recherche
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- Section 2: Résultats -->
            @if(isset($ue) && $formationId && $ueId && $anneeScolaire)
                <div class="card shadow-sm">
                    <div class="card-header {{ $hasData ? 'bg-warning' : 'bg-info' }} text-white">
                        <h5 class="mb-0">
                            @if($hasData)
                                <i class="fas fa-exclamation-triangle mr-2"></i> 
                                Saisie des notes de reprise - UE: {{ $ue->nom }}
                                <span class="badge badge-danger ml-2">{{ $inscriptions->count() }} étudiant(s)</span>
                            @else
                                <i class="fas fa-info-circle mr-2"></i> 
                                Résultat de la recherche - UE: {{ $ue->nom }}
                            @endif
                        </h5>
                    </div>
                    <div class="card-body">
                        @if(isset($message))
                            <div class="alert alert-{{ $message['type'] }} mb-4">
                                <i class="fas fa-{{ $message['type'] == 'warning' ? 'exclamation-triangle' : 'info-circle' }} mr-2"></i>
                                {!! $message['content'] !!}
                            </div>
                        @endif
                        
                        @if($hasData)
                            <div class="alert alert-warning mb-4">
                                <i class="fas fa-info-circle mr-2"></i>
                                <strong>Note importante :</strong> 
                                Cette UE est en reprise, donc <strong>tous ses ECUEs doivent être repassés</strong>.
                                Vous pouvez saisir de nouvelles notes pour chaque ECUE.
                            </div>
                        @endif
                        
                        @if($hasData)
                            <form action="{{ route('notes.storeReprise') }}" method="POST" id="repriseForm">
                                @csrf
                                <input type="hidden" name="ue_id" value="{{ $ue->id }}">
                                <input type="hidden" name="formation_id" value="{{ $formationId }}">
                                <input type="hidden" name="annee_scolaire" value="{{ $anneeScolaire }}">
                                
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="thead-light">
                                            <tr>
                                                <th rowspan="2" class="align-middle">Étudiant</th>
                                                <th rowspan="2" class="align-middle">Matricule</th>
                                                <th rowspan="2" class="align-middle text-center">Moyenne UE<br><small>actuelle</small></th>
                                                @foreach($allEcuesDeLUE as $ecue)
                                                    <th colspan="5" class="text-center">
                                                        <div class="font-weight-bold">{{ $ecue->nom }}</div>
                                                        <small>{{ $ecue->pivot->crédits_ecue ?? 1 }} crédits</small>
                                                    </th>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                @foreach($allEcuesDeLUE as $ecue)
                                                    <th class="text-center small">Note1 CC</th>
                                                    <th class="text-center small">Note2 CC</th>
                                                    <th class="text-center small">Examen</th>
                                                    <th class="text-center small">Rattrapage</th>
                                                    <th class="text-center small bg-warning">
                                                        <i class="fas fa-redo-alt"></i> Reprise
                                                    </th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($inscriptions as $inscription)
                                                @php
                                                    $ecuesData = $ecuesParInscription[$inscription->id] ?? [];
                                                    $ueValidation = $inscription->ue_validations->first();
                                                @endphp
                                                
                                                <tr>
                                                    <td class="align-middle">
                                                        <strong>{{ $inscription->etudiant->nom }}</strong><br>
                                                        <small>{{ $inscription->etudiant->prénom }}</small>
                                                    </td>
                                                    <td class="align-middle">{{ $inscription->etudiant->matricule }}</td>
                                                    <td class="align-middle text-center">
                                                        @if($ueValidation)
                                                            <span class="badge badge-{{ $ueValidation->moyenne >= 10 ? 'success' : 'danger' }}">
                                                                {{ number_format($ueValidation->moyenne, 2) }}
                                                            </span>
                                                        @else
                                                            <span class="badge badge-secondary">N/A</span>
                                                        @endif
                                                    </td>
                                                    
                                                    @foreach($allEcuesDeLUE as $ecue)
                                                        @php
                                                            $ecueData = $ecuesData[$ecue->id] ?? null;
                                                            $noteExistante = $ecueData['note'] ?? null;
                                                            $moyenneActuelle = $ecueData['moyenne'] ?? null;
                                                        @endphp
                                                        
                                                        <td>
                                                            <input type="number" 
                                                                   name="notes[{{ $inscription->id }}][{{ $ecue->id }}][note1_controle_continu]" 
                                                                   value="{{ $noteExistante->note1_controle_continu ?? '' }}"
                                                                   step="0.01" min="0" max="20" 
                                                                   class="form-control form-control-sm text-center">
                                                        </td>
                                                        <td>
                                                            <input type="number" 
                                                                   name="notes[{{ $inscription->id }}][{{ $ecue->id }}][note2_controle_continu]" 
                                                                   value="{{ $noteExistante->note2_controle_continu ?? '' }}"
                                                                   step="0.01" min="0" max="20" 
                                                                   class="form-control form-control-sm text-center">
                                                        </td>
                                                        <td>
                                                            <input type="number" 
                                                                   name="notes[{{ $inscription->id }}][{{ $ecue->id }}][note_examen_terminal]" 
                                                                   value="{{ $noteExistante->note_examen_terminal ?? '' }}"
                                                                   step="0.01" min="0" max="20" 
                                                                   class="form-control form-control-sm text-center">
                                                        </td>
                                                        <td>
                                                            <input type="number" 
                                                                   name="notes[{{ $inscription->id }}][{{ $ecue->id }}][note_rattrapage]" 
                                                                   value="{{ $noteExistante->note_rattrapage ?? '' }}"
                                                                   step="0.01" min="0" max="20" 
                                                                   class="form-control form-control-sm text-center">
                                                        </td>
                                                        <td class="bg-warning">
                                                            <input type="number" 
                                                                   name="notes[{{ $inscription->id }}][{{ $ecue->id }}][note_reprise]" 
                                                                   value="{{ $noteExistante->note_reprise ?? '' }}"
                                                                   step="0.01" min="0" max="20" 
                                                                   class="form-control form-control-sm text-center"
                                                                   placeholder="Optionnel">
                                                            <input type="hidden" 
                                                                   name="notes[{{ $inscription->id }}][{{ $ecue->id }}][est_reprise]" 
                                                                   value="1">
                                                            @if($moyenneActuelle)
                                                                <small class="text-muted d-block mt-1">
                                                                    Actuelle: {{ number_format($moyenneActuelle, 2) }}
                                                                </small>
                                                            @endif
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="{{ 3 + (count($allEcuesDeLUE) * 5) }}" class="text-center py-5">
                                                        <div class="py-4">
                                                            <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                                                            <h4>Félicitations !</h4>
                                                            <p class="lead">
                                                                Aucun étudiant n'a l'UE <strong>{{ $ue->nom }}</strong> en reprise 
                                                                pour la formation et l'année scolaire sélectionnées.
                                                            </p>
                                                            <p>Tous les étudiants ont validé cette UE.</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                
                                @if($inscriptions->count() > 0)
                                    <div class="text-center mt-4">
                                        <button type="submit" class="btn btn-success btn-lg">
                                            <i class="fas fa-save mr-2"></i> Enregistrer toutes les notes de reprise
                                        </button>
                                        <a href="{{ route('notes.index') }}" class="btn btn-secondary ml-2">
                                            <i class="fas fa-arrow-left mr-2"></i> Retour
                                        </a>
                                    </div>
                                    
                                    <div class="mt-3 text-center text-muted small">
                                        <i class="fas fa-lightbulb mr-1"></i>
                                        Conseil : Pour chaque ECUE, remplissez soit les notes détaillées, soit une note de reprise directe.
                                    </div>
                                @endif
                            </form>
                        @else
                            <div class="text-center py-4">
                                <div class="py-4">
                                    <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                                    <h4>Félicitations !</h4>
                                    <p class="lead">
                                        Aucun étudiant n'a l'UE <strong>{{ $ue->nom }}</strong> en reprise 
                                        pour la formation et l'année scolaire sélectionnées.
                                    </p>
                                    <p>Tous les étudiants ont validé cette UE.</p>
                                    
                                    <div class="mt-4">
                                        <a href="{{ route('notes.reprise') }}" class="btn btn-primary">
                                            <i class="fas fa-search mr-2"></i> Nouvelle recherche
                                        </a>
                                        <a href="{{ route('notes.index') }}" class="btn btn-outline-secondary ml-2">
                                            <i class="fas fa-arrow-left mr-2"></i> Retour aux notes
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@push('styles')
<link rel="stylesheet" href="{{ asset('css/formation_index.css') }}">
@endpush

<script>
function resetForm() {
    window.location.href = "{{ route('notes.reprise') }}";
}

// Validation du formulaire
const repriseForm = document.getElementById('repriseForm');
if (repriseForm) {
    repriseForm.addEventListener('submit', function(e) {
        const inputs = this.querySelectorAll('input[type="number"]:not([placeholder="Optionnel"])');
        let hasNotes = false;
        
        inputs.forEach(input => {
            if (input.value && input.value.trim() !== '') {
                hasNotes = true;
            }
        });
        
        if (!hasNotes) {
            e.preventDefault();
            alert('Veuillez saisir au moins une note avant de soumettre.');
            return false;
        }
        
        return confirm('Êtes-vous sûr de vouloir enregistrer ces notes de reprise ?');
    });
}
</script>
@endsection