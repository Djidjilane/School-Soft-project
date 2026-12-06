@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Sélection des reprises</h2>
    
    @if(session('warning'))
        <div class="alert alert-warning">{{ session('warning') }}</div>
    @endif
    
    @if(session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif

    <form action="{{ route('notes.reprise.showForm') }}" method="POST">
        @csrf
        
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="formation_id">Formation</label>
                    <select name="formation_id" id="formation_id" class="form-control" required>
                        <option value="">Sélectionner une formation</option>
                        @foreach($formations as $formation)
                            <option value="{{ $formation->id }}">{{ $formation->nom }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group">
                    <label for="ue_id">UE</label>
                    <select name="ue_id" id="ue_id" class="form-control" required>
                        <option value="">Sélectionner une UE</option>
                        @foreach($ues as $ue)
                            <option value="{{ $ue->id }}">{{ $ue->nom }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group">
                    <label for="annee_scolaire">Année scolaire</label>
                    <select name="annee_scolaire" id="annee_scolaire" class="form-control" required>
                        <option value="">Sélectionner une année</option>
                        @foreach($anneesScolaires as $annee)
                            <option value="{{ $annee }}">{{ $annee }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        
        <div class="mt-3">
            <button type="submit" class="btn btn-primary">
                Voir les ECUEs en reprise
            </button>
            <a href="{{ route('notes.index') }}" class="btn btn-secondary">Retour</a>
        </div>
    </form>
</div>
@endsection