@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Modifier l’inscription</h2>
    <form method="POST" action="{{ route('inscription.update', $inscription->id) }}">
        @csrf
        @method('PUT')
        {{-- Étudiant --}}
        <div class="form-group">
            <label>Étudiant</label>
            <select name="idEtudiant" class="form-select" required>
                @foreach($etudiant as $e)
                    <option value="{{ $e->id }}"
                        {{ old('idEtudiant', $inscription->idEtudiant) == $e->id ? 'selected' : '' }}>
                        {{ $e->nom }} {{ $e->prenom }}
                    </option>
                @endforeach
            </select>
        </div>
        {{-- Formation --}}
        <div class="form-group">
            <label>Formation</label>
            <select name="idFormation" class="form-select" required>
                @foreach($formation as $f)
                    <option value="{{ $f->id }}"
                        {{ old('idFormation', $inscription->idFormation) == $f->id ? 'selected' : '' }}>
                        {{ $f->nom }} – {{ $f->cycle }} {{ $f->niveau }}
                    </option>
                @endforeach
            </select>
        </div>
        {{-- Année scolaire --}}
        <div class="form-group">
            <label>Année scolaire</label>
            <input type="text"
                   name="annee_scolaire"
                   class="form-control"
                   value="{{ old('annee_scolaire', $inscription->annee_scolaire) }}"
                   required>
        </div>
        {{-- Date inscription --}}
        <div class="form-group">
            <label>Date d’inscription</label>
            <input type="date"
                   name="date_inscription"
                   class="form-control"
                   value="{{ old('date_inscription', $inscription->date_inscription) }}"
                   required>
        </div>
        {{-- Modalité paiement --}}
        <div class="form-group">
            <label>Modalité de paiement</label>
            <select name="modalite_paiement" class="form-select" required>
                @foreach(['Payant','Bourse','Demi_Bourse'] as $mode)
                    <option value="{{ $mode }}"
                        {{ old('modalite_paiement', $inscription->modalite_paiement) == $mode ? 'selected' : '' }}>
                        {{ $mode }}
                    </option>
                @endforeach
            </select>
        </div>
        {{-- État --}}
        <div class="form-group">
            <label>État</label>
            <select name="etat" class="form-select" required>
                @foreach(['nouveau','redoublement','reprise'] as $etat)
                    <option value="{{ $etat }}"
                        {{ old('etat', $inscription->etat) == $etat ? 'selected' : '' }}>
                        {{ ucfirst($etat) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="btn-group mt-4">
            <button class="btn btn-primary">Mettre à jour</button>
            <a href="{{ route('inscription.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection
