@extends('layouts.app')

@section('title', 'Gestion des Inscriptions')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">
                        <i class="fas fa-list"></i> Liste des Inscriptions
                    </h3>
                    <a href="{{ route('inscription.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nouvelle Inscription
                    </a>
                    <!-- Un simple bouton qui devient actif quand les filtres sont remplis 
                    <a href="{{ route('inscription.exportpdf', request()->query()) }}" 
               class="btn btn-success me-2" target="_blank" >
                <i class="fas fa-file-pdf"></i> Exporter PDF
            </a>-->
                </div>

                <!-- Filtres -->
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label for="annee_academique" class="form-label">Année Académique</label>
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
                        <div class="col-md-4">
                            <label for="idFormation" class="form-label">Formation</label>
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
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-outline-primary me-2 flex-fill">
                                <i class="fas fa-filter"></i> Filtrer
                            </button>
                            <a href="{{ route('inscription.index') }}" class="btn btn-outline-secondary flex-fill">
                                <i class="fas fa-refresh"></i> Réinitialiser
                            </a>
                        </div>
                    </form>
                </div>
{{-- Vérifiez l'URL générée --}}
{{-- {{ route('inscription.exportpdf', request()->query()) }} --}}

{{-- Affichez l'URL pour debug --}}
@php
    $exportUrl = route('inscription.exportpdf', request()->query());
    // \Log::info('URL d\'export:', ['url' => $exportUrl]);
@endphp

<a href="{{ $exportUrl }}" 
   class="btn btn-success me-2" target="_blank">
    <i class="fas fa-file-pdf"></i> Exporter PDF
</a>

{{-- Optionnel : Affichez l'URL pour debug --}}
{{-- <small class="text-muted d-block mt-1">URL: {{ $exportUrl }}</small> --}}
                <!-- Tableau des inscriptions -->
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Étudiant</th>
                                <th>Date Inscription</th>
                                <th>Année Scolaire</th>
                                <th>Modalité Paiement</th>
                                <th>État</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($inscriptions as $inscription)
                                <tr>
                                    <td data-label="ID">{{ $inscription->id }}</td>
                                    <td data-label="Étudiant">
                                        {{ $inscription->etudiant->prénom ?? 'N/A' }} 
                                        {{ $inscription->etudiant->nom ?? '' }}
                                    </td>
                                    <td data-label="Date Inscription">{{ \Carbon\Carbon::parse($inscription->date_inscription)->format('d/m/Y') }}</td>
                                    <td data-label="Année Scolaire">
                                        <span >{{ $inscription->année_scolaire }}</span>
                                    </td>
                                    <td data-label="Modalité Paiement">
                                        @php
                                            $badgeClass = [
                                                'Payant' => 'bg-success',
                                                'Bourse' => 'bg-warning',
                                                'Demi_Bourse' => 'bg-secondary'
                                            ][$inscription->modalité_paiement] ?? 'bg-secondary';
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">
                                            {{ $inscription->modalité_paiement }}
                                        </span>
                                    </td>
                                    <td data-label="État">
                                        @php
                                            $etatClass = [
                                                'En Cours' => 'bg-primary',
                                                'Passe' => 'bg-success',
                                                'Redouble' => 'bg-danger'
                                            ][$inscription->etat] ?? 'bg-secondary';
                                        @endphp
                                        <span class="badge {{ $etatClass }}">
                                            {{ $inscription->etat }}
                                        </span>
                                    </td>
                                    <td data-label="Actions">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('inscription.show', $inscription->id) }}" 
                                               class="btn btn-info" title="Voir">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('inscription.edit', $inscription->id) }}" 
                                               class="btn btn-warning" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('inscription.destroy', $inscription->id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" 
                                                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette inscription ?')"
                                                        title="Supprimer">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                                        Aucune inscription trouvée
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($inscriptions->hasPages())
                <div class="card-footer">
                    {{ $inscriptions->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/formation_index.css') }}">
@endpush

@section('scripts')
<script>
    // Auto-submit des filtres
    document.getElementById('annee_academique').addEventListener('change', function() {
        this.form.submit();
    });

    document.getElementById('idFormation').addEventListener('change', function() {
        this.form.submit();
    });

    // Animation au chargement
    document.addEventListener('DOMContentLoaded', function() {
        const rows = document.querySelectorAll('.table tbody tr');
        rows.forEach((row, index) => {
            row.style.animationDelay = `${index * 0.1}s`;
        });
    });
</script>
@endsection