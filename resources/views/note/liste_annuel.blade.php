@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card custom-card">
                <div class="card-header custom-card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-file-alt mr-2"></i>Relevé de Notes Annuel
                    </h4>
                </div>
                <div class="card-body">
                    {{-- Messages de statut --}}
                    @foreach (['success', 'error'] as $msgType)
                        @if(session($msgType))
                        <div class="alert alert-{{ $msgType == 'success' ? 'success' : 'danger' }} custom-alert" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="fas {{ $msgType == 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle' }} mr-3"></i>
                                <div>
                                    <strong>{{ ucfirst($msgType) }}!</strong> {{ session($msgType) }}
                                </div>
                            </div>
                        </div>
                        @endif
                    @endforeach

                    {{-- Formulaire de filtres --}}
                    <div class="selection-card mb-3">
                        <h5 class="selection-title"><i class="fas fa-filter mr-2"></i>Filtres de recherche</h5>
                        <form method="GET" action="{{ route('notes.annuel') }}" id="filtreForm">
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="idFormation" class="form-label">Formation</label>
                                    <select name="idFormation" id="idFormation" class="form-select" required>
                                        <option value="">Choisir une formation --</option>
                                        @foreach($formations as $formationItem)
                                            <option value="{{ $formationItem->id }}" 
                                                {{ request('idFormation') == $formationItem->id ? 'selected' : '' }}>
                                                {{ $formationItem->désignation ?? $formationItem->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="annee_academique" class="form-label">Année académique</label>
                                    <select name="annee_academique" id="annee_academique" class="form-select" required>
                                        <option value="">Choisir une année --</option>
                                        @foreach($annees as $annee)
                                            <option value="{{ $annee }}" {{ request('annee_academique') == $annee ? 'selected' : '' }}>
                                                {{ $annee }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-actions mt-2">
                                <button type="submit" class="btn btn-primary btn-action">
                                    <i class="fas fa-search mr-2"></i> Générer le relevé
                                </button>
                                <a href="{{ route('notes.annuel') }}" class="btn btn-secondary btn-action">
                                    <i class="fas fa-redo mr-2"></i> Réinitialiser
                                </a>
                            </div>
                        </form>
                    </div>

                    {{-- Tags filtres actifs --}}
                    @if(request()->has(['idFormation', 'annee_academique']))
                    <div class="filters-list mb-4">
                        @if(request('idFormation'))
                            @php
                                $formationActive = $formations->firstWhere('id', request('idFormation'));
                            @endphp
                            <span class="filter-tag">
                                Formation: {{ $formationActive->désignation ?? $formationActive->nom ?? 'Inconnue' }}
                                <a href="{{ request()->fullUrlWithQuery(['idFormation' => null]) }}" class="filter-remove">×</a>
                            </span>
                        @endif
                        @if(request('annee_academique'))
                            <span class="filter-tag">
                                Année: {{ request('annee_academique') }}
                                <a href="{{ request()->fullUrlWithQuery(['annee_academique' => null]) }}" class="filter-remove">×</a>
                            </span>
                        @endif
                    </div>
                    @endif

                    {{-- Relevé de notes annuel --}}
                    @if($formation && $inscriptions->count() > 0)
                        <div class="divider"></div>
                        <div class="results-header d-flex justify-content-between align-items-center mb-2">
                            <p class="mb-0 text-muted">
                                <strong>Année académique:</strong> {{ request('annee_academique') }} |
                                <strong>Étudiants:</strong> {{ $inscriptions->count() }} |
                                <strong>UEs S1:</strong> {{ $uesSemestre1->count() }} |
                                <strong>UEs S2:</strong> {{ $uesSemestre2->count() }}
                            </p>
                            <div>
                                <button class="btn btn-outline-primary btn-sm" onclick="window.print()">
                                    <i class="fas fa-print mr-2"></i>Imprimer
                                </button>
                                <a href="{{ route('notes.annuel.pdf', ['idFormation' => request('idFormation'), 'annee_academique' => request('annee_academique')]) }}" class="btn btn-danger btn-sm" target="_blank">
                                    <i class="fas fa-file-pdf mr-1"></i> Exporter PDF
                                </a>
                            </div>
                        </div>

                        <div class="table-container-releve">
                            <table class="data-table-releve">
                                <thead class="table-header-sticky">
                                    <tr>
                                        <th rowspan="3" class="sticky-column">Matricule</th>
                                        <th rowspan="3" class="sticky-column">Nom & Prénom</th>

                                        {{-- Semestre 1 --}}
                                        <th colspan="{{ $uesSemestre1->sum(fn($ue) => count($ue->ecues)) + $uesSemestre1->count() + 3 }}" class="text-center border-start ue-header semestre-header">
                                           Semestre: {{ $semestre1  }}
                                        </th>

                                        {{-- Semestre 2 --}}
                                        <th colspan="{{ $uesSemestre2->sum(fn($ue) => count($ue->ecues)) + $uesSemestre2->count() + 3 }}" class="text-center border-start ue-header semestre-header">
                                            {{ $semestre2  }}
                                        </th>

                                        {{-- Bilan Annuel --}}
                                        <th colspan="6" class="text-center border-start ue-header annuel-header">BILAN ANNUEL</th>
                                    </tr>
                                    <tr>
                                        {{-- UE Semestre 1 --}}
                                        @foreach($uesSemestre1 as $ue)
                                            <th colspan="{{ count($ue->ecues) + 1 }}" class="text-center border-start ue-nom-header">
                                                {{ $ue->nom }} ({{ $ue->crédits }}cr)
                                            </th>
                                        @endforeach
                                        <th class="text-center border-start result-column">UE Valid.</th>
                                        <th class="text-center border-start result-column">Crédits</th>
                                        <th class="text-center border-start result-column">Moyenne</th>

                                        {{-- UE Semestre 2 --}}
                                        @foreach($uesSemestre2 as $ue)
                                            <th colspan="{{ count($ue->ecues) + 1 }}" class="text-center border-start ue-nom-header">
                                                {{ $ue->nom }} ({{ $ue->crédits }}cr)
                                            </th>
                                        @endforeach
                                        <th class="text-center border-start result-column">UE Valid.</th>
                                        <th class="text-center border-start result-column">Crédits</th>
                                        <th class="text-center border-start result-column">Moyenne</th>

                                        {{-- Bilan Annuel --}}
                                        <th class="text-center border-start result-column">UE Valid.</th>
                                        <th class="text-center border-start result-column">Crédits</th>
                                        <th class="text-center border-start result-column">Moyenne</th>
                                        <th class="text-center border-start result-column">Taux</th>
                                        <th class="text-center border-start result-column">Statut</th>
                                        <th class="text-center border-start result-column">Actions</th>
                                    </tr>
                                    <tr>
                                        {{-- ECUE Semestre 1 --}}
                                        @foreach($uesSemestre1 as $ue)
                                            @foreach($ue->ecues as $ecue)
                                                <th class="text-center small border-start ecue-header">{{ $ecue->référence }} ({{ $ecue->pivot->crédits_ecue ?? 1 }}cr)</th>
                                            @endforeach
                                            <th class="text-center border-start ue-moyenne-header">Moy</th>
                                        @endforeach
                                        <th colspan="3"></th>

                                        {{-- ECUE Semestre 2 --}}
                                        @foreach($uesSemestre2 as $ue)
                                            @foreach($ue->ecues as $ecue)
                                                <th class="text-center small border-start ecue-header">{{ $ecue->référence }} ({{ $ecue->pivot->crédits_ecue ?? 1 }}cr)</th>
                                            @endforeach
                                            <th class="text-center border-start ue-moyenne-header">Moy</th>
                                        @endforeach
                                        <th colspan="3"></th>

                                        {{-- Bilan Annuel --}}
                                        <th colspan="6"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($inscriptions as $inscription)
                                        @php
                                            $releve = $releveParEtudiant[$inscription->id] ?? null;
                                        @endphp
                                        <tr>
                                            <td class="sticky-column">{{ $inscription->etudiant->matricule ?? 'N/A' }}</td>
                                            <td class="sticky-column">{{ $inscription->etudiant->nom }} {{ $inscription->etudiant->prénom }}</td>

                                            {{-- Boucle notes Semestre 1 --}}
                                            @foreach($uesSemestre1 as $ue)
                                                @foreach($ue->ecues as $ecue)
                                                    @php
                                                        $note = $releve['semestre1']['notes_ecues'][$ue->id][$ecue->id] ?? null;
                                                        $moy = $note['moyenne'] ?? null;
                                                    @endphp
                                                    <td class="text-center border-start {{ $moy >= 10 ? 'bg-success-light' : 'bg-danger-light' }}">
                                                        {{ $moy !== null ? number_format($moy,2) : '-' }}
                                                    </td>
                                                @endforeach
                                                <td class="text-center border-start">
                                                    {{ $releve['semestre1']['moyennes_ue'][$ue->id] ?? '-' }}
                                                </td>
                                            @endforeach
                                            <td class="text-center border-start">{{ $releve['semestre1']['ues_validees'] ?? 0 }}/{{ $uesSemestre1->count() }}</td>
                                            <td class="text-center border-start">{{ $releve['semestre1']['total_credits'] ?? 0 }}</td>
                                            <td class="text-center border-start">{{ $releve['semestre1']['moyenne_semestre'] ?? '-' }}</td>

                                            {{-- Boucle notes Semestre 2 --}}
                                            @foreach($uesSemestre2 as $ue)
                                                @foreach($ue->ecues as $ecue)
                                                    @php
                                                        $note = $releve['semestre2']['notes_ecues'][$ue->id][$ecue->id] ?? null;
                                                        $moy = $note['moyenne'] ?? null;
                                                    @endphp
                                                    <td class="text-center border-start {{ $moy >= 10 ? 'bg-success-light' : 'bg-danger-light' }}">
                                                        {{ $moy !== null ? number_format($moy,2) : '-' }}
                                                    </td>
                                                @endforeach
                                                <td class="text-center border-start">{{ $releve['semestre2']['moyennes_ue'][$ue->id] ?? '-' }}</td>
                                            @endforeach
                                            <td class="text-center border-start">{{ $releve['semestre2']['ues_validees'] ?? 0 }}/{{ $uesSemestre2->count() }}</td>
                                            <td class="text-center border-start">{{ $releve['semestre2']['total_credits'] ?? 0 }}</td>
                                            <td class="text-center border-start">{{ $releve['semestre2']['moyenne_semestre'] ?? '-' }}</td>

                                            {{-- Bilan annuel --}}
                                            <td class="text-center border-start">{{ $releve['annuel']['total_ues_validees'] ?? 0 }}/{{ $releve['annuel']['total_ues'] ?? 0 }}</td>
                                            <td class="text-center border-start">{{ $releve['annuel']['total_credits_obtenus'] ?? 0 }}/{{ $releve['annuel']['total_credits'] ?? 0 }}</td>
                                            <td class="text-center border-start">{{ $releve['annuel']['moyenne_annuelle'] ?? '-' }}</td>
                                            <td class="text-center border-start">{{ $releve['annuel']['taux_reussite'] ?? 0 }}%</td>
                                            <td class="text-center border-start">
                                                <span class="badge bg-{{ $releve['annuel']['statut_annuel']['couleur'] ?? 'secondary' }}">
                                                    {{ $releve['annuel']['statut_annuel']['message'] ?? 'Non admis' }}
                                                </span>
                                            </td>
                                            <td class="text-center border-start">
                                                <a href="{{ route('etudiant.releve.annuel.pdf', ['idEtudiant' => $inscription->etudiant->id, 'annee_academique' => request('annee_academique')]) }}" class="print-btn" target="_blank">
                                                    <i class="fas fa-download mr-2"></i>Télécharger PDF
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-state text-center">
                            <i class="fas fa-search fa-2x mb-2"></i>
                            <h5>Aucune donnée trouvée</h5>
                            <p>Vérifiez la formation et l'année académique sélectionnées.</p>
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
    .semestre-header { background:rgb(245, 246, 247); color: #000; font-weight: bold; }
    .annuel-header { background:rgb(232, 235, 233); color: #000; font-weight: bold; }
    .ue-nom-header { background:rgb(238, 239, 239); color: #000; font-weight: 600; }
    .table-container-releve { max-height: 70vh; overflow: auto; border: 1px solid #ccc; border-radius: 5px; }
    .sticky-column { position: sticky; left: 0; background: #f8f9fa; z-index: 5; }
    .bg-success-light { background-color:rgb(252, 255, 253); }
    .bg-danger-light { background-color:rgb(254, 251, 252); }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    $('.form-select').select2({ placeholder: "Choisir une option --", allowClear: false, width: '100%' });
});
</script>
@endpush
